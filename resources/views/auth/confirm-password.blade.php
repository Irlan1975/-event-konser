@extends('layouts.auth')

@section('title', 'Konfirmasi Password — NeonTix')

@section('content')
    <h1 class="font-display text-4xl text-white uppercase">Konfirmasi Password</h1>
    <p class="mt-2 text-sm text-zinc-400">Masukkan password akun Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label class="label" for="password">Password</label>
            <input id="password" name="password" type="password" required autofocus autocomplete="current-password" class="field" placeholder="••••••••">
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-neon w-full">Konfirmasi</button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-400">
        <a href="{{ route('dashboard') }}" class="font-semibold text-neon hover:underline">Kembali</a>
    </p>
@endsection
