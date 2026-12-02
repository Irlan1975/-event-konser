@extends('layouts.public')

@section('title', 'NeonTix — Tiket Konser Terbaru')

@section('content')
    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="mx-auto grid w-full max-w-7xl items-center gap-10 px-4 pt-12 pb-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pt-20">
            <div>
                <span class="badge border-neon/40 bg-neon/10 text-neon">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-neon"></span>
                    Tiket resmi &amp; terverifikasi
                </span>

                <h1 class="font-display mt-5 text-6xl leading-[0.9] text-white uppercase sm:text-7xl lg:text-8xl">
                    Rasakan<br>
                    <span class="neon-text">Panggungnya.</span>
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-zinc-400">
                    Dari gig kecil sampai stadium. Amankan tiket konser favoritmu, dapatkan e-ticket dengan QR code,
                    dan masuk venue tanpa antre panjang.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('concerts.index') }}" class="btn-neon">Jelajahi Konser</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn-ghost">Buat Akun</a>
                    @endguest
                </div>

                @if ($hero)
                    <div class="mt-10" x-data="{
                        target: new Date('{{ $hero->start_at->toIso8601String() }}').getTime(),
                        days: 0, hours: 0, minutes: 0, seconds: 0,
                        init() {
                            const tick = () => {
                                const diff = Math.max(0, this.target - Date.now());
                                this.days = Math.floor(diff / 86400000);
                                this.hours = Math.floor(diff / 3600000) % 24;
                                this.minutes = Math.floor(diff / 60000) % 60;
                                this.seconds = Math.floor(diff / 1000) % 60;
                            };
                            tick();
                            setInterval(tick, 1000);
                        }
                    }">
                        <p class="text-[11px] font-bold tracking-[0.25em] text-zinc-500 uppercase">Menuju {{ $hero->title }}</p>
                        <div class="mt-3 flex gap-3">
                            <template x-for="unit in [['Hari', days], ['Jam', hours], ['Menit', minutes], ['Detik', seconds]]" :key="unit[0]">
                                <div class="min-w-[68px] rounded-xl border border-white/10 bg-panel/70 px-3 py-2.5 text-center backdrop-blur">
                                    <div class="font-display text-3xl text-neon" x-text="String(unit[1]).padStart(2, '0')"></div>
                                    <div class="text-[10px] font-semibold tracking-widest text-zinc-500 uppercase" x-text="unit[0]"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                @endif
            </div>

            @if ($hero)
                <a href="{{ route('concerts.show', $hero) }}" class="group relative mx-auto block w-full max-w-md">
                    <div class="absolute -inset-6 rounded-[2.5rem] bg-neon-purple/20 blur-3xl transition group-hover:bg-neon/20"></div>
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[2rem] border border-white/15 shadow-2xl">
                        <x-poster :concert="$hero" class="transition duration-700 group-hover:scale-105" />
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink via-ink/70 to-transparent p-6 pt-20">
                            <p class="text-xs font-bold tracking-widest text-neon uppercase">{{ $hero->genre }} • {{ $hero->city }}</p>
                            <h2 class="font-display mt-1 text-4xl leading-none text-white uppercase">{{ $hero->title }}</h2>
                            <p class="mt-2 text-sm text-zinc-300">{{ $hero->start_at->translatedFormat('l, d F Y • H:i') }} WIB</p>
                            <p class="mt-1 text-sm text-zinc-400">{{ $hero->venue }}</p>
                        </div>
                        <span class="absolute top-5 right-5 rounded-full bg-neon px-4 py-2 text-xs font-bold tracking-wider text-ink uppercase">Konser Unggulan</span>
                    </div>
                </a>
            @else
                <div class="card mx-auto flex aspect-[4/5] w-full max-w-md flex-col items-center justify-center p-10 text-center">
                    <p class="font-display text-4xl text-zinc-700">Segera Hadir</p>
                    <p class="mt-3 text-sm text-zinc-500">Konser baru sedang disiapkan. Cek kembali sebentar lagi.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- FEATURED --}}
    @if ($featured->isNotEmpty())
        <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold tracking-[0.25em] text-neon uppercase">Pilihan Minggu Ini</p>
                    <h2 class="font-display mt-1 text-4xl text-white uppercase sm:text-5xl">Konser Unggulan</h2>
                </div>
                <a href="{{ route('concerts.index') }}" class="hidden text-xs font-bold tracking-widest text-zinc-400 uppercase transition hover:text-neon sm:block">Lihat semua →</a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $concert)
                    <x-concert-card :concert="$concert" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- UPCOMING --}}
    <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-[0.25em] text-neon-pink uppercase">Jadwal Berikutnya</p>
                <h2 class="font-display mt-1 text-4xl text-white uppercase sm:text-5xl">Konser Mendatang</h2>
            </div>
            <a href="{{ route('concerts.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase transition hover:text-neon">Semua konser →</a>
        </div>

        @if ($upcoming->isNotEmpty())
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($upcoming as $concert)
                    <x-concert-card :concert="$concert" />
                @endforeach
            </div>
        @else
            <div class="card mt-8 flex flex-col items-center px-6 py-16 text-center">
                <p class="font-display text-3xl text-zinc-600">Belum ada jadwal lain</p>
                <p class="mt-2 text-sm text-zinc-500">Semua konser unggulan sudah tampil di atas.</p>
            </div>
        @endif
    </section>

    {{-- HOW IT WORKS --}}
    <section class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-panel/50 p-8 sm:p-12">
            <h2 class="font-display text-4xl text-white uppercase sm:text-5xl">Cara membeli tiket</h2>
            <div class="mt-8 grid gap-8 md:grid-cols-4">
                @foreach ([
                    ['01', 'Pilih Konser', 'Telusuri konser berdasarkan kota, genre, atau tanggal.'],
                    ['02', 'Pilih Kategori', 'Early Bird, Regular, atau VIP. Maksimal 5 tiket per transaksi.'],
                    ['03', 'Bayar & Unggah Bukti', 'Transfer sesuai kode unik, lalu unggah bukti pembayaran.'],
                    ['04', 'Tunjukkan QR', 'E-ticket terbit setelah verifikasi. Unduh PDF atau tunjukkan QR di pintu.'],
                ] as [$number, $title, $description])
                    <div>
                        <span class="font-display text-4xl text-neon/50">{{ $number }}</span>
                        <h3 class="mt-2 text-base font-bold text-white">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-zinc-400">{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
