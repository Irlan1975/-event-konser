@extends('layouts.public')

@section('title', 'Pesanan Saya — NeonTix')

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-neon uppercase">Akun Saya</p>
                <h1 class="font-display mt-1 text-5xl text-white uppercase">Pesanan Saya</h1>
                <p class="mt-2 text-sm text-zinc-400">Pantau status pembayaran dan akses e-ticket Anda di sini.</p>
            </div>
            <a href="{{ route('concerts.index') }}" class="btn-ghost !py-2.5">Cari Konser</a>
        </div>

        @if ($orders->isEmpty())
            <div class="card mt-8 flex flex-col items-center px-6 py-20 text-center">
                <p class="font-display text-4xl text-zinc-600">Belum ada pesanan</p>
                <p class="mt-3 max-w-md text-sm text-zinc-500">Tiket konser yang Anda beli akan muncul di halaman ini.</p>
                <a href="{{ route('concerts.index') }}" class="btn-neon mt-6">Lihat Konser</a>
            </div>
        @else
            <div class="mt-8 space-y-4">
                @foreach ($orders as $order)
                    <div class="card p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex gap-4">
                                <div class="hidden h-20 w-16 shrink-0 overflow-hidden rounded-lg sm:block">
                                    <x-poster :concert="$order->concert" />
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs text-zinc-400">{{ $order->order_code }}</span>
                                        <x-status-badge :order="$order" />
                                    </div>
                                    <h2 class="mt-1 text-lg font-bold text-white">{{ $order->concert->title }}</h2>
                                    <p class="mt-1 text-xs text-zinc-400">
                                        {{ $order->concert->start_at->translatedFormat('d M Y • H:i') }} WIB ·
                                        {{ $order->totalQuantity() }} tiket ·
                                        {{ $order->items->pluck('ticketCategory.name')->join(', ') }}
                                    </p>
                                    <p class="mt-1 text-xs text-zinc-500">Dipesan {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            <div class="text-left sm:text-right">
                                <p class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase">Total pembayaran</p>
                                <p class="font-display text-2xl text-neon"><x-rupiah :value="$order->grandTotal()" /></p>
                                <div class="mt-2 flex flex-wrap gap-2 sm:justify-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn-ghost !px-4 !py-2 text-xs">Detail</a>
                                    @if ($order->isPaid())
                                        <a href="{{ route('tickets.index') }}" class="btn-neon !px-4 !py-2 text-xs">E-Ticket</a>
                                    @elseif ($order->isPendingPayment())
                                        <a href="{{ route('orders.show', $order) }}" class="btn-neon !px-4 !py-2 text-xs">Bayar</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if ($order->isPendingPayment())
                            <p class="mt-4 rounded-lg border border-amber-400/20 bg-amber-400/5 px-3 py-2 text-xs text-amber-200">
                                Selesaikan pembayaran sebelum {{ $order->expired_at->translatedFormat('d M Y, H:i') }} WIB.
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links('partials.pagination') }}
            </div>
        @endif
    </div>
@endsection
