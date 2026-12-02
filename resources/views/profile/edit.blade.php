@extends('layouts.public')

@section('title', 'Profil Saya — NeonTix')

@section('content')
    <div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-xs font-bold tracking-[0.25em] text-neon uppercase">Akun Saya</p>
        <h1 class="font-display mt-1 text-5xl text-white uppercase">Profil</h1>
        <p class="mt-2 text-sm text-zinc-400">Perbarui data diri dan keamanan akun Anda.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-8 space-y-6">
            @csrf
            @method('PATCH')

            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Data Diri</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="field">
                        @error('name') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="email">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="field">
                        @error('email') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="phone">No. WhatsApp</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="field" placeholder="0812xxxxxxx">
                        @error('phone') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-end">
                        <span class="badge border-neon-purple/40 bg-neon-purple/10 text-neon-purple">
                            Role: {{ $user->isAdmin() ? 'Admin' : 'Pembeli' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Ganti Password</h2>
                <p class="mt-1 text-xs text-zinc-500">Kosongkan bagian ini jika tidak ingin mengganti password.</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label" for="current_password">Password saat ini</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="field">
                        @error('current_password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="password">Password baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" class="field">
                        @error('password') <p class="mt-1.5 text-xs text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">Ulangi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="field">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('orders.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase hover:text-neon">← Pesanan saya</a>
                <button type="submit" class="btn-neon">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
