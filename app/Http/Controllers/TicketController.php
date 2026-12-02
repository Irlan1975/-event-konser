<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->where('status', 'paid')
            ->with(['concert', 'items.ticketCategory', 'tickets'])
            ->latest('paid_at')
            ->get();

        return view('tickets.index', compact('orders'));
    }

    public function pdf(Request $request, Ticket $ticket, QrCodeService $qrCode): Response
    {
        $ticket->load('orderItem.ticketCategory.concert', 'orderItem.order');
        $order = $ticket->orderItem->order;

        abort_unless($order->user_id === $request->user()->id && $order->isPaid(), 403);

        $pdf = Pdf::loadView('tickets.pdf', [
            'ticket' => $ticket,
            'concert' => $ticket->orderItem->ticketCategory->concert,
            'category' => $ticket->orderItem->ticketCategory,
            'order' => $order,
            'qr' => $qrCode->pngDataUri($ticket->ticket_code, 360),
        ])->setPaper('a5', 'portrait');

        return $pdf->download('tiket-'.$ticket->ticket_code.'.pdf');
    }
}
