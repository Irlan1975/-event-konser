@extends('layouts.public')

@section('title', 'Pesanan '.$order->order_code.' — NeonTix')

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <nav class="mb-6 flex items-center gap-2 text-xs text-zinc-500">
            <a href="{{ route('orders.index') }}" class="hover:text-neon">Pesanan Saya</a>
            <span>/</span>
            <span class="text-zinc-300">{{ $order->order_code }}</span>
        </nav>

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="font-display text-4xl text-white uppercase">Detail Pesanan</h1>
                    <x-status-badge :order="$order" />
                </div>
                <p class="mt-2 font-mono text-sm text-zinc-400">{{ $order->order_code }}</p>
            </div>
            @if ($order->isPaid())
                <a href="{{ route('tickets.index') }}" class="btn-neon">Lihat E-Ticket</a>
            @endif
        </div>

        @if ($order->status === \App\Models\Order::STATUS_REJECTED && $order->rejection_reason)
            <div class="mt-6 rounded-xl border border-rose-400/30 bg-rose-400/10 px-4 py-3 text-sm text-rose-200">
                <p class="font-semibold">Pembayaran ditolak</p>
                <p class="mt-1">{{ $order->rejection_reason }}</p>
                <p class="mt-1 text-xs text-rose-300/80">Silakan buat pesanan baru jika masih ingin membeli tiket.</p>
            </div>
        @endif

        @if (in_array($order->status, [\App\Models\Order::STATUS_CANCELLED, \App\Models\Order::STATUS_EXPIRED], true))
            <div class="mt-6 rounded-xl border border-white/15 bg-white/5 px-4 py-3 text-sm text-zinc-300">
                Pesanan ini sudah {{ $order->statusLabel() }}. Stok tiket telah dikembalikan ke penjualan.
            </div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-3">
                @if ($order->isPendingPayment() && $requiresProof)
                    <div class="card p-6" x-data="{ copied: '' }">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Instruksi Pembayaran</h2>
                                <p class="mt-1 text-xs text-zinc-500">Transfer tepat sampai 3 digit terakhir agar mudah diverifikasi.</p>
                            </div>
                            <div class="rounded-xl border border-amber-400/30 bg-amber-400/10 px-3 py-2 text-xs text-amber-200"
                                 x-data="{
                                    deadline: new Date('{{ $order->expired_at->toIso8601String() }}').getTime(),
                                    left: '',
                                    init() {
                                        const tick = () => {
                                            const diff = this.deadline - Date.now();
                                            if (diff <= 0) { this.left = 'Waktu habis'; return; }
                                            const h = Math.floor(diff / 3600000);
                                            const m = Math.floor(diff / 60000) % 60;
                                            const s = Math.floor(diff / 1000) % 60;
                                            this.left = `${h}j ${m}m ${s}d`;
                                        };
                                        tick();
                                        setInterval(tick, 1000);
                                    }
                                 }">
                                Bayar dalam <span class="font-bold" x-text="left"></span>
                            </div>
                        </div>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 rounded-lg bg-ink-soft px-4 py-3">
                                <dt class="text-zinc-400">Bank</dt>
                                <dd class="font-semibold text-white">{{ $payment['bank'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 rounded-lg bg-ink-soft px-4 py-3">
                                <dt class="text-zinc-400">Nomor rekening</dt>
                                <dd class="flex items-center gap-2">
                                    <span class="font-mono text-base font-semibold text-white">{{ $payment['account_number'] }}</span>
                                    <button type="button" @click="navigator.clipboard.writeText('{{ $payment['account_number'] }}'); copied = 'rekening'" class="text-[10px] font-bold tracking-wider text-neon uppercase">Salin</button>
                                </dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 rounded-lg bg-ink-soft px-4 py-3">
                                <dt class="text-zinc-400">Atas nama</dt>
                                <dd class="font-semibold text-white">{{ $payment['account_name'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 rounded-lg border border-neon/30 bg-neon/5 px-4 py-3">
                                <dt class="text-zinc-300">Jumlah transfer</dt>
                                <dd class="flex items-center gap-2">
                                    <span class="font-display text-2xl text-neon"><x-rupiah :value="$order->grandTotal()" /></span>
                                    <button type="button" @click="navigator.clipboard.writeText('{{ (int) $order->grandTotal() }}'); copied = 'total'" class="text-[10px] font-bold tracking-wider text-neon uppercase">Salin</button>
                                </dd>
                            </div>
                        </dl>

                        <p class="mt-4 rounded-lg border border-white/10 bg-ink-soft px-4 py-3 text-xs leading-relaxed text-zinc-400">
                            Nominal di atas terdiri dari total tiket <x-rupiah :value="$order->total" /> ditambah
                            kode unik <span class="font-bold text-zinc-200">{{ $order->unique_code }}</span>.
                            Cantumkan kode pesanan <span class="font-mono text-zinc-200">{{ $order->order_code }}</span> pada berita transfer.
                        </p>

                        <form method="POST" action="{{ route('orders.proof', $order) }}" enctype="multipart/form-data" class="mt-6 border-t border-white/10 pt-5">
                            @csrf
                            <label class="label" for="proof">Unggah bukti transfer</label>
                            <input id="proof" name="proof" type="file" accept="image/png,image/jpeg,image/webp" required
                                   class="block w-full cursor-pointer rounded-xl border border-dashed border-white/20 bg-ink-soft px-4 py-4 text-sm text-zinc-400 file:mr-4 file:rounded-full file:border-0 file:bg-neon file:px-4 file:py-2 file:text-xs file:font-bold file:text-ink">
                            <p class="mt-2 text-xs text-zinc-500">Format JPG, PNG, atau WEBP. Maksimal 4 MB.</p>
                            <button type="submit" class="btn-neon mt-4 w-full">Kirim Bukti Transfer</button>
                        </form>
                    </div>
                @endif

                @if ($order->isPendingPayment() && ! $requiresProof)
                    <div class="card p-6" x-data="{ copied: '' }">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Pembayaran Online</h2>
                                <p class="mt-1 text-xs text-zinc-500">Metode: {{ $gatewayName ?? '' }}. Selesaikan pembayaran sebelum batas waktu.</p>
                            </div>
                            <div class="rounded-xl border border-amber-400/30 bg-amber-400/10 px-3 py-2 text-xs text-amber-200"
                                 x-data="{
                                    deadline: new Date('{{ $order->expired_at->toIso8601String() }}').getTime(),
                                    left: '',
                                    init() {
                                        const tick = () => {
                                            const diff = this.deadline - Date.now();
                                            if (diff <= 0) { this.left = 'Waktu habis'; return; }
                                            const h = Math.floor(diff / 3600000);
                                            const m = Math.floor(diff / 60000) % 60;
                                            const s = Math.floor(diff / 1000) % 60;
                                            this.left = `${h}j ${m}m ${s}d`;
                                        };
                                        tick();
                                        setInterval(tick, 1000);
                                    }
                                 }">
                                Bayar dalam <span class="font-bold" x-text="left"></span>
                            </div>
                        </div>

                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4 rounded-lg bg-ink-soft px-4 py-3">
                                <dt class="text-zinc-400">Penyedia</dt>
                                <dd class="font-semibold text-white">{{ $payment['provider'] ?? 'Midtrans' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 rounded-lg border border-neon/30 bg-neon/5 px-4 py-3">
                                <dt class="text-zinc-300">Jumlah bayar</dt>
                                <dd class="font-display text-2xl text-neon"><x-rupiah :value="$order->grandTotal()" /></dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
                            @if ($paymentUrl)
                                <a href="{{ $paymentUrl }}" target="_blank" rel="noopener" class="btn-neon flex-1 text-center">Buka Halaman Pembayaran</a>
                            @endif
                            <a href="{{ route('orders.payment.callback', $order) }}" class="btn-ghost flex-1 text-center">Cek Status Pembayaran</a>
                        </div>

                        <p class="mt-4 text-xs leading-relaxed text-zinc-500">
                            Setelah pembayaran berhasil, status akan diperbarui otomatis. Jika belum berubah, klik "Cek Status Pembayaran".
                        </p>
                    </div>
                @endif

                @if ($order->isAwaitingVerification() && $order->paymentProofUrl())
                    <div class="card p-6">
                        <h2 class="text-sm font-bold tracking-widest text-sky-300 uppercase">Menunggu Verifikasi</h2>
                        <p class="mt-1 text-sm text-zinc-400">Bukti transfer sudah diterima. Admin akan memverifikasi maksimal 1×24 jam pada hari kerja.</p>
                        <div class="mt-4 overflow-hidden rounded-xl border border-white/10">
                            <img src="{{ $order->paymentProofUrl() }}" alt="Bukti transfer" class="max-h-[420px] w-full object-contain bg-ink">
                        </div>
                    </div>
                @endif

                @if ($order->isPaid() && $order->tickets->isNotEmpty())
                    <div class="card p-6">
                        <h2 class="text-sm font-bold tracking-widest text-neon uppercase">E-Ticket Anda</h2>
                        <p class="mt-1 text-sm text-zinc-400">Tunjukkan QR code berikut di pintu masuk. Setiap tiket hanya berlaku sekali.</p>
                        <div class="mt-4 space-y-2">
                            @foreach ($order->tickets as $ticket)
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-white/10 bg-ink-soft px-4 py-3">
                                    <div>
                                        <p class="font-mono text-xs text-zinc-400">{{ $ticket->ticket_code }}</p>
                                        <p class="text-sm font-semibold text-white">{{ $ticket->holder_name }}</p>
                                    </div>
                                    <a href="{{ route('tickets.pdf', $ticket) }}" class="btn-ghost !px-4 !py-2 text-xs">Unduh PDF</a>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('tickets.index') }}" class="btn-neon mt-4 w-full">Lihat Semua E-Ticket</a>
                    </div>
                @endif

                <div class="card p-6">
                    <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Rincian Tiket</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="table-dark">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-center">Jumlah</th>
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
                                        <td class="text-right font-semibold text-white"><x-rupiah :value="$item->subtotal()" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-right text-xs text-zinc-500">Subtotal tiket</td>
                                    <td class="px-4 py-2 text-right text-zinc-200"><x-rupiah :value="$order->subtotal ?? $order->total" /></td>
                                </tr>
                                @if ((float) $order->discount_amount > 0)
                                    <tr>
                                        <td colspan="3" class="px-4 py-2 text-right text-xs text-zinc-500">Diskon voucher {{ $order->voucher_code }}</td>
                                        <td class="px-4 py-2 text-right text-neon">-<x-rupiah :value="$order->discount_amount" /></td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-right text-xs text-zinc-500">Total tiket</td>
                                    <td class="px-4 py-2 text-right text-zinc-200"><x-rupiah :value="$order->total" /></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-right text-xs text-zinc-500">Kode unik</td>
                                    <td class="px-4 py-2 text-right text-zinc-200">{{ $order->unique_code }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="px-4 py-2 text-right text-xs font-bold tracking-widest text-zinc-400 uppercase">Total bayar</td>
                                    <td class="px-4 py-2 text-right font-display text-xl text-neon"><x-rupiah :value="$order->grandTotal()" /></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="card sticky top-24 overflow-hidden">
                    <div class="h-40">
                        <x-poster :concert="$order->concert" />
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold tracking-widest text-neon uppercase">{{ $order->concert->genre }}</p>
                        <h2 class="font-display mt-1 text-2xl leading-tight text-white uppercase">{{ $order->concert->title }}</h2>
                        <div class="mt-4 space-y-2 text-xs text-zinc-400">
                            <p><span class="text-zinc-500">Tanggal:</span> {{ $order->concert->start_at->translatedFormat('l, d F Y • H:i') }} WIB</p>
                            <p><span class="text-zinc-500">Venue:</span> {{ $order->concert->venue }}</p>
                            <p><span class="text-zinc-500">Alamat:</span> {{ $order->concert->address }}, {{ $order->concert->city }}</p>
                        </div>

                        <div class="mt-4 space-y-1 border-t border-white/10 pt-4 text-xs text-zinc-400">
                            <p class="flex justify-between"><span>Pemilik tiket</span><span class="font-semibold text-zinc-200">{{ $order->customer_name }}</span></p>
                            <p class="flex justify-between"><span>Email</span><span class="text-zinc-300">{{ $order->customer_email }}</span></p>
                            <p class="flex justify-between"><span>Telepon</span><span class="text-zinc-300">{{ $order->customer_phone }}</span></p>
                        </div>

                        <a href="{{ route('concerts.show', $order->concert) }}" class="btn-ghost mt-5 w-full !py-2.5 text-xs">Lihat Halaman Konser</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
