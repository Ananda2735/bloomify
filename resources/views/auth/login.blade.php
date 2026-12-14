@extends('layouts.app')

@section('title', 'Masuk — Bloomify')

@section('content')
<div class="max-w-md mx-auto px-4 py-16">
    <div class="card-pastel rounded-3xl p-8 shadow-xl">
        <h1 class="font-serif-luxury text-3xl font-bold text-center text-[#4A1942] mb-2">Selamat Datang</h1>
        <p class="text-center text-sm text-[#6D3B63] mb-6">Masuk untuk mengakses katalog &amp; fitur Bloomify</p>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200 focus:outline-none focus:ring-2 focus:ring-[#9D5C8E]">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200 focus:outline-none focus:ring-2 focus:ring-[#9D5C8E]">
            </div>
            <button type="submit" class="btn-mauve w-full py-3 font-semibold">Masuk</button>
        </form>
    </div>
</div>
@endsection
