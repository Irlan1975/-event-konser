<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-white/10 bg-ink/85 backdrop-blur-xl">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="group flex items-center gap-2">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-neon text-ink shadow-[0_0_20px_rgba(198,255,0,0.45)]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="M4 9a3 3 0 0 0 0 6v3h16v-3a3 3 0 0 1 0-6V6H4v3Z" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="font-display text-2xl tracking-wider text-white">NEON<span class="text-neon">TIX</span></span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-semibold text-zinc-300 md:flex">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-neon' : 'hover:text-white' }} transition">Beranda</a>
            <a href="{{ route('concerts.index') }}" class="{{ request()->routeIs('concerts.*') ? 'text-neon' : 'hover:text-white' }} transition">Konser</a>
            @auth
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-neon' : 'hover:text-white' }} transition">Pesanan Saya</a>
                <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'text-neon' : 'hover:text-white' }} transition">E-Ticket</a>
            @endauth
        </nav>

        <div class="hidden items-center gap-3 md:flex">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn-ghost !px-4 !py-2 text-xs">Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-full border border-white/10 py-1.5 pr-4 pl-1.5 text-sm font-semibold text-zinc-200 transition hover:border-neon/60">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-neon-purple/30 text-xs font-bold text-white">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    {{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold tracking-wider text-zinc-400 uppercase transition hover:text-rose-400">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-sm font-semibold text-zinc-300 transition hover:text-white">Masuk</a>
                <a href="{{ route('register') }}" class="btn-neon !px-5 !py-2.5 text-xs">Daftar</a>
            @endauth
        </div>

        <button type="button" @click="open = ! open" class="grid h-10 w-10 place-items-center rounded-lg border border-white/10 text-zinc-200 md:hidden" aria-label="Buka menu">
            <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg>
            <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/></svg>
        </button>
    </div>

    <div x-show="open" x-cloak x-transition class="border-t border-white/10 bg-ink-soft px-4 py-4 md:hidden">
        <nav class="flex flex-col gap-1 text-sm font-semibold text-zinc-200">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/5">Beranda</a>
            <a href="{{ route('concerts.index') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/5">Konser</a>
            @auth
                <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/5">Pesanan Saya</a>
                <a href="{{ route('tickets.index') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/5">E-Ticket</a>
                <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/5">Profil</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2.5 text-neon hover:bg-white/5">Dashboard Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-rose-500/10 px-3 py-2.5 text-left text-rose-300">Keluar</button>
                </form>
            @else
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('login') }}" class="btn-ghost flex-1 !py-2.5">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-neon flex-1 !py-2.5">Daftar</a>
                </div>
            @endauth
        </nav>
    </div>
</header>
