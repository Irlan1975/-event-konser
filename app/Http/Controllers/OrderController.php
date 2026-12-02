<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentGateway;
use App\Http\Requests\UploadPaymentProofRequest;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['concert', 'items.ticketCategory'])
            ->latest()
            ->paginate(8);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order, PaymentGateway $gateway): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['concert', 'items.ticketCategory', 'tickets']);

        return view('orders.show', [
            'order' => $order,
            'payment' => $gateway->instructions($order),
            'requiresProof' => $gateway->requiresProofUpload(),
        ]);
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
