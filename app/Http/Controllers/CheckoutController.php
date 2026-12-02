<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Concert;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function create(Request $request, Concert $concert): View
    {
        abort_unless($concert->isPublished(), 404);

        $concert->load('ticketCategories');

        $user = $request->user();

        return view('checkout.create', [
            'concert' => $concert,
            'categories' => $concert->ticketCategories,
            'maxTickets' => OrderService::MAX_TICKETS_PER_ORDER,
            'customer' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ]);
    }

    public function store(StoreOrderRequest $request, Concert $concert, OrderService $orders): RedirectResponse
    {
        abort_unless($concert->isPublished(), 404);

        $validated = $request->validated();

        $order = $orders->create(
            $request->user(),
            $concert,
            array_map('intval', $validated['quantities']),
            [
                'name' => $validated['customer_name'],
                'email' => $validated['customer_email'],
                'phone' => $validated['customer_phone'],
            ],
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }
}
