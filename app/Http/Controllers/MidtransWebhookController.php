<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransGateway;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MidtransWebhookController extends Controller
{
    public function __invoke(Request $request, MidtransGateway $gateway): Response
    {
        if (! $gateway->isAvailable()) {
            return response('Gateway not configured', 404);
        }

        $payload = $request->all();

        if (! $gateway->verifySignature($payload)) {
            return response('Invalid signature', 403);
        }

        $orderId = $payload['order_id'] ?? null;
        $order = Order::query()->where('order_code', $orderId)->first();

        if (! $order) {
            return response('Order not found', 404);
        }

        $status = $payload['transaction_status'] ?? '';
        $transactionId = $payload['transaction_id'] ?? ($order->payment_reference ?? '');

        if (in_array($status, ['settlement', 'capture'], true)) {
            app(OrderService::class)->confirmOnline($order, (string) $transactionId);
        } elseif (in_array($status, ['deny', 'cancel'], true)) {
            if ($order->isCancellable()) {
                app(OrderService::class)->cancel($order, Order::STATUS_CANCELLED);
            }
        } elseif ($status === 'expire') {
            if ($order->isCancellable()) {
                app(OrderService::class)->cancel($order, Order::STATUS_EXPIRED);
            }
        }

        return response('OK', 200);
    }
}
