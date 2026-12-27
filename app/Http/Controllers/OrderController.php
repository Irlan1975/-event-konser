<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadPaymentProofRequest;
use App\Models\Order;
use App\Services\MidtransGateway;
use App\Services\OrderService;
use App\Services\PaymentGatewayResolver;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function __construct(protected PaymentGatewayResolver $gateways) {}

    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['concert', 'items.ticketCategory'])
            ->latest()
            ->paginate(8);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['concert', 'items.ticketCategory', 'tickets']);

        $gateway = $this->gateways->forOrder($order);

        return view('orders.show', [
            'order' => $order,
            'payment' => $gateway->instructions($order),
            'requiresProof' => $gateway->requiresProofUpload(),
            'paymentUrl' => $gateway->checkoutUrl($order),
            'gatewayName' => $gateway->name(),
        ]);
    }

    public function paymentCallback(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $gateway = $this->gateways->find('midtrans');

        if (! $gateway instanceof MidtransGateway || ! $gateway->isAvailable()) {
            return redirect()->route('orders.show', $order);
        }

        $status = $gateway->transactionStatus($order);

        if (in_array($status, ['settlement', 'capture'], true)) {
            app(OrderService::class)->confirmOnline($order, (string) $order->payment_reference);

            return redirect()->route('orders.show', $order)->with('success', 'Pembayaran berhasil diverifikasi. E-ticket diterbitkan.');
        }

        if (in_array($status, ['deny', 'cancel', 'expire'], true)) {
            return redirect()->route('orders.show', $order)->with('error', 'Pembayaran tidak berhasil atau dibatalkan.');
        }

        return redirect()->route('orders.show', $order)->with('info', 'Status pembayaran: '.($status ?? 'pending').'.');
    }

    public function uploadProof(UploadPaymentProofRequest $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if (! $order->isPendingPayment() || $order->expired_at->isPast()) {
            return back()->with('error', 'Pesanan ini tidak dapat lagi diunggah bukti pembayarannya.');
        }

        $path = $request->file('proof')->store('payment-proofs', 'public');

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->update([
            'payment_proof' => $path,
            'status' => Order::STATUS_WAITING,
        ]);

        return back()->with('success', 'Bukti transfer berhasil diunggah. Pembayaran akan diverifikasi admin.');
    }
}
