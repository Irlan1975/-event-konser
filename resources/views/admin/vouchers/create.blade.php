@extends('layouts.admin')

@section('title', 'Voucher Baru — Admin NeonTix')
@section('eyebrow', 'Manajemen')
@section('heading', 'Voucher Baru')

@section('content')
    <form method="POST" action="{{ route('admin.vouchers.store') }}" class="max-w-3xl space-y-6">
        @csrf
        @include('admin.vouchers._form', ['voucher' => $voucher])
        <div class="flex gap-3">
            <button type="submit" class="btn-neon !px-6 !py-3 text-xs">Simpan Voucher</button>
            <a href="{{ route('admin.vouchers.index') }}" class="btn-ghost !px-6 !py-3 text-xs">Batal</a>
        </div>
    </form>
@endsection