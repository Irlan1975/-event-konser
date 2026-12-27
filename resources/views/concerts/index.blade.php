@extends('layouts.public')

@section('title', 'Jelajahi Konser — NeonTix')
@section('description', 'Cari konser berdasarkan artis, judul, kota, genre, dan tanggal. Lihat event mendatang dan event yang sudah berlangsung.')

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 pt-10 pb-6 sm:px-6 lg:px-8">
        <p class="eyebrow">Katalog Konser</p>
        <h1 class="font-display mt-2 text-4xl text-white sm:text-5xl lg:text-6xl">Temukan Konser</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-zinc-400">
            Telusuri event resmi di Indonesia berdasarkan artis, kota, genre, atau tanggal. Event berlabel DEMO adalah data demonstrasi untuk menguji alur pemesanan.
        </p>

        <div class="mt-8 flex flex-wrap items-center gap-2" role="tablist" aria-label="Waktu event">
            @php
                $baseQuery = request()->except(['waktu', 'page']);
                $tabClass = 'inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold transition-colors';
            @endphp
            <a href="{{ route('concerts.index', array_merge($baseQuery, ['waktu' => 'upcoming'])) }}"
               role="tab" aria-selected="{{ $waktu === 'upcoming' ? 'true' : 'false' }}"
               class="{{ $tabClass }} {{ $waktu === 'upcoming' ? 'border-neon/60 bg-neon/10 text-neon' : 'border-line text-zinc-300 hover:border-neon/40 hover:text-white' }}">
                Akan Datang <span class="text-xs opacity-70">{{ $upcomingCount }}</span>
            </a>
            <a href="{{ route('concerts.index', array_merge($baseQuery, ['waktu' => 'past', 'sort' => 'terjauh'])) }}"
               role="tab" aria-selected="{{ $waktu === 'past' ? 'true' : 'false' }}"
               class="{{ $tabClass }} {{ $waktu === 'past' ? 'border-neon/60 bg-neon/10 text-neon' : 'border-line text-zinc-300 hover:border-neon/40 hover:text-white' }}">
                Sudah Lewat <span class="text-xs opacity-70">{{ $pastCount }}</span>
            </a>
        </div>

        <form method="GET" action="{{ route('concerts.index') }}" class="card mt-6 grid gap-4 p-5 md:grid-cols-12">
            <input type="hidden" name="waktu" value="{{ $waktu }}">
            <div class="md:col-span-4">
                <label class="label" for="q">Cari</label>
                <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Artis, konser, venue, kota..." class="field">
            </div>
            <div class="md:col-span-2">
                <label class="label" for="kota">Kota</label>
                <select id="kota" name="kota" class="field">
                    <option value="">Semua kota</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city }}" @selected(($filters['kota'] ?? '') === $city)>{{ $city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="label" for="genre">Kategori</label>
                <select id="genre" name="genre" class="field">
                    <option value="">Semua kategori</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre }}" @selected(($filters['genre'] ?? '') === $genre)>{{ $genre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="label" for="tanggal">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date" value="{{ $filters['tanggal'] ?? '' }}" class="field">
            </div>
            <div class="md:col-span-2">
                <label class="label" for="sort">Urutkan</label>
                <select id="sort" name="sort" class="field">
                    <option value="terdekat" @selected($sort === 'terdekat')>Terdekat</option>
                    <option value="terjauh" @selected($sort === 'terjauh')>Terjauh</option>
                    <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
                    <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option>
                    <option value="nama" @selected($sort === 'nama')>Nama A–Z</option>
                </select>
            </div>
            <div class="flex items-end gap-2 md:col-span-12">
                <button type="submit" class="btn-neon">Terapkan Filter</button>
                <a href="{{ route('concerts.index', ['waktu' => $waktu]) }}" class="btn-ghost">Reset</a>
            </div>
        </form>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-sm text-zinc-400">
            <p>
                Menampilkan {{ $concerts->firstItem() ?? 0 }}–{{ $concerts->lastItem() ?? 0 }} dari {{ $concerts->total() }}
                {{ $waktu === 'past' ? 'konser lampau' : 'konser mendatang' }}
            </p>
            @if ($waktu === 'past')
                <p class="text-xs text-zinc-500">Event di tab ini sudah berlangsung dan tidak dapat dipesan.</p>
            @endif
        </div>

        @if ($concerts->isEmpty())
            <div class="card flex flex-col items-center px-6 py-20 text-center">
                <p class="font-display text-3xl text-zinc-500">{{ $waktu === 'past' ? 'Belum ada konser lampau' : 'Tidak ada konser yang cocok' }}</p>
                <p class="mt-3 max-w-md text-sm text-zinc-400">
                    {{ $waktu === 'past' ? 'Konser yang sudah berlangsung akan muncul di sini.' : 'Coba ubah kata kunci atau filter yang dipilih.' }}
                </p>
                <a href="{{ route('concerts.index', ['waktu' => $waktu]) }}" class="btn-ghost mt-6">Hapus Semua Filter</a>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($concerts as $concert)
                    <x-concert-card :concert="$concert" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $concerts->links('partials.pagination') }}
            </div>
        @endif
    </section>
@endsection
