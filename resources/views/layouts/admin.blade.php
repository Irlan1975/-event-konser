<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin — NeonTix')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans" x-data="{ sidebar: false }">
    <div class="flex min-h-screen">
        {{-- SIDEBAR --}}
        <aside class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full border-r border-white/10 bg-ink-soft transition-transform lg:static lg:translate-x-0"
               :class="sidebar ? 'translate-x-0' : ''">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl tracking-wider text-white">NEON<span class="text-neon">TIX</span> <span class="text-xs text-zinc-500">ADMIN</span></a>
                <button type="button" @click="sidebar = false" class="text-zinc-400 lg:hidden" aria-label="Tutup menu">✕</button>
            </div>

            <nav class="space-y-1 px-3 py-5 text-sm">
                @php
                    $nav = [
                        ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
                        ['route' => 'admin.concerts.index', 'label' => 'Konser & Tiket', 'pattern' => 'admin.concerts.*', 'icon' => 'M4 6h16v12H4zM8 6v12M16 6v12'],
                        ['route' => 'admin.orders.index', 'label' => 'Pesanan', 'pattern' => 'admin.orders.*', 'icon' => 'M6 2h9l4 4v16H6zM9 12h6M9 16h6'],
                        ['route' => 'admin.tickets.index', 'label' => 'Pemegang Tiket', 'pattern' => 'admin.tickets.*', 'icon' => 'M4 9a3 3 0 0 0 0 6v3h16v-3a3 3 0 0 1 0-6V6H4z'],
                        ['route' => 'admin.checkin.index', 'label' => 'Check-in', 'pattern' => 'admin.checkin.*', 'icon' => 'M4 4h6v6H4zM14 14h6v6h-6zM14 4h6M4 20h4M14 4v4M14 8h6'],
                    ];
                @endphp

                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 font-semibold transition {{ request()->routeIs($item['pattern']) ? 'bg-neon/10 text-neon' : 'text-zinc-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path d="{{ $item['icon'] }}" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="my-3 border-t border-white/10"></div>

                <p class="px-4 pt-2 pb-1 text-[10px] font-bold tracking-widest text-zinc-600 uppercase">Laporan Excel</p>
                <a href="{{ route('admin.exports.sales') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-zinc-400 transition hover:bg-white/5 hover:text-white">
                    <span class="text-neon">↓</span> Penjualan
                </a>
                <a href="{{ route('admin.exports.buyers') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-zinc-400 transition hover:bg-white/5 hover:text-white">
                    <span class="text-neon">↓</span> Daftar Pembeli
                </a>

                <div class="my-3 border-t border-white/10"></div>

                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-semibold text-zinc-400 transition hover:bg-white/5 hover:text-white">
                    ← Lihat Situs
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 font-semibold text-rose-300/80 transition hover:bg-rose-500/10 hover:text-rose-300">Keluar</button>
                </form>
            </nav>
        </aside>

        <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

        {{-- MAIN --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-white/10 bg-ink/80 px-4 backdrop-blur sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebar = true" class="grid h-9 w-9 place-items-center rounded-lg border border-white/10 text-zinc-300 lg:hidden" aria-label="Buka menu">☰</button>
                    <div>
                        <p class="text-xs font-semibold tracking-widest text-zinc-500 uppercase">@yield('eyebrow', 'Panel Admin')</p>
                        <h1 class="text-sm font-bold text-white">@yield('heading', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden text-xs text-zinc-400 sm:block">{{ auth()->user()->name }}</span>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-neon text-sm font-bold text-ink">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
