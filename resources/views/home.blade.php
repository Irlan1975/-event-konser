@extends('layouts.public')

@section('title', 'NeonTix — Tiket Konser Resmi Indonesia')

@section('content')
    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-line">
        <div class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-6 xl:col-span-5">
                    <p class="eyebrow flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-neon"></span>
                        Tiket konser resmi Indonesia
                    </p>
                    <h1 class="font-display mt-5 text-5xl leading-[0.95] text-white sm:text-6xl xl:text-7xl">
                        Panggung besar.<br>
                        <span class="text-neon">Tiket tanpa ribet.</span>
                    </h1>
                    <p class="mt-5 max-w-lg text-base leading-relaxed text-zinc-400">
                        Dari stadium sampai ballroom. Temukan konser resmi yang akan datang di Indonesia, bandingkan kategori tiket, dan amankan e-ticket QR Anda.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('concerts.index') }}" class="btn-neon">Jelajahi Konser</a>
                        @if ($hero)
                            <a href="{{ route('concerts.show', $hero) }}" class="btn-ghost">Lihat Event Unggulan</a>
                        @endif
                    </div>

                    @if ($hero)
                        <div class="mt-10 border-t border-line pt-6"
                             x-data="{
                                target: new Date('{{ $hero->start_at->toIso8601String() }}').getTime(),
                                days: 0, hours: 0, minutes: 0,
                                init() {
                                    const tick = () => {
                                        const diff = Math.max(0, this.target - Date.now());
                                        this.days = Math.floor(diff / 86400000);
                                        this.hours = Math.floor(diff / 3600000) % 24;
                                        this.minutes = Math.floor(diff / 60000) % 60;
                                    };
                                    tick();
                                    setInterval(tick, 30000);
                                }
                             }">
                            <p class="text-[11px] font-bold tracking-[0.2em] text-zinc-500 uppercase">Menuju {{ \Illuminate\Support\Str::limit($hero->title, 44) }}</p>
                            <div class="mt-3 flex items-center gap-5 text-sm text-zinc-300">
                                <span><span class="font-display text-2xl text-neon" x-text="days"></span> hari</span>
                                <span class="h-4 w-px bg-line"></span>
                                <span><span class="font-display text-2xl text-white" x-text="String(hours).padStart(2, '0')"></span> jam</span>
                                <span class="h-4 w-px bg-line"></span>
                                <span><span class="font-display text-2xl text-white" x-text="String(minutes).padStart(2, '0')"></span> menit</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-6 xl:col-span-7">
                    @if ($hero)
                        <a href="{{ route('concerts.show', $hero) }}" class="group relative block overflow-hidden rounded-3xl border border-line bg-ink-soft">
                            <div class="relative aspect-[4/5] max-h-[640px] w-full sm:aspect-[16/12] lg:aspect-[16/12]">
                                <x-poster :concert="$hero" :eager="true" class="transition duration-700 group-hover:scale-[1.03]" />
                                <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/35 to-transparent"></div>

                                <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                    @if ($hero->isDemo())
                                        <span class="badge border-amber-400/50 bg-ink/85 text-amber-200 backdrop-blur">Demo</span>
                                    @else
                                        <span class="badge border-neon/50 bg-ink/85 text-neon backdrop-blur">Event Resmi</span>
                                    @endif
                                    <span class="badge border-white/20 bg-ink/75 text-zinc-200 backdrop-blur">{{ $hero->genre }}</span>
                                </div>

                                <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8">
                                    <p class="text-xs font-bold tracking-[0.2em] text-neon uppercase">
                                        {{ $hero->start_at->translatedFormat('l, d F Y') }} · {{ $hero->start_at->format('H:i') }} WIB
                                    </p>
                                    <h2 class="font-display mt-2 max-w-3xl text-3xl leading-[1.02] text-white sm:text-4xl lg:text-5xl">
                                        {{ $hero->title }}
                                    </h2>
                                    <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-zinc-300">
                                        <span>{{ $hero->venue }}</span>
                                        <span class="h-1 w-1 rounded-full bg-zinc-500"></span>
                                        <span>{{ $hero->city }}</span>
                                    </div>
                                    <div class="mt-5 flex flex-wrap items-center gap-3">
                                        <span class="btn-neon !px-5 !py-2.5 text-xs">Lihat Detail →</span>
                                        @if ($hero->minimumPrice())
                                            <span class="text-sm text-zinc-300">
                                                Mulai <span class="font-bold text-white"><x-rupiah :value="$hero->minimumPrice()" /></span>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @else
                        <div class="card flex aspect-[16/12] flex-col items-center justify-center p-10 text-center">
                            <p class="font-display text-3xl text-zinc-500">Belum ada event</p>
                            <p class="mt-3 max-w-sm text-sm text-zinc-400">Jadwal konser resmi sedang disiapkan. Cek kembali sebentar lagi.</p>
                        </div>
                    @endif
                </div>
            </div>

            <dl class="mt-12 grid gap-4 border-t border-line pt-6 sm:grid-cols-3">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 text-neon">✓</span>
                    <div>
                        <dt class="text-sm font-semibold text-white">{{ $realCount }} event resmi terverifikasi</dt>
                        <dd class="mt-0.5 text-xs text-zinc-400">Jadwal dan harga mengacu pada sumber resmi promoter.</dd>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 text-neon">✓</span>
                    <div>
                        <dt class="text-sm font-semibold text-white">E-ticket dengan QR code</dt>
                        <dd class="mt-0.5 text-xs text-zinc-400">Unduh PDF, tunjukkan QR di pintu masuk.</dd>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 text-neon">✓</span>
                    <div>
                        <dt class="text-sm font-semibold text-white">Pembayaran terverifikasi</dt>
                        <dd class="mt-0.5 text-xs text-zinc-400">Setiap bukti transfer dicek admin sebelum tiket terbit.</dd>
                    </div>
                </div>
            </dl>
        </div>
    </section>

    {{-- FEATURED --}}
    @if ($featured->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Pilihan Redaksi</p>
                    <h2 class="font-display mt-2 text-3xl text-white sm:text-4xl">Event Unggulan</h2>
                </div>
                <a href="{{ route('concerts.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase transition-colors hover:text-neon">Lihat semua →</a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $concert)
                    <x-concert-card :concert="$concert" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- TRENDING --}}
    @if ($trending->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Paling Dinanti</p>
                    <h2 class="font-display mt-2 text-3xl text-white sm:text-4xl">Sedang Ramai</h2>
                </div>
                <a href="{{ route('concerts.index', ['sort' => 'terdekat']) }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase transition-colors hover:text-neon">Jadwal terdekat →</a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($trending as $concert)
                    <x-concert-card :concert="$concert" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- CATEGORIES --}}
    @if ($categories->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Kategori</p>
                    <h2 class="font-display mt-2 text-3xl text-white sm:text-4xl">Pilih Sesuai Selera</h2>
                </div>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                @foreach ($categories as $category)
                    <a href="{{ route('concerts.index', ['genre' => $category['name']]) }}"
                       class="group card flex flex-col justify-between gap-6 p-5 transition-colors hover:border-neon/50">
                        <div class="flex items-start justify-between gap-3">
                            <span class="font-display text-xl text-white transition-colors group-hover:text-neon">{{ $category['name'] }}</span>
                            <span class="text-xs font-semibold text-zinc-500">{{ $category['count'] }} event</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-zinc-400">
                            <span>Mulai {{ $category['from']->translatedFormat('d M Y') }}</span>
                            <span class="transition-transform group-hover:translate-x-0.5">→</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- UPCOMING LIST --}}
    @if ($upcomingList->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Jadwal</p>
                    <h2 class="font-display mt-2 text-3xl text-white sm:text-4xl">Konser Mendatang</h2>
                </div>
                <a href="{{ route('concerts.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase transition-colors hover:text-neon">Semua {{ $upcomingList->count() }} jadwal →</a>
            </div>

            <div class="card mt-8 divide-y divide-line overflow-hidden">
                @foreach ($upcomingList as $concert)
                    <a href="{{ route('concerts.show', $concert) }}" class="group grid grid-cols-[56px_1fr] items-center gap-4 px-4 py-4 transition-colors hover:bg-white/[0.03] sm:grid-cols-[72px_1fr_auto] sm:gap-6 sm:px-6">
                        <div class="flex h-14 flex-col items-center justify-center rounded-xl border border-line bg-ink-soft sm:h-16">
                            <span class="text-[10px] font-bold tracking-widest text-neon uppercase">{{ $concert->start_at->translatedFormat('M') }}</span>
                            <span class="font-display text-2xl leading-none text-white">{{ $concert->start_at->format('d') }}</span>
                        </div>

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-display truncate text-base text-white transition-colors group-hover:text-neon sm:text-lg">{{ $concert->title }}</h3>
                                @if ($concert->isDemo())
                                    <span class="badge border-amber-400/40 bg-amber-400/10 text-amber-200">Demo</span>
                                @endif
                            </div>
                            <p class="mt-1 truncate text-xs text-zinc-400">
                                {{ $concert->venue }}, {{ $concert->city }} · {{ $concert->start_at->format('H:i') }} WIB
                            </p>
                        </div>

                        <div class="hidden text-right sm:block">
                            <p class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase">
                                {{ $concert->isExternal() ? 'Harga resmi' : 'Mulai dari' }}
                            </p>
                            <p class="mt-0.5 text-sm font-bold text-white">
                                @if ($concert->minimumPrice())
                                    <x-rupiah :value="$concert->minimumPrice()" />
                                @else
                                    <span class="text-xs font-medium text-zinc-400">Belum diumumkan</span>
                                @endif
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- POPULAR ARTISTS --}}
    @if ($artists->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Lineup</p>
                    <h2 class="font-display mt-2 text-3xl text-white sm:text-4xl">Artis Populer</h2>
                </div>
                <p class="max-w-sm text-sm text-zinc-400">Lineup dari event resmi yang akan tampil di Indonesia.</p>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($artists as $artist)
                    <a href="{{ route('concerts.show', $artist->concert) }}" class="group card flex items-center gap-4 p-4 transition-colors hover:border-neon/50">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full border border-line bg-ink-soft font-display text-lg text-neon">
                            {{ $artist->initials() }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-white transition-colors group-hover:text-neon">{{ $artist->name }}</p>
                            <p class="mt-0.5 truncate text-xs text-zinc-400">{{ $artist->concert->city }} · {{ $artist->concert->start_at->translatedFormat('d M Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- DISCOVERY --}}
    <section class="mx-auto w-full max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="card overflow-hidden p-6 sm:p-10">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-5">
                    <p class="eyebrow">Cari Konser</p>
                    <h2 class="font-display mt-2 text-3xl text-white sm:text-4xl">Temukan konser berikutnya</h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-zinc-400">
                        Cari berdasarkan nama artis, judul konser, kota, atau tanggal. Filter lengkap tersedia di halaman pencarian.
                    </p>
                </div>

                <form method="GET" action="{{ route('concerts.index') }}" class="grid gap-3 sm:grid-cols-12 lg:col-span-7">
                    <div class="sm:col-span-6">
                        <label class="label" for="home-q">Artis atau konser</label>
                        <input id="home-q" name="q" type="text" placeholder="Contoh: BIGBANG, Surabaya..." class="field">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="label" for="home-kota">Kota</label>
                        <select id="home-kota" name="kota" class="field">
                            <option value="">Semua kota</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}">{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="label" for="home-tanggal">Tanggal</label>
                        <input id="home-tanggal" name="tanggal" type="date" class="field">
                    </div>
                    <div class="sm:col-span-12">
                        <button type="submit" class="btn-neon w-full">Cari Konser</button>
                    </div>
                </form>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-line pt-6">
                <span class="mr-1 text-xs font-semibold tracking-widest text-zinc-500 uppercase">Kota populer</span>
                @foreach ($cities as $city)
                    <a href="{{ route('concerts.index', ['kota' => $city]) }}" class="rounded-full border border-line px-3 py-1.5 text-xs font-medium text-zinc-300 transition-colors hover:border-neon/60 hover:text-neon">{{ $city }}</a>
                @endforeach
                <a href="{{ route('concerts.index', ['waktu' => 'past']) }}" class="ml-auto text-xs font-bold tracking-widest text-zinc-400 uppercase transition-colors hover:text-neon">Konser lampau ({{ $pastCount }}) →</a>
            </div>
        </div>
    </section>
@endsection
