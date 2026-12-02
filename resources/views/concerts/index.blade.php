@extends('layouts.public')

@section('title', 'Daftar Konser — NeonTix')

@section('content')
    <section class="mx-auto w-full max-w-7xl px-4 pt-10 pb-6 sm:px-6 lg:px-8">
        <p class="text-xs font-bold tracking-[0.25em] text-neon uppercase">Katalog</p>
        <h1 class="font-display mt-1 text-5xl text-white uppercase sm:text-6xl">Semua Konser</h1>
        <p class="mt-3 max-w-2xl text-sm text-zinc-400">Temukan konser berdasarkan kata kunci, kota, genre, atau tanggal pertunjukan.</p>

        <form method="GET" action="{{ route('concerts.index') }}" class="card mt-8 grid gap-4 p-5 md:grid-cols-12">
            <div class="md:col-span-4">
                <label class="label" for="q">Cari</label>
                <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Nama konser, venue, kota..." class="field">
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
                <label class="label" for="genre">Genre</label>
                <select id="genre" name="genre" class="field">
                    <option value="">Semua genre</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre }}" @selected(($filters['genre'] ?? '') === $genre)>{{ $genre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="label" for="tanggal">Tanggal</label>
                <input id="tanggal" name="tanggal" type="date" value="{{ $filters['tanggal'] ?? '' }}" class="field">
            </div>
            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit" class="btn-neon flex-1 !px-4 !py-3">Cari</button>
                <a href="{{ route('concerts.index') }}" class="btn-ghost !px-4 !py-3" title="Reset filter">Reset</a>
            </div>
        </form>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="mb-5 flex items-center justify-between text-sm text-zinc-400">
            <p>Menampilkan {{ $concerts->firstItem() ?? 0 }}–{{ $concerts->lastItem() ?? 0 }} dari {{ $concerts->total() }} konser</p>
        </div>

        @if ($concerts->isEmpty())
            <div class="card flex flex-col items-center px-6 py-20 text-center">
                <p class="font-display text-4xl text-zinc-600">Tidak ada konser</p>
                <p class="mt-3 max-w-md text-sm text-zinc-500">Coba ubah kata kunci atau filter yang dipilih.</p>
                <a href="{{ route('concerts.index') }}" class="btn-ghost mt-6">Hapus Semua Filter</a>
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
