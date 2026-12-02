<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Ticket;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'concert_id' => ['nullable', 'integer', 'exists:concerts,id'],
            'kehadiran' => ['nullable', Rule::in(['hadir', 'belum'])],
        ]);

        $tickets = Ticket::query()
            ->with(['orderItem.ticketCategory.concert', 'orderItem.order'])
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(fn (Builder $query) => $query
                    ->where('ticket_code', 'like', "%{$search}%")
                    ->orWhere('holder_name', 'like', "%{$search}%")
                    ->orWhereHas('orderItem.order', fn (Builder $query) => $query
                        ->where('order_code', 'like', "%{$search}%")));
            })
            ->when($filters['concert_id'] ?? null, fn (Builder $query, int $id) => $query
                ->whereHas('orderItem.ticketCategory', fn (Builder $query) => $query->where('concert_id', $id)))
            ->when(($filters['kehadiran'] ?? null) === 'hadir', fn (Builder $query) => $query->whereNotNull('checked_in_at'))
            ->when(($filters['kehadiran'] ?? null) === 'belum', fn (Builder $query) => $query->whereNull('checked_in_at'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'concerts' => Concert::query()->orderBy('title')->get(['id', 'title']),
            'filters' => $filters,
        ]);
    }
}
