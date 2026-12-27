<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-line bg-ink/90 backdrop-blur-xl">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" aria-label="NeonTix - Beranda">
            <x-brand />
        </a>

        <nav class="hidden items-center gap-1 text-sm font-medium md:flex" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="rounded-full px-4 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-white/5 text-neon' : 'text-zinc-300 hover:text-white' }}">Beranda</a>
            <a href="{{ route('concerts.index') }}" class="rounded-full px-4 py-2 transition-colors {{ request()->routeIs('concerts.*') ? 'bg-white/5 text-neon' : 'text-zinc-300 hover:text-white' }}">Konser</a>
            @auth
                <a href="{{ route('orders.index') }}" class="rounded-full px-4 py-2 transition-colors {{ request()->routeIs('orders.*') ? 'bg-white/5 text-neon' : 'text-zinc-300 hover:text-white' }}">Pesanan</a>
                <a href="{{ route('tickets.index') }}" class="rounded-full px-4 py-2 transition-colors {{ request()->routeIs('tickets.*') ? 'bg-white/5 text-neon' : 'text-zinc-300 hover:text-white' }}">E-Ticket</a>
            @endauth
        </nav>

        <div class="hidden items-center gap-2 md:flex">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-line px-4 py-2 text-xs font-semibold text-zinc-300 transition-colors hover:border-neon/60 hover:text-neon">Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-full border border-line py-1.5 pr-4 pl-1.5 text-sm font-medium text-zinc-200 transition-colors hover:border-neon/60">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-neon/15 text-xs font-bold text-neon">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    {{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-2 text-xs font-semibold text-zinc-400 transition-colors hover:text-rose-300">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-zinc-300 transition-colors hover:text-white">Masuk</a>
                <a href="{{ route('register') }}" class="btn-neon !px-5 !py-2.5 text-xs">Daftar</a>
            @endauth
        </div>

        <button type="button" @click="open = ! open" class="grid h-10 w-10 place-items-center rounded-lg border border-line text-zinc-200 md:hidden" :aria-expanded="open.toString()" aria-label="Buka menu">
            <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg>
            <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/></svg>
        </button>
    </div>

    <div x-show="open" x-cloak x-transition.opacity class="border-t border-line bg-ink-soft px-4 py-4 md:hidden">
        <nav class="flex flex-col gap-1 text-sm font-medium text-zinc-200" aria-label="Navigasi seluler">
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
