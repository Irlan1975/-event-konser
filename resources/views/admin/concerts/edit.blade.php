@extends('layouts.admin')

@section('title', 'Kelola '.$concert->title.' — Admin NeonTix')
@section('eyebrow', 'Manajemen Konser')
@section('heading', $concert->title)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.concerts.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase hover:text-neon">← Kembali</a>
            <a href="{{ route('concerts.show', $concert) }}" target="_blank" class="text-xs font-bold tracking-widest text-zinc-500 uppercase hover:text-neon">Lihat halaman publik ↗</a>
        </div>
        <span class="badge {{ $concert->isPublished() ? 'border-neon/40 bg-neon/10 text-neon' : 'border-white/20 bg-white/5 text-zinc-400' }}">
            {{ $concert->isPublished() ? 'Publish' : 'Draft' }}
        </span>
    </div>

    <form method="POST" action="{{ route('admin.concerts.update', $concert) }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        @include('admin.concerts._form', ['concert' => $concert])

        <div class="mt-5 flex justify-end">
            <button type="submit" class="btn-neon">Simpan Detail Konser</button>
        </div>
    </form>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        {{-- LINEUP --}}
        <section class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-2xl text-white uppercase">Lineup Artis</h2>
                    <p class="text-xs text-zinc-500">{{ $concert->artists->count() }} artis terdaftar</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.concerts.artists.store', $concert) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 rounded-xl border border-white/10 bg-ink-soft p-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="label" for="artist_name">Nama artis</label>
                    <input id="artist_name" name="name" type="text" required class="field" placeholder="Nama band / penyanyi">
                </div>
                <div>
                    <label class="label" for="artist_perform_at">Jam tampil</label>
                    <input id="artist_perform_at" name="perform_at" type="datetime-local" class="field">
                </div>
                <div>
                    <label class="label" for="artist_photo">Foto</label>
                    <input id="artist_photo" name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="field !py-2.5 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-neon w-full !py-2.5 text-xs">+ Tambah Artis</button>
                </div>
            </form>

            <div class="mt-4 space-y-2">
                @forelse ($concert->artists as $artist)
                    <details class="rounded-xl border border-white/10 bg-ink-soft">
                        <summary class="flex cursor-pointer items-center justify-between gap-3 px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if ($artist->photoUrl())
                                    <img src="{{ $artist->photoUrl() }}" alt="{{ $artist->name }}" class="h-9 w-9 rounded-lg object-cover">
                                @else
                                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-neon-purple/30 text-xs font-bold text-white">{{ $artist->initials() }}</span>
                                @endif
                                <div>
                                    <p class="text-sm font-semibold text-white">{{ $artist->name }}</p>
                                    <p class="text-xs text-zinc-500">{{ $artist->perform_at?->translatedFormat('d M Y, H:i') ?? 'Jadwal menyusul' }}</p>
                                </div>
                            </div>
                            <span class="text-xs text-zinc-500">Ubah</span>
                        </summary>
                        <div class="border-t border-white/10 p-4">
                            <form method="POST" action="{{ route('admin.concerts.artists.update', [$concert, $artist]) }}" enctype="multipart/form-data" class="grid gap-3 sm:grid-cols-2">
                                @csrf
                                @method('PATCH')
                                <div class="sm:col-span-2">
                                    <label class="label">Nama artis</label>
                                    <input name="name" type="text" value="{{ $artist->name }}" required class="field">
                                </div>
                                <div>
                                    <label class="label">Jam tampil</label>
                                    <input name="perform_at" type="datetime-local" value="{{ $artist->perform_at?->format('Y-m-d\TH:i') }}" class="field">
                                </div>
                                <div>
                                    <label class="label">Ganti foto</label>
                                    <input name="photo" type="file" accept="image/png,image/jpeg,image/webp" class="field !py-2.5 text-xs">
                                </div>
                                <div class="flex gap-2 sm:col-span-2">
                                    <button type="submit" class="btn-neon flex-1 !py-2 text-xs">Simpan</button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('admin.concerts.artists.destroy', [$concert, $artist]) }}" onsubmit="return confirm('Hapus artis ini dari lineup?')" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-lg bg-rose-500/10 px-3 py-2 text-xs font-bold text-rose-300 uppercase">Hapus Artis</button>
                            </form>
                        </div>
                    </details>
                @empty
                    <p class="py-4 text-center text-xs text-zinc-500">Belum ada artis di lineup.</p>
                @endforelse
            </div>
        </section>

        {{-- TICKET CATEGORIES --}}
        <section class="card p-6">
            <h2 class="font-display text-2xl text-white uppercase">Kategori Tiket</h2>
            <p class="text-xs text-zinc-500">Stok berkurang otomatis saat pesanan dibuat.</p>

            <form method="POST" action="{{ route('admin.concerts.ticket-categories.store', $concert) }}" class="mt-4 grid gap-3 rounded-xl border border-white/10 bg-ink-soft p-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label class="label" for="category_name">Nama kategori</label>
                    <input id="category_name" name="name" type="text" required class="field" placeholder="Early Bird / VIP">
                </div>
                <div>
                    <label class="label" for="category_price">Harga (Rp)</label>
                    <input id="category_price" name="price" type="number" min="0" step="1000" required class="field" placeholder="150000">
                </div>
                <div>
                    <label class="label" for="category_stock">Stok</label>
                    <input id="category_stock" name="stock" type="number" min="0" required class="field" placeholder="100">
                </div>
                <div>
                    <label class="label" for="category_sale_end">Akhir penjualan</label>
                    <input id="category_sale_end" name="sale_end" type="datetime-local" class="field">
                </div>
                <div class="sm:col-span-2">
                    <label class="label" for="category_description">Benefit / deskripsi</label>
                    <input id="category_description" name="description" type="text" class="field" placeholder="Free merchandise, akses front row...">
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn-neon w-full !py-2.5 text-xs">+ Tambah Kategori</button>
                </div>
            </form>

            <div class="mt-4 space-y-2">
                @forelse ($concert->ticketCategories as $category)
                    <details class="rounded-xl border border-white/10 bg-ink-soft">
                        <summary class="flex cursor-pointer items-center justify-between gap-3 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $category->name }}</p>
                                <p class="text-xs text-zinc-500"><x-rupiah :value="$category->price" /> · Stok {{ $category->stock }}</p>
                            </div>
                            <span class="badge {{ $category->stock > 0 ? 'border-neon/30 bg-neon/10 text-neon' : 'border-rose-400/30 bg-rose-400/10 text-rose-300' }}">
                                {{ $category->stock > 0 ? $category->stock.' sisa' : 'Sold Out' }}
                            </span>
                        </summary>
                        <div class="border-t border-white/10 p-4">
                            <form method="POST" action="{{ route('admin.concerts.ticket-categories.update', [$concert, $category]) }}" class="grid gap-3 sm:grid-cols-2">
                                @csrf
                                @method('PATCH')
                                <div><label class="label">Nama</label><input name="name" type="text" value="{{ $category->name }}" required class="field"></div>
                                <div><label class="label">Harga (Rp)</label><input name="price" type="number" min="0" value="{{ (float) $category->price }}" required class="field"></div>
                                <div><label class="label">Stok</label><input name="stock" type="number" min="0" value="{{ $category->stock }}" required class="field"></div>
                                <div><label class="label">Akhir penjualan</label><input name="sale_end" type="datetime-local" value="{{ $category->sale_end?->format('Y-m-d\TH:i') }}" class="field"></div>
                                <div><label class="label">Awal penjualan</label><input name="sale_start" type="datetime-local" value="{{ $category->sale_start?->format('Y-m-d\TH:i') }}" class="field"></div>
                                <div><label class="label">Benefit</label><input name="description" type="text" value="{{ $category->description }}" class="field"></div>
                                <div class="sm:col-span-2"><button type="submit" class="btn-neon w-full !py-2 text-xs">Simpan Perubahan</button></div>
                            </form>
                            <form method="POST" action="{{ route('admin.concerts.ticket-categories.destroy', [$concert, $category]) }}" onsubmit="return confirm('Hapus kategori tiket ini?')" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-lg bg-rose-500/10 px-3 py-2 text-xs font-bold text-rose-300 uppercase">Hapus Kategori</button>
                            </form>
                        </div>
                    </details>
                @empty
                    <p class="py-4 text-center text-xs text-zinc-500">Belum ada kategori tiket.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="mt-8 flex justify-end">
        <form method="POST" action="{{ route('admin.concerts.destroy', $concert) }}" onsubmit="return confirm('Hapus konser ini secara permanen?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs font-bold tracking-widest text-rose-400 uppercase hover:text-rose-300">Hapus Konser Ini</button>
        </form>
    </div>
@endsection
