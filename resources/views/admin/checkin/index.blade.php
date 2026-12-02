@extends('layouts.admin')

@section('title', 'Check-in — Admin NeonTix')
@section('eyebrow', 'Pintu Masuk')
@section('heading', 'Check-in Pengunjung')

@section('content')
    <div x-data="qrScanner" class="grid gap-5 xl:grid-cols-3">
        <div class="card p-6 xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display text-2xl text-white uppercase">Scan QR Code</h2>
                    <p class="text-xs text-zinc-500">Gunakan kamera belakang HP. Pastikan pencahayaan cukup.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" @click="start()" x-show="!active" class="btn-neon !px-4 !py-2.5 text-xs">Mulai Kamera</button>
                    <button type="button" @click="stop()" x-show="active" x-cloak class="btn-ghost !px-4 !py-2.5 text-xs">Matikan Kamera</button>
                </div>
            </div>

            <div id="qr-reader" class="mt-4 overflow-hidden rounded-xl border border-white/10 bg-ink" style="min-height: 240px;"></div>
            <p class="mt-2 text-xs text-zinc-500" x-text="message"></p>

            <div x-show="!active" class="mt-3 flex flex-wrap items-center gap-3">
                <label class="btn-ghost cursor-pointer !px-4 !py-2 text-[11px]">
                    Unggah QR
                    <input type="file" accept="image/*" class="sr-only" @change="scanFile($event)">
                </label>
                <span class="text-xs text-zinc-600">Pindai dari gambar jika kamera tidak tersedia.</span>
            </div>

            <form x-ref="form" method="POST" action="{{ route('admin.checkin.store') }}" class="mt-6 border-t border-white/10 pt-5">
                @csrf
                <label class="label" for="code">Atau input kode tiket manual</label>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <input id="code" name="code" type="text" required autocomplete="off" class="field font-mono uppercase" placeholder="TKT-XXXXXXXXXX">
                    <button type="submit" class="btn-neon shrink-0">Check-in</button>
                </div>
                @error('code') <p class="mt-1 text-xs text-rose-400">{{ $message }}</p> @enderror
            </form>

            @if (session('checkin_error'))
                <div class="mt-5 rounded-xl border border-rose-400/40 bg-rose-400/10 p-4">
                    <p class="text-xs font-bold tracking-widest text-rose-300 uppercase">Check-in ditolak</p>
                    <p class="mt-1 text-sm text-rose-200">{{ session('checkin_error') }}</p>
                </div>
            @endif

            @if (session('checkin_success'))
                <div class="mt-5 rounded-xl border border-neon/40 bg-neon/10 p-4">
                    <p class="text-xs font-bold tracking-widest text-neon uppercase">✓ Check-in berhasil</p>
                    <p class="mt-2 text-lg font-bold text-white">{{ session('checkin_success.name') }}</p>
                    <p class="text-sm text-zinc-300">{{ session('checkin_success.category') }} · {{ session('checkin_success.concert') }}</p>
                    <p class="mt-1 font-mono text-xs text-zinc-400">{{ session('checkin_success.code') }}</p>
                </div>
            @endif
        </div>

        <div class="space-y-5">
            <div class="card p-6">
                <p class="text-[10px] font-bold tracking-widest text-zinc-500 uppercase">Sudah masuk hari ini</p>
                <p class="font-display mt-1 text-4xl text-neon">{{ number_format($checkedInCount, 0, ',', '.') }}</p>
                <p class="text-xs text-zinc-500">pengunjung</p>
            </div>

            <div class="card overflow-hidden">
                <div class="border-b border-white/10 px-5 py-4">
                    <h2 class="font-display text-xl text-white uppercase">Check-in Terakhir</h2>
                </div>
                <div class="divide-y divide-white/5">
                    @forelse ($todayCheckins as $ticket)
                        <div class="px-5 py-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-white">{{ $ticket->holder_name }}</p>
                                <span class="text-[10px] text-zinc-500">{{ $ticket->checked_in_at->format('H:i') }}</span>
                            </div>
                            <p class="text-xs text-zinc-500">{{ $ticket->orderItem->ticketCategory->name }} · {{ $ticket->orderItem->ticketCategory->concert->title }}</p>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-xs text-zinc-500">Belum ada check-in hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
