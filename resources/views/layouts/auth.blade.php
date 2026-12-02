<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk — NeonTix')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="relative hidden overflow-hidden border-r border-white/10 p-12 lg:flex lg:flex-col lg:justify-between">
            <div class="absolute inset-0 -z-10 bg-gradient-to-br from-neon-purple/25 via-ink to-neon-pink/20"></div>
            <div class="absolute top-1/3 -left-20 h-72 w-72 rounded-full bg-neon/20 blur-3xl"></div>

            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-neon text-ink">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 9a3 3 0 0 0 0 6v3h16v-3a3 3 0 0 1 0-6V6H4v3Z" stroke-linejoin="round"/></svg>
                </span>
                <span class="font-display text-3xl tracking-wider text-white">NEON<span class="text-neon">TIX</span></span>
            </a>

            <div>
                <h2 class="font-display text-6xl leading-[0.9] text-white uppercase">Amankan<br><span class="neon-text">Tiketmu.</span></h2>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-zinc-400">
                    E-ticket dengan QR code terverifikasi. Masuk lebih cepat, tanpa antre di loket.
                </p>
            </div>

            <p class="text-xs text-zinc-600">© {{ now()->year }} NeonTix · halo@neontix.id</p>
        </aside>

        <main class="flex items-center justify-center px-4 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-2 lg:hidden">
                    <span class="font-display text-3xl tracking-wider text-white">NEON<span class="text-neon">TIX</span></span>
                </a>

                <div class="card p-7 sm:p-9">
                    @yield('content')
                </div>

                <p class="mt-6 text-center text-xs text-zinc-500">
                    <a href="{{ route('home') }}" class="hover:text-neon">← Kembali ke beranda</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
