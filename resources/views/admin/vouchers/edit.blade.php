@extends('layouts.admin')

@section('title', 'Edit Voucher — Admin NeonTix')
@section('eyebrow', 'Manajemen')
@section('heading', 'Edit Voucher')

@section('content')
    <form method="POST" action="{{ route('admin.vouchers.update', $voucher) }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')
        @include('admin.vouchers._form', ['voucher' => $voucher])
        <div class="flex gap-3">
            <button type="submit" class="btn-neon !px-6 !py-3 text-xs">Simpan Perubahan</button>
            <a href="{{ route('admin.vouchers.index') }}" class="btn-ghost !px-6 !py-3 text-xs">Batal</a>
        </div>
    </form>
@endsection