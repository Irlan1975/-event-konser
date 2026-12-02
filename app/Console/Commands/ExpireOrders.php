<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class ExpireOrders extends Command
{
    protected $signature = 'orders:expire';

    protected $description = 'Batalkan pesanan yang melewati batas pembayaran dan kembalikan stok tiket';

    public function handle(OrderService $orders): int
    {
        $count = $orders->expireOverdue();

        $this->info("{$count} pesanan kedaluwarsa diproses.");

        return self::SUCCESS;
    }
}
