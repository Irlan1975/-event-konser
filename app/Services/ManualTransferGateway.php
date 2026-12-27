<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Order;

class ManualTransferGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'bank_transfer';
    }

    public function name(): string
    {
        return 'Transfer Bank Manual (BCA)';
    }

    public function isAvailable(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function instructions(Order $order): array
    {
        return [
            'bank' => 'BCA',
            'account_number' => '8830 1122 4455',
            'account_name' => 'PT NeonTix Indonesia',
            'amount' => 'Rp '.number_format($order->grandTotal(), 0, ',', '.'),
            'order_code' => $order->order_code,
            'deadline' => $order->expired_at->translatedFormat('d F Y, H:i').' WIB',
        ];
    }

    public function requiresProofUpload(): bool
    {
        return true;
    }

    public function requiresUniqueCode(): bool
    {
        return true;
    }

    public function createTransaction(Order $order): ?string
    {
        return null;
    }

    public function checkoutUrl(Order $order): ?string
    {
        return null;
    }
}
