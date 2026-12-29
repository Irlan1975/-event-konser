@extends('layouts.admin')

@section('title', 'Pesanan '.$order->order_code.' — Admin NeonTix')
@section('eyebrow', 'Detail Pesanan')
@section('heading', $order->order_code)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase hover:text-neon">← Semua pesanan</a>
        <x-status-badge :order="$order" />
    </div>

    <div class="grid gap-5 xl:grid-cols-3">
        <div class="space-y-5 xl:col-span-2">
            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Rincian Pesanan</h2>
                <div class="mt-4 overflow-x-auto">
                    <table class="table-dark">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th class="text-center">Qty</th>
                                <th class="text-right">Harga</th>
                                <th class="text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="text-zinc-200">{{ $item->ticketCategory->name }}</td>
                                    <td class="text-center text-zinc-300">{{ $item->quantity }}</td>
                                    <td class="text-right text-zinc-300"><x-rupiah :value="$item->price" /></td>
                                    <td class="text-right text-zinc-200"><x-rupiah :value="$item->subtotal()" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex flex-wrap justify-end gap-8 border-t border-white/10 pt-4 text-sm">
                    <div class="text-right">
                        <p class="text-xs text-zinc-500">Subtotal tiket</p>
                        <p class="text-zinc-200"><x-rupiah :value="$order->subtotal ?? $order->total" /></p>
                    </div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="text-right">
                            <p class="text-xs text-zinc-500">Diskon {{ $order->voucher_code }}</p>
                            <p class="text-neon">-<x-rupiah :value="$order->discount_amount" /></p>
                        </div>
                    @endif
                    <div class="text-right">
                        <p class="text-xs text-zinc-500">Total tiket</p>
                        <p class="text-zinc-200"><x-rupiah :value="$order->total" /></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-zinc-500">Kode unik</p>
                        <p class="text-zinc-200">{{ $order->unique_code }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold tracking-widest text-zinc-400 uppercase">Total bayar</p>
                        <p class="font-display text-xl text-neon"><x-rupiah :value="$order->grandTotal()" /></p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Bukti Transfer</h2>

                @if ($order->paymentProofUrl())
                    <div class="mt-4 overflow-hidden rounded-xl border border-white/10 bg-ink">
                        <a href="{{ $order->paymentProofUrl() }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ $order->paymentProofUrl() }}" alt="Bukti transfer {{ $order->order_code }}" class="max-h-[520px] w-full object-contain">
                        </a>
                    </div>
                    <p class="mt-2 text-xs text-zinc-500">Klik gambar untuk membuka ukuran penuh.</p>
                @else
                    <p class="mt-4 rounded-lg border border-white/10 bg-ink-soft px-4 py-6 text-center text-sm text-zinc-500">Belum ada bukti transfer diunggah.</p>
                @endif

                @if ($order->isAwaitingVerification())
                    <div class="mt-5 grid gap-3 border-t border-white/10 pt-5 sm:grid-cols-2">
                        <form method="POST" action="{{ route('admin.orders.approve', $order) }}" onsubmit="return confirm('Setujui pembayaran ini dan terbitkan e-ticket?')">
                            @csrf
                            <button type="submit" class="btn-neon w-full">✓ Setujui Pembayaran</button>
                        </form>

                        <form method="POST" action="{{ route('admin.orders.reject', $order) }}" class="space-y-2" onsubmit="return confirm('Tolak pembayaran ini? Stok tiket akan dikembalikan.')">
                            @csrf
                            <input name="reason" type="text" required minlength="5" maxlength="500" class="field" placeholder="Alasan penolakan (wajib)">
                            <button type="submit" class="w-full rounded-full border border-rose-400/40 px-6 py-3 text-sm font-bold tracking-wide text-rose-300 uppercase transition hover:bg-rose-400/10">✕ Tolak Pembayaran</button>
                        </form>
                    </div>
                @endif
            </div>

            @if ($order->tickets->isNotEmpty())
                <div class="card p-6">
                    <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Tiket Diterbitkan</h2>
                    <div class="mt-3 overflow-x-auto">
                        <table class="table-dark">
                            <thead>
                                <tr>
                                    <th>Kode Tiket</th>
                                    <th>Pemegang</th>
                                    <th>Kategori</th>
                                    <th>Check-in</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->tickets as $ticket)
                                    <tr>
                                        <td class="font-mono text-xs text-zinc-300">{{ $ticket->ticket_code }}</td>
                                        <td class="text-zinc-200">{{ $ticket->holder_name }}</td>
                                        <td class="text-zinc-400">{{ $ticket->orderItem->ticketCategory->name }}</td>
                                        <td>
                                            @if ($ticket->isCheckedIn())
                                                <span class="badge border-sky-400/40 bg-sky-400/10 text-sky-300">{{ $ticket->checked_in_at->format('d/m H:i') }}</span>
                                            @else
                                                <span class="badge border-white/20 bg-white/5 text-zinc-400">Belum</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="space-y-5">
            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Pemesan</h2>
                <div class="mt-3 space-y-1.5 text-sm">
                    <p class="font-semibold text-white">{{ $order->customer_name }}</p>
                    <p class="text-zinc-400">{{ $order->customer_email }}</p>
                    <p class="text-zinc-400">{{ $order->customer_phone }}</p>
                    <p class="pt-2 text-xs text-zinc-500">Akun: {{ $order->user->name }}</p>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Konser</h2>
                <p class="mt-2 font-semibold text-white">{{ $order->concert->title }}</p>
                <p class="mt-1 text-xs text-zinc-400">{{ $order->concert->start_at->translatedFormat('l, d F Y • H:i') }} WIB</p>
                <p class="text-xs text-zinc-400">{{ $order->concert->venue }}, {{ $order->concert->city }}</p>
                <a href="{{ route('admin.concerts.edit', $order->concert) }}" class="mt-3 inline-block text-xs font-bold text-neon uppercase">Kelola konser →</a>
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Riwayat</h2>
                <div class="mt-3 space-y-2 text-xs text-zinc-400">
                    <p class="flex justify-between"><span>Dibuat</span><span class="text-zinc-200">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span></p>
                    <p class="flex justify-between"><span>Metode bayar</span><span class="text-zinc-200">{{ $order->payment_method ?? '—' }}</span></p>
                    <p class="flex justify-between"><span>Batas bayar</span><span class="text-zinc-200">{{ $order->expired_at->translatedFormat('d M Y, H:i') }}</span></p>
                    <p class="flex justify-between"><span>Dibayar</span><span class="text-zinc-200">{{ $order->paid_at?->translatedFormat('d M Y, H:i') ?? '—' }}</span></p>
                </div>
                @if ($order->rejection_reason)
                    <div class="mt-3 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-300">
                        Alasan ditolak: {{ $order->rejection_reason }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
