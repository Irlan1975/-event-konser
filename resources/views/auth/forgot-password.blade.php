@extends('layouts.auth')

@section('title', 'Lupa Password — NeonTix')

@section('content')
    <h1 class="font-display text-4xl text-white uppercase">Lupa Password</h1>
    <p class="mt-2 text-sm text-zinc-400">Masukkan email akun Anda. Kami akan mengirim tautan untuk mengatur ulang password.</p>

    @if (session('status'))
        <div class="mt-4 rounded-lg border border-neon/30 bg-neon/10 px-4 py-3 text-sm text-neon">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="field" placeholder="nama@email.com">
            @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-neon w-full">Kirim Tautan Reset</button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-400">
        <a href="{{ route('login') }}" class="font-semibold text-neon hover:underline">Kembali ke halaman masuk</a>
    </p>
@endsection
