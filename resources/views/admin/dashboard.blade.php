@extends('layouts.admin')

@section('title', 'Dashboard Admin — NeonTix')
@section('eyebrow', 'Ringkasan')
@section('heading', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Total Pendapatan', 'Rp '.number_format($revenue, 0, ',', '.'), 'Pesanan lunas + kode unik', 'text-neon'],
            ['Tiket Terjual', number_format($sold, 0, ',', '.'), 'Stok tersisa: '.number_format($stock, 0, ',', '.').' tiket', 'text-neon-cyan'],
            ['Menunggu Verifikasi', number_format($pendingVerification, 0, ',', '.'), 'Bukti transfer perlu dicek', 'text-amber-300'],
            ['Pesanan Lunas', number_format($paidOrders, 0, ',', '.'), $activeConcerts.' konser aktif', 'text-neon-pink'],
        ] as [$label, $value, $hint, $color])
            <div class="card p-5">
                <p class="text-[10px] font-bold tracking-widest text-zinc-500 uppercase">{{ $label }}</p>
                <p class="font-display mt-2 text-3xl {{ $color }}">{{ $value }}</p>
                <p class="mt-1 text-xs text-zinc-500">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        <div class="card p-6 xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-display text-2xl text-white uppercase">Penjualan 14 Hari Terakhir</h2>
                    <p class="text-xs text-zinc-500">Total pendapatan per hari dari pesanan lunas.</p>
                </div>
                <span class="badge border-neon/30 bg-neon/10 text-neon">Rp {{ number_format($chart->sum('value'), 0, ',', '.') }}</span>
            </div>

            <div class="mt-6 flex h-52 items-end gap-1.5 sm:gap-2">
                @foreach ($chart as $point)
                    <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                        <span class="hidden text-[10px] text-zinc-400 group-hover:block">{{ number_format($point['value'] / 1000, 0, ',', '.') }}k</span>
                        <div class="w-full rounded-t-md bg-gradient-to-t from-neon-purple/60 to-neon transition-all duration-300 group-hover:from-neon/80 group-hover:to-white"
                             style="height: {{ max(2, ($point['value'] / $maxChart) * 100) }}%"
                             title="{{ $point['label'] }}: Rp {{ number_format($point['value'], 0, ',', '.') }}"></div>
                        <span class="rotate-0 text-[9px] tracking-tight text-zinc-600">{{ $point['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card p-6">
            <h2 class="font-display text-2xl text-white uppercase">Aksi Cepat</h2>
            <div class="mt-4 space-y-2.5">
                <a href="{{ route('admin.concerts.create') }}" class="btn-neon w-full !py-2.5 text-xs">+ Konser Baru</a>
                <a href="{{ route('admin.orders.index', ['status' => 'waiting_verification']) }}" class="btn-ghost w-full !py-2.5 text-xs">Verifikasi Pembayaran ({{ $pendingVerification }})</a>
                <a href="{{ route('admin.checkin.index') }}" class="btn-ghost w-full !py-2.5 text-xs">Check-in Pengunjung</a>
                <a href="{{ route('admin.exports.sales') }}" class="btn-ghost w-full !py-2.5 text-xs">Export Laporan Penjualan</a>
            </div>

            <div class="mt-6 rounded-xl border border-white/10 bg-ink-soft p-4">
                <p class="text-[10px] font-bold tracking-widest text-zinc-500 uppercase">Pengunjung hadir hari ini</p>
                <p class="font-display mt-1 text-3xl text-neon">{{ number_format(\App\Models\Ticket::query()->whereDate('checked_in_at', today())->count(), 0, ',', '.') }}</p>
                <a href="{{ route('admin.checkin.index') }}" class="mt-2 inline-block text-xs text-zinc-400 hover:text-neon">Buka halaman check-in →</a>
            </div>
        </div>
    </div>

    <div class="card mt-5 overflow-hidden">
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <h2 class="font-display text-xl text-white uppercase">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase hover:text-neon">Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="table-dark">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Konser</th>
                        <th>Pemesan</th>
                        <th>Status</th>
                        <th class="text-right">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="font-mono text-xs text-zinc-400">{{ $order->order_code }}</td>
                            <td class="font-medium text-zinc-200">{{ $order->concert->title }}</td>
                            <td class="text-zinc-400">{{ $order->customer_name }}</td>
                            <td><x-status-badge :order="$order" /></td>
                            <td class="text-right text-zinc-200"><x-rupiah :value="$order->grandTotal()" /></td>
                            <td class="text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-bold text-neon uppercase">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-sm text-zinc-500">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
