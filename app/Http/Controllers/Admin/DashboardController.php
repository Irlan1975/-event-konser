<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $revenue = (float) Order::query()
            ->where('status', Order::STATUS_PAID)
            ->sum('total');

        $uniqueCodes = (int) Order::query()
            ->where('status', Order::STATUS_PAID)
            ->sum('unique_code');

        $sold = Ticket::query()->count();
        $stock = (int) TicketCategory::query()->sum('stock');
        $pendingVerification = Order::query()->where('status', Order::STATUS_WAITING)->count();
        $paidOrders = Order::query()->where('status', Order::STATUS_PAID)->count();
        $activeConcerts = Concert::query()->where('status', Concert::STATUS_PUBLISHED)->count();

        $start = now()->subDays(13)->startOfDay();

        $daily = Order::query()
            ->where('status', Order::STATUS_PAID)
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $start)
            ->get()
            ->groupBy(fn (Order $order): string => $order->paid_at->format('Y-m-d'))
            ->map(fn ($orders): float => (float) $orders->sum(fn (Order $order): float => $order->grandTotal()));

        $chart = collect(range(0, 13))->map(function (int $offset) use ($start, $daily): array {
            $date = $start->copy()->addDays($offset);

            return [
                'label' => $date->translatedFormat('d M'),
                'value' => (float) ($daily[$date->toDateString()] ?? 0),
            ];
        });

        $maxChart = max(1, $chart->max('value'));

        return view('admin.dashboard', [
            'revenue' => $revenue + $uniqueCodes,
            'sold' => $sold,
            'stock' => $stock,
            'pendingVerification' => $pendingVerification,
            'paidOrders' => $paidOrders,
            'activeConcerts' => $activeConcerts,
            'chart' => $chart,
            'maxChart' => $maxChart,
            'recentOrders' => Order::query()
                ->with('concert')
                ->latest()
                ->take(6)
                ->get(),
        ]);
    }
}
