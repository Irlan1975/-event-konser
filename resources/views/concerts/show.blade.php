@extends('layouts.public')

@section('title', $concert->title.' — NeonTix')
@section('description', \Illuminate\Support\Str::limit(strip_tags($concert->description), 150))

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <nav class="mb-6 flex items-center gap-2 text-xs text-zinc-500">
            <a href="{{ route('home') }}" class="hover:text-neon">Beranda</a>
            <span>/</span>
            <a href="{{ route('concerts.index') }}" class="hover:text-neon">Konser</a>
            <span>/</span>
            <span class="text-zinc-300">{{ $concert->title }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-5">
            {{-- POSTER --}}
            <div class="lg:col-span-2">
                <div class="relative overflow-hidden rounded-3xl border border-white/10 shadow-2xl">
                    <div class="absolute -inset-4 -z-10 rounded-[2rem] bg-neon-purple/20 blur-3xl"></div>
                    <div class="aspect-[4/5]">
                        <x-poster :concert="$concert" />
                    </div>
                </div>

                <div class="card mt-5 space-y-3 p-5 text-sm">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 text-neon">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">{{ $concert->start_at->translatedFormat('l, d F Y') }}</p>
                            <p class="text-zinc-400">
                                {{ $concert->start_at->format('H:i') }} WIB
                                @if ($concert->end_at) — {{ $concert->end_at->format('H:i') }} WIB @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 text-neon">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">{{ $concert->venue }}</p>
                            <p class="text-zinc-400">{{ $concert->address }}, {{ $concert->city }}</p>
                            @if ($concert->map_url)
                                <a href="{{ $concert->map_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block text-xs font-bold tracking-wider text-neon uppercase hover:text-white">Buka di peta →</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3 border-t border-white/5 pt-3">
                        <span class="badge border-neon-purple/40 bg-neon-purple/10 text-neon-purple">{{ $concert->genre }}</span>
                        <span class="text-xs text-zinc-500">{{ $concert->availableStock() }} tiket tersisa</span>
                    </div>
                </div>
            </div>

            {{-- DETAIL --}}
            <div class="lg:col-span-3">
                <p class="text-xs font-bold tracking-[0.25em] text-neon uppercase">{{ $concert->genre }} • {{ $concert->city }}</p>
                <h1 class="font-display mt-2 text-5xl leading-[0.95] text-white uppercase sm:text-6xl">{{ $concert->title }}</h1>

                <div class="prose prose-invert mt-5 max-w-none text-sm leading-relaxed text-zinc-300">
                    {!! nl2br(e($concert->description)) !!}
                </div>

                {{-- LINEUP --}}
                @if ($concert->artists->isNotEmpty())
                    <div class="mt-10">
                        <h2 class="font-display text-3xl text-white uppercase">Lineup</h2>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($concert->artists as $artist)
                                <div class="card flex items-center gap-4 p-3">
                                    @if ($artist->photoUrl())
                                        <img src="{{ $artist->photoUrl() }}" alt="{{ $artist->name }}" class="h-14 w-14 rounded-xl object-cover" loading="lazy">
                                    @else
                                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-neon-purple/40 to-neon-pink/30 font-display text-xl text-white">{{ $artist->initials() }}</span>
                                    @endif
                                    <div>
                                        <p class="text-sm font-bold text-white">{{ $artist->name }}</p>
                                        <p class="text-xs text-zinc-400">
                                            @if ($artist->perform_at)
                                                Tampil {{ $artist->perform_at->format('H:i') }} WIB
                                            @else
                                                Jadwal tampil menyusul
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- RUNDOWN --}}
                @if (! empty($concert->rundown))
                    <div class="mt-10">
                        <h2 class="font-display text-3xl text-white uppercase">Rundown Acara</h2>
                        <ol class="mt-4 space-y-3 border-l border-white/10 pl-5">
                            @foreach ($concert->rundown as $item)
                                <li class="relative">
                                    <span class="absolute top-1.5 -left-[27px] h-2.5 w-2.5 rounded-full bg-neon shadow-[0_0_10px_rgba(198,255,0,0.7)]"></span>
                                    <p class="text-xs font-bold tracking-widest text-neon uppercase">{{ $item['time'] ?? '—' }} WIB</p>
                                    <p class="text-sm text-zinc-300">{{ $item['activity'] ?? '' }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                {{-- TICKETS --}}
                <div class="mt-10" id="tiket">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-3xl text-white uppercase">Kategori Tiket</h2>
                        <span class="text-xs text-zinc-500">Maks. 5 tiket / transaksi</span>
                    </div>

                    @if ($concert->ticketCategories->isEmpty())
                        <div class="card mt-4 p-6 text-sm text-zinc-400">Kategori tiket belum tersedia. Cek kembali nanti.</div>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($concert->ticketCategories as $category)
                                @php
                                    $available = $category->isOnSale();
                                    $soldOut = $category->stock <= 0;
                                @endphp
                                <div class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between {{ $available ? '' : 'opacity-70' }}">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="text-lg font-bold text-white">{{ $category->name }}</h3>
                                            <span class="badge {{ $soldOut ? 'border-rose-400/40 bg-rose-400/10 text-rose-300' : ($available ? 'border-neon/40 bg-neon/10 text-neon' : 'border-white/20 bg-white/5 text-zinc-400') }}">
                                                {{ $category->saleStatusLabel() }}
                                            </span>
                                        </div>
                                        @if ($category->description)
                                            <p class="mt-1 max-w-xl text-sm text-zinc-400">{{ $category->description }}</p>
                                        @endif
                                        <p class="mt-2 text-xs text-zinc-500">
                                            Sisa stok: <span class="font-semibold text-zinc-300">{{ $category->stock }}</span>
                                            @if ($category->sale_end)
                                                • Penjualan berakhir {{ $category->sale_end->translatedFormat('d M Y, H:i') }} WIB
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <p class="font-display text-2xl text-neon"><x-rupiah :value="$category->price" /></p>
                                        @if ($available)
                                            <a href="{{ route('checkout.create', $concert) }}" class="btn-neon mt-2 !px-5 !py-2.5 text-xs">Pilih Tiket</a>
                                        @else
                                            <button type="button" disabled class="btn-neon mt-2 !px-5 !py-2.5 text-xs">Tidak Tersedia</button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="{{ route('checkout.create', $concert) }}" class="btn-neon mt-5 w-full">Beli Tiket Sekarang</a>
                        @guest
                            <p class="mt-2 text-center text-xs text-zinc-500">
                                Anda akan diarahkan ke halaman masuk. Belum punya akun?
                                <a href="{{ route('register') }}" class="text-neon hover:underline">Daftar gratis</a>.
                            </p>
                        @endguest
                    @endif
                </div>

                {{-- TERMS & FAQ --}}
                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    <div>
                        <h2 class="font-display text-2xl text-white uppercase">Syarat &amp; Ketentuan</h2>
                        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-zinc-400">
                            {{ $concert->terms ?: 'Tiket yang sudah dibeli tidak dapat dikembalikan. Satu QR code berlaku untuk satu orang dan hanya dapat dipakai sekali. Pengunjung wajib membawa identitas sesuai nama pemilik tiket.' }}
                        </div>
                    </div>
                    <div>
                        <h2 class="font-display text-2xl text-white uppercase">FAQ</h2>
                        <div class="mt-3 space-y-2">
                            @forelse ($concert->faqs ?? [] as $faq)
                                <details class="card group p-4">
                                    <summary class="flex cursor-pointer items-center justify-between gap-3 text-sm font-semibold text-zinc-200">
                                        {{ $faq['question'] ?? '' }}
                                        <span class="text-neon transition group-open:rotate-45">+</span>
                                    </summary>
                                    <p class="mt-3 text-sm leading-relaxed text-zinc-400">{{ $faq['answer'] ?? '' }}</p>
                                </details>
                            @empty
                                <p class="text-sm text-zinc-500">Belum ada FAQ untuk konser ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RELATED --}}
        @if ($related->isNotEmpty())
            <section class="mt-16">
                <h2 class="font-display text-3xl text-white uppercase">Konser Serupa</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-concert-card :concert="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
