@extends('layouts.auth')

@section('title', 'Daftar — NeonTix')

@section('content')
    <h1 class="font-display text-4xl text-white uppercase">Daftar Akun</h1>
    <p class="mt-2 text-sm text-zinc-400">Buat akun untuk membeli tiket dan mengakses e-ticket.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="label" for="name">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="field" placeholder="Nama sesuai identitas">
            @error('name') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="field" placeholder="nama@email.com">
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="phone">No. WhatsApp <span class="text-zinc-600">(opsional)</span></label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" autocomplete="tel" class="field" placeholder="0812xxxxxxx">
            @error('phone') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="field" placeholder="Minimal 8 karakter">
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password_confirmation">Ulangi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field" placeholder="Ulangi password">
        </div>

        <button type="submit" class="btn-neon w-full">Daftar Sekarang</button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-400">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-neon hover:underline">Masuk</a>
    </p>
@endsection
