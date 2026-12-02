<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckInRequest;
use App\Models\Ticket;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CheckinController extends Controller
{
    public function index(): View
    {
        $todayCheckins = Ticket::query()
            ->with(['orderItem.ticketCategory.concert'])
            ->whereDate('checked_in_at', today())
            ->latest('checked_in_at')
            ->take(15)
            ->get();

        return view('admin.checkin.index', [
            'todayCheckins' => $todayCheckins,
            'checkedInCount' => Ticket::query()->whereDate('checked_in_at', today())->count(),
        ]);
    }

    public function store(CheckInRequest $request): RedirectResponse
    {
        $code = strtoupper(trim($request->validated()['code']));

        $ticket = Ticket::query()
            ->with(['orderItem.ticketCategory.concert', 'orderItem.order'])
            ->where('ticket_code', $code)
            ->first();

        if (! $ticket) {
            return back()->withInput()->with('checkin_error', 'Tiket tidak ditemukan: '.$code);
        }

        if (! $ticket->orderItem->order->isPaid()) {
            return back()->withInput()->with('checkin_error', 'Tiket ini belum lunas. Minta pengunjung menyelesaikan pembayaran.');
        }

        if ($ticket->isCheckedIn()) {
            return back()->withInput()->with('checkin_error', sprintf(
                'Tiket %s sudah dipakai pada %s.',
                $ticket->ticket_code,
                $ticket->checked_in_at->translatedFormat('d M Y, H:i'),
            ));
        }

        $ticket->update(['checked_in_at' => now()]);

        return back()->with('checkin_success', [
            'code' => $ticket->ticket_code,
            'name' => $ticket->holder_name,
            'category' => $ticket->orderItem->ticketCategory->name,
            'concert' => $ticket->orderItem->ticketCategory->concert->title,
        ]);
    }
}
