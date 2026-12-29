<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    /**
     * @return array{voucher: Voucher, discount: float, subtotal: float, total: float}
     */
    public function resolve(string $code, User $user, float $subtotal): array
    {
        $code = strtoupper(trim($code));

        if ($code === '') {
            throw ValidationException::withMessages(['voucher_code' => 'Masukkan kode voucher.']);
        }

        $voucher = Voucher::query()->where('code', $code)->first();

        if (! $voucher) {
            throw ValidationException::withMessages(['voucher_code' => 'Kode voucher tidak ditemukan.']);
        }

        if (! $voucher->is_active) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher tidak aktif.']);
        }

        $now = now();

        if ($voucher->starts_at && $now->lt($voucher->starts_at)) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher belum aktif.']);
        }

        if ($now->gt($voucher->ends_at)) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher sudah kedaluwarsa.']);
        }

        if ($voucher->quota !== null && $voucher->used_count >= $voucher->quota) {
            throw ValidationException::withMessages(['voucher_code' => 'Kuota voucher sudah habis.']);
        }

        $usedByUser = Order::query()
            ->where('voucher_id', $voucher->id)
            ->where('user_id', $user->id)
            ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_EXPIRED, Order::STATUS_REJECTED])
            ->count();

        if ($usedByUser >= $voucher->per_user_limit) {
            throw ValidationException::withMessages(['voucher_code' => 'Batas penggunaan voucher untuk akun Anda sudah tercapai.']);
        }

        if ($subtotal < (float) $voucher->min_purchase) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Minimal pembelian '.number_format((float) $voucher->min_purchase, 0, ',', '.').' untuk voucher ini.',
            ]);
        }

        $discount = $voucher->type === Voucher::TYPE_PERCENT
            ? $subtotal * ((float) $voucher->value / 100)
            : (float) $voucher->value;

        if ($voucher->max_discount !== null) {
            $discount = min($discount, (float) $voucher->max_discount);
        }

        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        if ($discount < 0) {
            $discount = 0;
        }

        $discount = round($discount, 2);
        $total = round($subtotal - $discount, 2);

        return [
            'voucher' => $voucher,
            'discount' => $discount,
            'subtotal' => round($subtotal, 2),
            'total' => $total,
        ];
    }

    /**
     * Apply voucher inside an existing transaction. Locks voucher row.
     *
     * @return array{voucher: Voucher|null, discount: float, total: float}
     */
    public function applyLocked(string $code, User $user, float $subtotal): array
    {
        $code = strtoupper(trim($code));

        if ($code === '') {
            return ['voucher' => null, 'discount' => 0.0, 'total' => round($subtotal, 2)];
        }

        $voucher = Voucher::query()->where('code', $code)->lockForUpdate()->first();

        if (! $voucher) {
            throw ValidationException::withMessages(['voucher_code' => 'Kode voucher tidak ditemukan.']);
        }

        if (! $voucher->is_active) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher tidak aktif.']);
        }

        $now = now();

        if ($voucher->starts_at && $now->lt($voucher->starts_at)) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher belum aktif.']);
        }

        if ($now->gt($voucher->ends_at)) {
            throw ValidationException::withMessages(['voucher_code' => 'Voucher sudah kedaluwarsa.']);
        }

        if ($voucher->quota !== null && $voucher->used_count >= $voucher->quota) {
            throw ValidationException::withMessages(['voucher_code' => 'Kuota voucher sudah habis.']);
        }

        $usedByUser = Order::query()
            ->where('voucher_id', $voucher->id)
            ->where('user_id', $user->id)
            ->whereNotIn('status', [Order::STATUS_CANCELLED, Order::STATUS_EXPIRED, Order::STATUS_REJECTED])
            ->count();

        if ($usedByUser >= $voucher->per_user_limit) {
            throw ValidationException::withMessages(['voucher_code' => 'Batas penggunaan voucher untuk akun Anda sudah tercapai.']);
        }

        if ($subtotal < (float) $voucher->min_purchase) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Minimal pembelian '.number_format((float) $voucher->min_purchase, 0, ',', '.').' untuk voucher ini.',
            ]);
        }

        $discount = $voucher->type === Voucher::TYPE_PERCENT
            ? $subtotal * ((float) $voucher->value / 100)
            : (float) $voucher->value;

        if ($voucher->max_discount !== null) {
            $discount = min($discount, (float) $voucher->max_discount);
        }

        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        if ($discount < 0) {
            $discount = 0;
        }

        $discount = round($discount, 2);
        $total = round($subtotal - $discount, 2);

        $voucher->increment('used_count');

        return [
            'voucher' => $voucher,
            'discount' => $discount,
            'total' => $total,
        ];
    }

    public function restore(Voucher|int|null $voucher): void
    {
        if ($voucher === null) {
            return;
        }

        $id = $voucher instanceof Voucher ? $voucher->id : $voucher;

        Voucher::query()->whereKey($id)->where('used_count', '>', 0)->decrement('used_count');
    }
}
