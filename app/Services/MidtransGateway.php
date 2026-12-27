<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransGateway implements PaymentGateway
{
    protected string $serverKey;

    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
    }

    public function key(): string
    {
        return 'midtrans';
    }

    public function name(): string
    {
        return 'Pembayaran Online (Midtrans: QRIS, e-wallet, VA, kartu)';
    }

    public function isAvailable(): bool
    {
        return $this->serverKey !== '';
    }

    public function instructions(Order $order): array
    {
        $url = $order->payment_url ?: $this->checkoutUrl($order);

        return [
            'provider' => 'Midtrans',
            'payment_url' => (string) $url,
            'order_code' => $order->order_code,
            'amount' => 'Rp '.number_format($order->grandTotal(), 0, ',', '.'),
            'deadline' => $order->expired_at->translatedFormat('d F Y, H:i').' WIB',
        ];
    }

    public function requiresProofUpload(): bool
    {
        return false;
    }

    public function requiresUniqueCode(): bool
    {
        return false;
    }

    public function createTransaction(Order $order): ?string
    {
        if (! $this->isAvailable()) {
            return null;
        }

        $baseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) round($order->grandTotal()),
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
            ],
            'callbacks' => [
                'finish' => route('orders.payment.callback', $order),
            ],
        ];

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->post($baseUrl, $payload);

            if (! $response->successful()) {
                Log::warning('Midtrans createTransaction failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $data = $response->json();
            $redirectUrl = $data['redirect_url'] ?? null;
            $token = $data['token'] ?? null;

            if ($redirectUrl) {
                $order->update([
                    'payment_reference' => $token,
                    'payment_url' => $redirectUrl,
                ]);
            }

            return $redirectUrl;
        } catch (\Throwable $e) {
            Log::error('Midtrans createTransaction exception: '.$e->getMessage());

            return null;
        }
    }

    public function checkoutUrl(Order $order): ?string
    {
        return $order->payment_url;
    }

    /**
     * Verifikasi status transaksi ke Midtrans.
     *
     * @return string|null status transaksi (settlement, pending, deny, cancel, expire, ...)
     */
    public function transactionStatus(Order $order): ?string
    {
        if (! $this->isAvailable()) {
            return null;
        }

        $baseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2/'.$order->order_code.'/status'
            : 'https://api.sandbox.midtrans.com/v2/'.$order->order_code.'/status';

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->get($baseUrl);

            if (! $response->successful()) {
                return null;
            }

            return $response->json('transaction_status');
        } catch (\Throwable $e) {
            Log::error('Midtrans status exception: '.$e->getMessage());

            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function verifySignature(array $payload): bool
    {
        if (! $this->isAvailable()) {
            return false;
        }

        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals($expected, (string) $signatureKey);
    }
}
