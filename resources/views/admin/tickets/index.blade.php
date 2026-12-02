@extends('layouts.admin')

@section('title', 'Pemegang Tiket — Admin NeonTix')
@section('eyebrow', 'Data Tiket')
@section('heading', 'Pemegang Tiket')

@section('content')
    <form method="GET" class="flex flex-wrap gap-2">
        <input name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Kode tiket, nama, kode pesanan..." class="field !w-72">
        <select name="concert_id" class="field !w-56">
            <option value="">Semua konser</option>
            @foreach ($concerts as $concert)
                <option value="{{ $concert->id }}" @selected((int) ($filters['concert_id'] ?? 0) === $concert->id)>{{ $concert->title }}</option>
            @endforeach
        </select>
        <select name="kehadiran" class="field !w-44">
            <option value="">Semua kehadiran</option>
            <option value="hadir" @selected(($filters['kehadiran'] ?? '') === 'hadir')>Sudah check-in</option>
            <option value="belum" @selected(($filters['kehadiran'] ?? '') === 'belum')>Belum check-in</option>
        </select>
        <button type="submit" class="btn-ghost !px-4 !py-2.5 text-xs">Filter</button>
        <a href="{{ route('admin.exports.buyers') }}" class="btn-neon !px-4 !py-2.5 text-xs">Export Excel</a>
    </form>

    <div class="card mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-dark">
                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Pemegang</th>
                        <th>Konser</th>
                        <th>Kategori</th>
                        <th>Pesanan</th>
                        <th>Check-in</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        @php($category = $ticket->orderItem->ticketCategory)
                        <tr>
                            <td class="font-mono text-xs text-zinc-300">{{ $ticket->ticket_code }}</td>
                            <td class="text-zinc-200">{{ $ticket->holder_name }}</td>
                            <td class="max-w-[220px] truncate text-zinc-300">{{ $category->concert->title }}</td>
                            <td class="text-zinc-400">{{ $category->name }}</td>
                            <td><a href="{{ route('admin.orders.show', $ticket->orderItem->order) }}" class="font-mono text-xs text-neon hover:underline">{{ $ticket->orderItem->order->order_code }}</a></td>
                            <td>
                                @if ($ticket->isCheckedIn())
                                    <span class="badge border-sky-400/40 bg-sky-400/10 text-sky-300">{{ $ticket->checked_in_at->translatedFormat('d M, H:i') }}</span>
                                @else
                                    <span class="badge border-white/20 bg-white/5 text-zinc-400">Belum</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-zinc-500">Belum ada tiket yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $tickets->links('partials.pagination') }}</div>
@endsection
