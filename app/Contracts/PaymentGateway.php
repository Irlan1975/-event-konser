<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGateway
{
    /**
     * Nama metode pembayaran yang tampil di antarmuka.
     */
    public function name(): string;

    /**
     * Data instruksi pembayaran untuk sebuah pesanan.
     *
     * @return array<string, string>
     */
    public function instructions(Order $order): array;

    /**
     * Apakah metode ini memerlukan unggah bukti transfer manual.
     */
    public function requiresProofUpload(): bool;
}
