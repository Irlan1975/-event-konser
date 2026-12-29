<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class OrderService
{
    public function __construct(protected VoucherService $vouchers = new VoucherService) {}

    public const MAX_TICKETS_PER_ORDER = 5;

    public const PAYMENT_WINDOW_HOURS = 24;

    /**
     * Buat pesanan baru dan kunci stok secara atomik.
     *
     * @param  array<int, int>  $quantities  [ticket_category_id => quantity]
     * @param  array{name: string, email: string, phone: string}  $customer
     */
    public function create(User $user, Concert $concert, array $quantities, array $customer, PaymentGateway $gateway, ?string $voucherCode = null): Order
    {
        $voucherCode = $voucherCode !== null ? trim($voucherCode) : null;
        if ($voucherCode === '') {
            $voucherCode = null;
        }

        $quantities = array_filter($quantities, fn (int $qty): bool => $qty > 0);

        if ($quantities === []) {
            throw ValidationException::withMessages([
                'quantities' => 'Pilih minimal satu tiket.',
            ]);
        }

        $requestedTotal = array_sum($quantities);

        if ($requestedTotal > self::MAX_TICKETS_PER_ORDER) {
            throw ValidationException::withMessages([
                'quantities' => 'Maksimal '.self::MAX_TICKETS_PER_ORDER.' tiket per transaksi.',
            ]);
        }

        return DB::transaction(function () use ($user, $concert, $quantities, $customer, $gateway, $voucherCode): Order {
            $categories = TicketCategory::query()
                ->whereIn('id', array_keys($quantities))
                ->where('concert_id', $concert->id)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($categories->count() !== count($quantities)) {
                throw ValidationException::withMessages([
                    'quantities' => 'Kategori tiket tidak valid untuk konser ini.',
                ]);
            }

            $total = 0;
            $now = now();

            foreach ($quantities as $categoryId => $quantity) {
                $category = $categories->get($categoryId);

                if ($category->sale_start && $now->lt($category->sale_start)) {
                    throw ValidationException::withMessages([
                        'quantities' => "Penjualan tiket {$category->name} belum dibuka.",
                    ]);
                }

                if ($category->sale_end && $now->gt($category->sale_end)) {
                    throw ValidationException::withMessages([
                        'quantities' => "Penjualan tiket {$category->name} sudah berakhir.",
                    ]);
                }

                if ($category->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'quantities' => "Stok tiket {$category->name} tersisa {$category->stock}.",
                    ]);
                }

                $total += (float) $category->price * $quantity;
            }

            $subtotal = round($total, 2);
            $discount = 0.0;
            $finalTotal = $subtotal;
            $voucherId = null;
            $voucherCodeStored = null;

            if ($voucherCode) {
                $applied = $this->vouchers->applyLocked($voucherCode, $user, $subtotal);
                $discount = $applied['discount'];
                $finalTotal = $applied['total'];
                $voucherId = $applied['voucher']->id;
                $voucherCodeStored = $applied['voucher']->code;
            }

            $order = Order::create([
                'user_id' => $user->id,
                'concert_id' => $concert->id,
                'order_code' => Order::generateOrderCode(),
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'],
                'customer_phone' => $customer['phone'],
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total' => $finalTotal,
                'unique_code' => $gateway->requiresUniqueCode() ? random_int(101, 999) : 0,
                'payment_method' => $gateway->key(),
                'voucher_id' => $voucherId,
                'voucher_code' => $voucherCodeStored,
                'status' => Order::STATUS_PENDING,
                'expired_at' => $now->copy()->addHours(self::PAYMENT_WINDOW_HOURS),
            ]);

            foreach ($quantities as $categoryId => $quantity) {
                $category = $categories->get($categoryId);

                $order->items()->create([
                    'ticket_category_id' => $category->id,
                    'quantity' => $quantity,
                    'price' => $category->price,
                ]);

                $category->decrement('stock', $quantity);
            }

            return $order->load('items.ticketCategory', 'concert');
        });
    }

    /**
     * Kembalikan stok dan ubah status pesanan.
     */
    public function cancel(Order $order, string $status): void
    {
        DB::transaction(function () use ($order, $status): void {
            $locked = Order::query()->lockForUpdate()->find($order->id);

            if (! $locked || $locked->isPaid() || $locked->status === Order::STATUS_CANCELLED) {
                return;
            }

            $locked->items()->with('ticketCategory')->each(function ($item): void {
                TicketCategory::query()
                    ->whereKey($item->ticket_category_id)
                    ->increment('stock', $item->quantity);
            });

            if ($locked->voucher_id && $locked->status !== Order::STATUS_REJECTED) {
                $this->vouchers->restore($locked->voucher_id);
            }

            $locked->update(['status' => $status]);
            $order->refresh();
        });
    }

    /**
     * Verifikasi pembayaran dan terbitkan e-ticket.
     */
    public function approve(Order $order): void
    {
        DB::transaction(function () use ($order): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($locked->status !== Order::STATUS_WAITING) {
                throw new RuntimeException('Pesanan ini tidak sedang menunggu verifikasi.');
            }

            $locked->load('items');

            foreach ($locked->items as $item) {
                for ($i = 0; $i < $item->quantity; $i++) {
                    Ticket::create([
                        'order_item_id' => $item->id,
                        'ticket_code' => Ticket::generateCode(),
                        'holder_name' => $locked->customer_name,
                    ]);
                }
            }

            $locked->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
                'rejection_reason' => null,
            ]);

            $order->refresh();
        });
    }

    /**
     * Konfirmasi pembayaran online yang sudah diverifikasi gateway.
     */
    public function confirmOnline(Order $order, string $reference): void
    {
        DB::transaction(function () use ($order, $reference): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($locked->isPaid()) {
                $order->refresh();

                return;
            }

            if (! in_array($locked->status, [Order::STATUS_PENDING, Order::STATUS_WAITING], true)) {
                $order->refresh();

                return;
            }

            $locked->load('items');

            foreach ($locked->items as $item) {
                for ($i = 0; $i < $item->quantity; $i++) {
                    Ticket::create([
                        'order_item_id' => $item->id,
                        'ticket_code' => Ticket::generateCode(),
                        'holder_name' => $locked->customer_name,
                    ]);
                }
            }

            $locked->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
                'payment_reference' => $reference ?: $locked->payment_reference,
                'rejection_reason' => null,
            ]);

            $order->refresh();
        });
    }

    /**
     * Tolak bukti pembayaran dan kembalikan stok.
     */
    public function reject(Order $order, string $reason): void
    {
        DB::transaction(function () use ($order, $reason): void {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($locked->status !== Order::STATUS_WAITING) {
                throw new RuntimeException('Pesanan ini tidak sedang menunggu verifikasi.');
            }

            $locked->items()->with('ticketCategory')->each(function ($item): void {
                TicketCategory::query()
                    ->whereKey($item->ticket_category_id)
                    ->increment('stock', $item->quantity);
            });

            if ($locked->voucher_id) {
                $this->vouchers->restore($locked->voucher_id);
            }

            $locked->update([
                'status' => Order::STATUS_REJECTED,
                'rejection_reason' => $reason,
            ]);

            $order->refresh();
        });
    }

    /**
     * Batalkan semua pesanan yang melewati batas pembayaran.
     *
     * @return int jumlah pesanan yang dibatalkan
     */
    public function expireOverdue(): int
    {
        $expired = 0;

        Order::query()
            ->where('status', Order::STATUS_PENDING)
            ->where('expired_at', '<', now())
            ->orderBy('id')
            ->each(function (Order $order) use (&$expired): void {
                $this->cancel($order, Order::STATUS_EXPIRED);
                $expired++;
            });

        return $expired;
    }
}
