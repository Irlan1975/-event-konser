<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk — NeonTix')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink font-sans text-zinc-50">
    <div class="grid min-h-screen lg:grid-cols-2">
        <aside class="relative hidden overflow-hidden border-r border-line bg-ink-soft p-12 lg:flex lg:flex-col lg:justify-between">
            <div class="absolute top-0 right-0 h-64 w-64 rounded-full bg-neon/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 h-64 w-64 rounded-full bg-neon/5 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative">
                <x-brand :class="'h-10 w-10'" :text-class="'text-2xl'" />
            </a>

            <div class="relative">
                <p class="eyebrow">NeonTix</p>
                <h2 class="font-display mt-3 text-5xl leading-[0.98] text-white xl:text-6xl">
                    Amankan<br><span class="text-neon">tiketmu.</span>
                </h2>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-zinc-400">
                    E-ticket dengan QR code terverifikasi. Masuk lebih cepat, tanpa antre di loket.
                </p>
            </div>

            <p class="relative text-xs text-zinc-500">© {{ now()->year }} NeonTix · halo@neontix.id</p>
        </aside>

        <main class="flex items-center justify-center px-4 py-12 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex justify-center lg:hidden">
                    <x-brand />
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
