@extends('layouts.admin')

@section('title', 'Konser Baru — Admin NeonTix')
@section('eyebrow', 'Manajemen')
@section('heading', 'Konser Baru')

@section('content')
    <form method="POST" action="{{ route('admin.concerts.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.concerts.index') }}" class="text-xs font-bold tracking-widest text-zinc-400 uppercase hover:text-neon">← Kembali</a>
            <button type="submit" class="btn-neon !px-6 !py-2.5 text-xs">Simpan &amp; Lanjut Kelola</button>
        </div>

        @include('admin.concerts._form', ['concert' => $concert])
    </form>
@endsection
