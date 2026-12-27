<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NeonTix — Tiket Konser Resmi Indonesia')</title>
    <meta name="description" content="@yield('description', 'NeonTix menghadirkan jadwal dan tiket konser resmi di Indonesia. Temukan konser, pilih kategori tiket, dan amankan e-ticket Anda.')">
    <meta name="theme-color" content="#09090B">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink font-sans text-zinc-50">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-neon focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-ink">
        Lewati ke konten
    </a>

    <div class="flex min-h-screen flex-col">
        @include('partials.public-navbar')

        <main id="konten" class="flex-1">
            <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                <x-alert />
            </div>

            @yield('content')
        </main>

        @include('partials.public-footer')
    </div>

    @stack('scripts')
</body>
</html>
