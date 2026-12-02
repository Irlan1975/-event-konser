@extends('layouts.public')

@section('title', 'E-Ticket Saya — NeonTix')

@section('content')
    @php($qr = app(\App\Services\QrCodeService::class))

    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-xs font-bold tracking-[0.25em] text-neon uppercase">Akun Saya</p>
        <h1 class="font-display mt-1 text-5xl text-white uppercase">E-Ticket</h1>
        <p class="mt-2 text-sm text-zinc-400">Tunjukkan QR code di pintu masuk. Setiap tiket hanya dapat dipakai satu kali.</p>

        @if ($orders->isEmpty())
            <div class="card mt-8 flex flex-col items-center px-6 py-20 text-center">
                <p class="font-display text-4xl text-zinc-600">Belum ada e-ticket</p>
                <p class="mt-3 max-w-md text-sm text-zinc-500">E-ticket terbit otomatis setelah pembayaran pesanan Anda diverifikasi.</p>
                <a href="{{ route('concerts.index') }}" class="btn-neon mt-6">Cari Konser</a>
            </div>
        @else
            <div class="mt-8 space-y-8">
                @foreach ($orders as $order)
                    <div>
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="font-display text-2xl text-white uppercase">{{ $order->concert->title }}</h2>
                                <p class="text-xs text-zinc-400">
                                    {{ $order->concert->start_at->translatedFormat('l, d F Y • H:i') }} WIB ·
                                    {{ $order->concert->venue }}, {{ $order->concert->city }}
                                </p>
                            </div>
                            <span class="font-mono text-xs text-zinc-500">{{ $order->order_code }}</span>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($order->tickets as $ticket)
                                @php($category = $ticket->orderItem->ticketCategory)
                                <div class="card overflow-hidden">
                                    <div class="flex items-center justify-between gap-3 border-b border-dashed border-white/15 p-4">
                                        <div>
                                            <p class="text-[10px] font-bold tracking-widest text-neon uppercase">{{ $category->name }}</p>
                                            <p class="mt-1 text-sm font-bold text-white">{{ $ticket->holder_name }}</p>
                                            <p class="font-mono text-[11px] text-zinc-500">{{ $ticket->ticket_code }}</p>
                                        </div>
                                        @if ($ticket->isCheckedIn())
                                            <span class="badge border-sky-400/40 bg-sky-400/10 text-sky-300">Sudah Masuk</span>
                                        @else
                                            <span class="badge border-neon/40 bg-neon/10 text-neon">Aktif</span>
                                        @endif
                                    </div>

                                    <div class="bg-white p-4">
                                        <div class="mx-auto w-40 [&>svg]:h-auto [&>svg]:w-full">
                                            {!! $qr->svg($ticket->ticket_code, 200) !!}
                                        </div>
                                    </div>

                                    <div class="p-4">
                                        <p class="text-center text-[10px] leading-relaxed tracking-wider text-zinc-500 uppercase">
                                            Tunjukkan QR ini kepada panitia<br>Jangan bagikan kode tiket Anda
                                        </p>
                                        <a href="{{ route('tickets.pdf', $ticket) }}" class="btn-ghost mt-3 w-full !py-2.5 text-xs">Unduh PDF</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
