@extends('layouts.admin')

@section('title', 'Voucher & Promo — Admin NeonTix')
@section('eyebrow', 'Manajemen')
@section('heading', 'Voucher & Promo')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-zinc-400">Kelola kode promo, diskon, kuota, dan masa berlaku.</p>
        <a href="{{ route('admin.vouchers.create') }}" class="btn-neon !px-5 !py-2.5 text-xs">+ Voucher Baru</a>
    </div>

    <div class="card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-dark">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Diskon</th>
                        <th>Periode</th>
                        <th>Kuota</th>
                        <th>Penggunaan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td class="font-mono text-sm font-bold text-neon">{{ $voucher->code }}</td>
                            <td>
                                <p class="font-semibold text-white">{{ $voucher->name }}</p>
                                @if ($voucher->min_purchase > 0)
                                    <p class="text-xs text-zinc-500">Min. Rp {{ number_format((float) $voucher->min_purchase, 0, ',', '.') }}</p>
                                @endif
                            </td>
                            <td class="text-zinc-300">
                                @if ($voucher->type === 'percent')
                                    {{ rtrim(rtrim(number_format((float) $voucher->value, 2), '0'), '.') }}%
                                    @if ($voucher->max_discount)
                                        <span class="block text-xs text-zinc-500">maks. Rp {{ number_format((float) $voucher->max_discount, 0, ',', '.') }}</span>
                                    @endif
                                @else
                                    Rp {{ number_format((float) $voucher->value, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="text-xs text-zinc-300">
                                {{ $voucher->starts_at ? $voucher->starts_at->translatedFormat('d M Y') : 'Sekarang' }}
                                <span class="block text-zinc-500">s/d {{ $voucher->ends_at->translatedFormat('d M Y') }}</span>
                            </td>
                            <td class="text-center text-zinc-300">
                                {{ $voucher->quota ? $voucher->quota : 'Tanpa batas' }}
                            </td>
                            <td class="text-center text-zinc-300">
                                {{ $voucher->used_count }} / {{ $voucher->orders_count }}
                            </td>
                            <td>
                                <span class="badge {{ $voucher->is_active ? 'border-neon/40 bg-neon/10 text-neon' : 'border-white/20 bg-white/5 text-zinc-400' }}">
                                    {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="text-xs font-bold text-neon uppercase">Kelola</a>
                                <form method="POST" action="{{ route('admin.vouchers.toggle', $voucher) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="ml-3 text-xs font-bold text-amber-300 uppercase">Toggle</button>
                                </form>
                                <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" class="inline" onsubmit="return confirm('Hapus voucher {{ addslashes($voucher->code) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-3 text-xs font-bold text-rose-400 uppercase">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-12 text-center text-sm text-zinc-500">Belum ada voucher. Buat voucher pertama Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $vouchers->links('partials.pagination') }}</div>
@endsection