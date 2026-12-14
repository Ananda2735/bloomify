@extends('layouts.app')

@section('title', 'Daftar — Bloomify')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="card-pastel rounded-3xl p-8 shadow-xl">
        <h1 class="font-serif-luxury text-3xl font-bold text-center text-[#4A1942] mb-2">Daftar Pembeli</h1>
        <p class="text-center text-sm text-[#6D3B63] mb-6">Dapatkan bonus Saldo Rp 100.000 &amp; 1.000 Koin</p>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Alamat Lengkap</label>
                <textarea name="address" rows="2" required class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200">
            </div>
            <button type="submit" class="btn-mauve w-full py-3 font-semibold">Daftar Sekarang</button>
        </form>
    </div>
</div>
@endsection
