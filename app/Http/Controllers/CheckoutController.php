<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Concert;
use App\Services\OrderService;
use App\Services\PaymentGatewayResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(protected PaymentGatewayResolver $gateways) {}

    public function create(Request $request, Concert $concert): View|RedirectResponse
    {
        abort_unless($concert->isPublished(), 404);

        if ($concert->isPast()) {
            return $this->redirectPastEvent($concert);
        }

        $concert->load('ticketCategories')->loadMissing('artists');

        $user = $request->user();

        $requested = is_array($request->query('items')) ? $request->query('items') : [];
        $maxTickets = OrderService::MAX_TICKETS_PER_ORDER;
        $initialQuantities = [];
        $remaining = $maxTickets;

        foreach ($concert->ticketCategories as $category) {
            $wanted = (int) ($requested[$category->id] ?? 0);

            if ($wanted <= 0 || ! $category->isOnSale()) {
                continue;
            }

            $qty = min($wanted, $category->stock, $remaining);

            if ($qty > 0) {
                $initialQuantities[$category->id] = $qty;
                $remaining -= $qty;
            }
        }

        return view('checkout.create', [
            'concert' => $concert,
            'categories' => $concert->ticketCategories,
            'maxTickets' => $maxTickets,
            'initialQuantities' => $initialQuantities,
            'customer' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'paymentMethods' => $this->gateways->available(),
        ]);
    }

    public function store(StoreOrderRequest $request, Concert $concert, OrderService $orders): RedirectResponse
    {
        abort_unless($concert->isPublished(), 404);

        if ($concert->isPast()) {
            return $this->redirectPastEvent($concert);
        }

        $validated = $request->validated();

        $gateway = $this->gateways->find((string) ($validated['payment_method'] ?? ''));

        if (! $gateway) {
            return back()->with('error', 'Metode pembayaran tidak tersedia.')->withInput();
        }

        $order = $orders->create(
            $request->user(),
            $concert,
            array_map('intval', $validated['quantities']),
            [
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
                'phone' => $validated['customer_phone'],
            ],
            $gateway,
            $validated['voucher_code'] ?? null,
        );

        $redirectUrl = $gateway->createTransaction($order);

        if ($redirectUrl) {
            return redirect()->away($redirectUrl);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }

    private function redirectPastEvent(Concert $concert): RedirectResponse
    {
        return redirect()
            ->route('concerts.show', $concert)
            ->with('error', 'Konser ini sudah berlangsung. Tiket tidak dapat dipesan lagi.');
    }
}
