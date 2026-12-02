@extends('layouts.auth')

@section('title', 'Masuk — NeonTix')

@section('content')
    <h1 class="font-display text-4xl text-white uppercase">Masuk</h1>
    <p class="mt-2 text-sm text-zinc-400">Gunakan email dan password akun NeonTix Anda.</p>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-neon/30 bg-neon/10 px-4 py-3 text-sm text-neon">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field" placeholder="nama@email.com">
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label class="label" for="password">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="mb-2 text-xs text-zinc-400 hover:text-neon">Lupa password?</a>
                @endif
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="field" placeholder="••••••••">
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-zinc-400">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-white/20 bg-ink-soft accent-[#c6ff00]">
            Ingat saya
        </label>

        <button type="submit" class="btn-neon w-full">Masuk</button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-neon hover:underline">Daftar sekarang</a>
    </p>

    <div class="mt-6 rounded-lg border border-white/10 bg-ink-soft px-4 py-3 text-xs text-zinc-500">
        <p class="font-semibold text-zinc-400">Akun demo:</p>
        <p class="mt-1">Admin: admin@example.com / password</p>
        <p>Pembeli: pembeli@example.com / password</p>
    </div>
@endsection
