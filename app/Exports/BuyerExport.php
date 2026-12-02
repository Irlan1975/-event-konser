<?php

namespace App\Exports;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BuyerExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $row = 0;

    /**
     * @return Builder<Ticket>
     */
    public function query(): Builder
    {
        return Ticket::query()
            ->with(['orderItem.ticketCategory.concert', 'orderItem.order'])
            ->orderBy('id');
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No', 'Kode Tiket', 'Nama Pemegang', 'Kategori', 'Konser',
            'Harga', 'Kode Pesanan', 'Status Check-in', 'Waktu Check-in',
        ];
    }

    /**
     * @param  Ticket  $ticket
     * @return array<int, mixed>
     */
    public function map($ticket): array
    {
        $this->row++;
        $item = $ticket->orderItem;

        return [
            $this->row,
            $ticket->ticket_code,
            $ticket->holder_name,
            $item->ticketCategory->name,
            $item->ticketCategory->concert->title,
            (float) $item->price,
            $item->order->order_code,
            $ticket->isCheckedIn() ? 'Sudah Check-in' : 'Belum Check-in',
            $ticket->checked_in_at?->format('d/m/Y H:i'),
        ];
    }
}
