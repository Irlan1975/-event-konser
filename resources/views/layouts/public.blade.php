<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NeonTix — Tiket Konser')</title>
    <meta name="description" content="@yield('description', 'Beli tiket konser terbaik: Early Bird, Regular, dan VIP. Aman, cepat, dan langsung dapat e-ticket.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans">
    <div class="flex min-h-screen flex-col">
        @include('partials.public-navbar')

        <main class="flex-1">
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
