@extends('layouts.auth')

@section('title', 'Atur Ulang Password — NeonTix')

@section('content')
    <h1 class="font-display text-4xl text-white uppercase">Atur Ulang Password</h1>
    <p class="mt-2 text-sm text-zinc-400">Masukkan password baru untuk akun Anda.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="field">
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password">Password baru</label>
            <input id="password" name="password" type="password" required class="field" placeholder="Minimal 8 karakter">
            @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="password_confirmation">Ulangi password baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="field">
        </div>

        <button type="submit" class="btn-neon w-full">Simpan Password Baru</button>
    </form>
@endsection
