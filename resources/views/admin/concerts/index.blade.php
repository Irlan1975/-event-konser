@extends('layouts.admin')

@section('title', 'Konser — Admin NeonTix')
@section('eyebrow', 'Manajemen')
@section('heading', 'Konser & Tiket')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2">
            <input name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul, kota, venue..." class="field !w-64">
            <select name="status" class="field !w-40">
                <option value="">Semua status</option>
                <option value="published" @selected(($filters['status'] ?? '') === 'published')>Publish</option>
                <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
            </select>
            <button type="submit" class="btn-ghost !px-4 !py-2.5 text-xs">Filter</button>
        </form>
        <a href="{{ route('admin.concerts.create') }}" class="btn-neon !px-5 !py-2.5 text-xs">+ Konser Baru</a>
    </div>

    <div class="card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-dark">
                <thead>
                    <tr>
                        <th>Konser</th>
                        <th>Jadwal</th>
                        <th class="text-center">Lineup</th>
                        <th class="text-center">Kategori</th>
                        <th class="text-center">Pesanan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($concerts as $concert)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-10 shrink-0 overflow-hidden rounded-md">
                                        <x-poster :concert="$concert" />
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white">{{ $concert->title }}</p>
                                        <p class="text-xs text-zinc-500">{{ $concert->venue }}, {{ $concert->city }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-xs text-zinc-300">{{ $concert->start_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="text-center text-zinc-300">{{ $concert->artists_count }}</td>
                            <td class="text-center text-zinc-300">{{ $concert->ticket_categories_count }}</td>
                            <td class="text-center text-zinc-300">{{ $concert->orders_count }}</td>
                            <td>
                                <span class="badge {{ $concert->isPublished() ? 'border-neon/40 bg-neon/10 text-neon' : 'border-white/20 bg-white/5 text-zinc-400' }}">
                                    {{ $concert->isPublished() ? 'Publish' : 'Draft' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.concerts.edit', $concert) }}" class="text-xs font-bold text-neon uppercase">Kelola</a>
                                <form method="POST" action="{{ route('admin.concerts.destroy', $concert) }}" class="inline" onsubmit="return confirm('Hapus konser {{ addslashes($concert->title) }}? Semua lineup dan kategori tiketnya ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-3 text-xs font-bold text-rose-400 uppercase">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-12 text-center text-sm text-zinc-500">Belum ada konser. Buat konser pertama Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $concerts->links('partials.pagination') }}</div>
@endsection
