<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SalesExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $row = 0;

    /**
     * @return Builder<Order>
     */
    public function query(): Builder
    {
        return Order::query()
            ->where('status', Order::STATUS_PAID)
            ->with(['concert', 'items'])
            ->orderBy('paid_at');
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No', 'Kode Pesanan', 'Konser', 'Nama Pemesan', 'Email', 'Telepon',
            'Tanggal Pesan', 'Tanggal Bayar', 'Jumlah Tiket', 'Subtotal',
            'Kode Unik', 'Total', 'Status',
        ];
    }

    /**
     * @param  Order  $order
     * @return array<int, mixed>
     */
    public function map($order): array
    {
        $this->row++;

        return [
            $this->row,
            $order->order_code,
            $order->concert->title,
            $order->customer_name,
            $order->customer_email,
            $order->customer_phone,
            $order->created_at->format('d/m/Y H:i'),
            $order->paid_at?->format('d/m/Y H:i'),
            $order->items->sum('quantity'),
            (float) $order->total,
            $order->unique_code,
            $order->grandTotal(),
            $order->statusLabel(),
        ];
    }
}
