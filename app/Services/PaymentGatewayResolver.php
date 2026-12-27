<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Order;

class PaymentGatewayResolver
{
    /**
     * @return array<int, PaymentGateway>
     */
    public function available(): array
    {
        $gateways = [new ManualTransferGateway, new MidtransGateway];

        return array_values(array_filter($gateways, fn (PaymentGateway $g): bool => $g->isAvailable()));
    }

    public function find(string $key): ?PaymentGateway
    {
        foreach ($this->available() as $gateway) {
            if ($gateway->key() === $key) {
                return $gateway;
            }
        }

        return null;
    }

    public function forOrder(Order $order): PaymentGateway
    {
        $gateway = $order->payment_method ? $this->find($order->payment_method) : null;

        return $gateway ?? ($this->available()[0] ?? new ManualTransferGateway);
    }
}
