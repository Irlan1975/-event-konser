@extends('layouts.public')

@section('title', $concert->title.' — NeonTix')
@section('description', \Illuminate\Support\Str::limit(strip_tags($concert->description), 150))

@php
    $isPast = $concert->isPast();
    $isExternal = $concert->isExternal();
    $isDemo = $concert->isDemo();
    $totalStock = $concert->ticketCategories->sum('stock');
@endphp

@section('content')
    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-zinc-500" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-neon">Beranda</a>
            <span>/</span>
            <a href="{{ route('concerts.index') }}" class="hover:text-neon">Konser</a>
            <span>/</span>
            <span class="text-zinc-300">{{ $concert->title }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- POSTER & INFO --}}
            <div class="lg:col-span-4">
                <div class="relative overflow-hidden rounded-3xl border border-line bg-ink-soft">
                    <div class="aspect-[4/5]">
                        <x-poster :concert="$concert" :eager="true" />
                    </div>
                    <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                        @if ($isDemo)
                            <span class="badge border-amber-400/50 bg-ink/85 text-amber-200 backdrop-blur">Demo</span>
                        @else
                            <span class="badge border-neon/50 bg-ink/85 text-neon backdrop-blur">Event Resmi</span>
                        @endif
                        @if ($isPast)
                            <span class="badge border-white/20 bg-ink/85 text-zinc-300 backdrop-blur">Sudah Lewat</span>
                        @endif
                    </div>
                </div>

                <div class="card mt-5 space-y-4 p-5 text-sm">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 text-neon">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">{{ $concert->start_at->translatedFormat('l, d F Y') }}</p>
                            <p class="text-zinc-400">
                                {{ $concert->start_at->format('H:i') }} WIB
                                @if ($concert->end_at) – {{ $concert->end_at->format('H:i') }} WIB @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 text-neon">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s7-5.1 7-11a7 7 0 1 0-14 0c0 5.9 7 11 7 11Z" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-white">{{ $concert->venue }}</p>
                            <p class="text-zinc-400">{{ $concert->address }}, {{ $concert->city }}</p>
                            @if ($concert->map_url)
                                <a href="{{ $concert->map_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block text-xs font-bold tracking-wider text-neon uppercase hover:text-white">Buka di peta →</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 border-t border-line pt-4">
                        <span class="badge border-line bg-white/5 text-zinc-300">{{ $concert->genre }}</span>
                        <span class="text-xs text-zinc-500">{{ $concert->city }}</span>
                    </div>
                </div>

                @if ($isExternal)
                    <div class="card mt-5 p-5">
                        <p class="text-[11px] font-bold tracking-widest text-zinc-500 uppercase">Sumber Resmi</p>
                        <p class="mt-2 text-sm font-semibold text-white">{{ $concert->official_source }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-zinc-400">
                            Data event, jadwal, dan harga mengacu pada pengumuman resmi promoter di {{ $concert->officialHost() }}. Tiket bisa dipesan di NeonTix atau langsung di kanal resmi promoter.
                        </p>
                        <a href="{{ $concert->official_url }}" target="_blank" rel="noopener noreferrer" class="btn-ghost mt-4 w-full !py-2.5 text-xs">
                            Kunjungi Sumber Resmi ↗
                        </a>
                    </div>
                @elseif ($isDemo)
                    <div class="mt-5 rounded-2xl border border-amber-400/30 bg-amber-400/5 p-5">
                        <p class="text-[11px] font-bold tracking-widest text-amber-200 uppercase">Event Demonstrasi</p>
                        <p class="mt-2 text-xs leading-relaxed text-amber-100/80">
                            Event ini fiktif dan hanya dipakai untuk menguji alur pemesanan NeonTix. Bukan event nyata dan bukan penjualan tiket resmi.
                        </p>
                    </div>
                @endif
            </div>

            {{-- DETAIL --}}
            <div class="lg:col-span-8">
                <p class="eyebrow">{{ $concert->genre }} · {{ $concert->city }}</p>
                <h1 class="font-display mt-2 text-4xl leading-[1.02] text-white sm:text-5xl lg:text-6xl">{{ $concert->title }}</h1>

                @if ($concert->artists->isNotEmpty())
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($concert->artists as $artist)
                            <span class="rounded-full border border-line bg-ink-soft px-3 py-1.5 text-xs font-semibold text-zinc-200">{{ $artist->name }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-6 max-w-3xl text-sm leading-relaxed text-zinc-300">
                    {!! nl2br(e($concert->description)) !!}
                </div>

                {{-- TICKETS --}}
                <div class="mt-10" id="tiket">
                    @if ($isPast)
                        <h2 class="font-display text-2xl text-white sm:text-3xl">Arsip Event</h2>
                        <div class="card mt-4 p-6">
                            <p class="text-sm text-zinc-300">Konser ini sudah berlangsung pada {{ $concert->start_at->translatedFormat('d F Y') }}. Penjualan tiket sudah ditutup.</p>
                            <a href="{{ route('concerts.index', ['waktu' => 'past']) }}" class="btn-ghost mt-4 !py-2.5 text-xs">Lihat Event Lampau Lainnya</a>
                        </div>
                    @else
                        @php
                            $selectable = $concert->ticketCategories->map(fn ($category) => [
                                'id' => $category->id,
                                'name' => $category->name,
                                'price' => (float) $category->price,
                                'stock' => (int) $category->stock,
                                'available' => $category->isOnSale(),
                                'description' => $category->description,
                                'status' => $category->saleStatusLabel(),
                                'qty' => 0,
                            ])->values();
                        @endphp

                        <div x-data="{
                                max: {{ \App\Services\OrderService::MAX_TICKETS_PER_ORDER }},
                                items: {{ \Illuminate\Support\Js::from($selectable) }},
                                totalTickets() { return this.items.reduce((sum, item) => sum + item.qty, 0); },
                                totalPrice() { return this.items.reduce((sum, item) => sum + item.qty * item.price, 0); },
                                add(item) { if (!item.available || this.totalTickets() >= this.max || item.qty >= item.stock) return; item.qty++; },
                                remove(item) { if (item.qty > 0) item.qty--; },
                                format(value) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(value); }
                             }">
                            <div class="flex flex-wrap items-end justify-between gap-3">
                                <div>
                                    <h2 class="font-display text-2xl text-white sm:text-3xl">Pilih Tiket</h2>
                                    @if ($isExternal)
                                        <p class="mt-1 max-w-2xl text-xs text-zinc-400">
                                            Kategori dan harga mengacu pada pengumuman resmi promoter ({{ $concert->officialHost() }}). Kuota tiket di NeonTix adalah kuota aplikasi. Maks. {{ \App\Services\OrderService::MAX_TICKETS_PER_ORDER }} tiket per transaksi.
                                        </p>
                                    @else
                                        <p class="mt-1 text-xs text-zinc-400">Pilih kategori dan jumlah tiket, lalu lanjut ke checkout. Maks. {{ \App\Services\OrderService::MAX_TICKETS_PER_ORDER }} tiket per transaksi.</p>
                                    @endif
                                </div>
                                <div class="flex flex-col items-end gap-1.5">
                                    @if ($isExternal)
                                        <span class="badge border-neon/40 bg-neon/10 text-neon">Harga Resmi Promoter</span>
                                    @endif
                                    <span class="text-xs text-zinc-500">{{ $totalStock }} tiket tersisa</span>
                                </div>
                            </div>

                            @if ($concert->ticketCategories->isEmpty())
                                <div class="card mt-4 p-6 text-sm text-zinc-400">Kategori tiket belum tersedia. Cek kembali nanti.</div>
                            @else
                                <div class="mt-4 space-y-3">
                                    <template x-for="item in items" :key="item.id">
                                        <div class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between" :class="item.available ? '' : 'opacity-60'">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h3 class="text-base font-bold text-white" x-text="item.name"></h3>
                                                    <span class="badge"
                                                          :class="item.available ? 'border-neon/40 bg-neon/10 text-neon' : 'border-line bg-white/5 text-zinc-400'"
                                                          x-text="item.available ? 'Tersedia' : item.status"></span>
                                                </div>
                                                <p class="mt-1 max-w-xl text-sm text-zinc-400" x-show="item.description" x-text="item.description"></p>
                                                <p class="mt-2 text-xs text-zinc-500">
                                                    <template x-if="item.available">
                                                        <span>Sisa <span class="font-semibold text-zinc-300" x-text="item.stock"></span> tiket</span>
                                                    </template>
                                                    <template x-if="!item.available">
                                                        <span>Tidak dapat dipilih saat ini</span>
                                                    </template>
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-between gap-4 sm:justify-end">
                                                <p class="font-display text-xl text-neon" x-text="format(item.price)"></p>
                                                <div class="flex items-center gap-1 rounded-full border border-line bg-ink-soft p-1" x-show="item.available">
                                                    <button type="button" @click="remove(item)" class="grid h-8 w-8 place-items-center rounded-full text-zinc-300 transition-colors hover:bg-white/10" :disabled="item.qty === 0" aria-label="Kurangi jumlah">−</button>
                                                    <span class="w-8 text-center text-sm font-bold text-white" x-text="item.qty"></span>
                                                    <button type="button" @click="add(item)" class="grid h-8 w-8 place-items-center rounded-full text-zinc-300 transition-colors hover:bg-white/10 disabled:opacity-30" :disabled="totalTickets() >= max || item.qty >= item.stock" aria-label="Tambah jumlah">+</button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <form method="GET" action="{{ route('checkout.create', $concert) }}" class="card mt-5 flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-xs font-semibold tracking-widest text-zinc-500 uppercase">Total pilihan</p>
                                        <p class="mt-1 flex items-baseline gap-3">
                                            <span class="font-display text-3xl text-neon" x-text="format(totalPrice())"></span>
                                            <span class="text-xs text-zinc-400"><span x-text="totalTickets()"></span> tiket</span>
                                        </p>
                                    </div>
                                    <div class="flex flex-col items-stretch gap-2 sm:items-end">
                                        <template x-for="item in items" :key="'input-' + item.id">
                                            <input type="hidden" :name="'items[' + item.id + ']'" :value="item.qty" :disabled="item.qty === 0">
                                        </template>
                                        <button type="submit" class="btn-neon" :disabled="totalTickets() === 0" :class="totalTickets() === 0 ? 'opacity-40' : ''">
                                            Lanjut ke Checkout →
                                        </button>
                                        @guest
                                            <p class="text-center text-xs text-zinc-500 sm:text-right">
                                                Anda akan diarahkan ke halaman masuk. Belum punya akun?
                                                <a href="{{ route('register') }}" class="text-neon hover:underline">Daftar gratis</a>.
                                            </p>
                                        @endguest
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- LINEUP --}}
                @if ($concert->artists->isNotEmpty())
                    <div class="mt-10">
                        <h2 class="font-display text-2xl text-white sm:text-3xl">Lineup</h2>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($concert->artists as $artist)
                                <div class="card flex items-center gap-4 p-3.5">
                                    @if ($artist->photoUrl())
                                        <img src="{{ $artist->photoUrl() }}" alt="{{ $artist->name }}" class="h-12 w-12 rounded-full object-cover" loading="lazy">
                                    @else
                                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full border border-line bg-ink-soft font-display text-base text-neon">{{ $artist->initials() }}</span>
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
                        <h2 class="font-display text-2xl text-white sm:text-3xl">Rundown Acara</h2>
                        <ol class="mt-4 space-y-4 border-l border-line pl-6">
                            @foreach ($concert->rundown as $item)
                                <li class="relative">
                                    <span class="absolute top-1.5 -left-[30px] h-2.5 w-2.5 rounded-full bg-neon"></span>
                                    <p class="text-xs font-bold tracking-widest text-neon uppercase">{{ $item['time'] ?? '—' }} WIB</p>
                                    <p class="mt-0.5 text-sm text-zinc-300">{{ $item['activity'] ?? '' }}</p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                {{-- TERMS & FAQ --}}
                <div class="mt-10 grid gap-6 md:grid-cols-2">
                    <div>
                        <h2 class="font-display text-xl text-white sm:text-2xl">Syarat & Ketentuan</h2>
                        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-zinc-400">
                            {{ $concert->terms ?: 'Tiket yang sudah dibeli tidak dapat dikembalikan. Satu QR code berlaku untuk satu orang dan hanya dapat dipakai sekali. Pengunjung wajib membawa identitas sesuai nama pemilik tiket.' }}
                        </div>
                    </div>
                    <div>
                        <h2 class="font-display text-xl text-white sm:text-2xl">FAQ</h2>
                        <div class="mt-3 space-y-2">
                            @forelse ($concert->faqs ?? [] as $faq)
                                <details class="card group p-4">
                                    <summary class="flex cursor-pointer items-center justify-between gap-3 text-sm font-semibold text-zinc-200">
                                        {{ $faq['question'] ?? '' }}
                                        <span class="text-neon transition-transform group-open:rotate-45">+</span>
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
            <section class="mt-16 border-t border-line pt-10">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Rekomendasi</p>
                        <h2 class="font-display mt-2 text-2xl text-white sm:text-3xl">Konser Serupa</h2>
                    </div>
                    <a href="{{ route('concerts.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase transition-colors hover:text-neon">Semua konser →</a>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-concert-card :concert="$item" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
