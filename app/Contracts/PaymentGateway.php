<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGateway
{
    /**
     * Kunci metode pembayaran (disimpan di pesanan).
     */
    public function key(): string;

    /**
     * Nama metode pembayaran yang tampil di antarmuka.
     */
    public function name(): string;

    /**
     * Apakah metode ini tersedia (konfigurasi API lengkap).
     */
    public function isAvailable(): bool;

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

    /**
     * Apakah nominal pembayaran memerlukan kode unik (transfer manual).
     */
    public function requiresUniqueCode(): bool;

    /**
     * Buat transaksi pembayaran online dan kembalikan URL redirect.
     * Null jika metode ini tidak online atau gagal.
     */
    public function createTransaction(Order $order): ?string;

    /**
     * URL pembayaran online untuk pesanan (jika ada).
     */
    public function checkoutUrl(Order $order): ?string;
}
