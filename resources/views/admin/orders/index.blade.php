@extends('layouts.admin')

@section('title', 'Pesanan — Admin NeonTix')
@section('eyebrow', 'Transaksi')
@section('heading', 'Kelola Pesanan')

@section('content')
    <form method="GET" class="flex flex-wrap gap-2">
        <input name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Kode pesanan, nama, email..." class="field !w-64">
        <select name="status" class="field !w-52">
            <option value="">Semua status</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="concert_id" class="field !w-56">
            <option value="">Semua konser</option>
            @foreach ($concerts as $concert)
                <option value="{{ $concert->id }}" @selected((int) ($filters['concert_id'] ?? 0) === $concert->id)>{{ $concert->title }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-ghost !px-4 !py-2.5 text-xs">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn-ghost !px-4 !py-2.5 text-xs">Reset</a>
    </form>

    <div class="card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-dark">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Konser</th>
                        <th>Pemesan</th>
                        <th class="text-center">Tiket</th>
                        <th class="text-right">Total</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="font-mono text-xs text-zinc-300">{{ $order->order_code }}</td>
                            <td class="max-w-[200px] truncate text-zinc-300">{{ $order->concert->title }}</td>
                            <td>
                                <p class="text-zinc-200">{{ $order->customer_name }}</p>
                                <p class="text-xs text-zinc-500">{{ $order->customer_email }}</p>
                            </td>
                            <td class="text-center text-zinc-300">{{ $order->items_sum_quantity ?? $order->totalQuantity() }}</td>
                            <td class="text-right font-semibold text-white"><x-rupiah :value="$order->grandTotal()" /></td>
                            <td><x-status-badge :order="$order" /></td>
                            <td class="text-xs text-zinc-400">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-neon uppercase">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-12 text-center text-sm text-zinc-500">Tidak ada pesanan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $orders->links('partials.pagination') }}</div>
@endsection
