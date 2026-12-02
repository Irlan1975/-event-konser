<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([
                Order::STATUS_PENDING, Order::STATUS_WAITING, Order::STATUS_PAID,
                Order::STATUS_REJECTED, Order::STATUS_CANCELLED, Order::STATUS_EXPIRED,
            ])],
            'concert_id' => ['nullable', 'integer', 'exists:concerts,id'],
        ]);

        $orders = Order::query()
            ->with(['concert', 'user'])
            ->withSum('items', 'quantity')
            ->when($filters['q'] ?? null, function (Builder $query, string $search): void {
                $query->where(fn (Builder $query) => $query
                    ->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%"));
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['concert_id'] ?? null, fn (Builder $query, int $id) => $query->where('concert_id', $id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'concerts' => Concert::query()->orderBy('title')->get(['id', 'title']),
            'filters' => $filters,
            'statuses' => $this->statusOptions(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['concert', 'user', 'items.ticketCategory', 'tickets']);

        return view('admin.orders.show', compact('order'));
    }

    public function approve(Order $order, OrderService $orders): RedirectResponse
    {
        try {
            $orders->approve($order);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Pembayaran diverifikasi dan e-ticket berhasil diterbitkan.');
    }

    public function reject(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        try {
            $orders->reject($order, $validated['reason']);
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Pembayaran ditolak dan stok tiket dikembalikan.');
    }

    /**
     * @return array<string, string>
     */
    private function statusOptions(): array
    {
        $statuses = [
            Order::STATUS_PENDING, Order::STATUS_WAITING, Order::STATUS_PAID,
            Order::STATUS_REJECTED, Order::STATUS_CANCELLED, Order::STATUS_EXPIRED,
        ];

        return collect($statuses)
            ->mapWithKeys(fn (string $status) => [$status => (new Order(['status' => $status]))->statusLabel()])
            ->all();
    }
}
