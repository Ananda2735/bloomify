@extends('layouts.app')

@section('title', 'Pesanan Saya — Bloomify')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 space-y-6">
    <h1 class="font-serif-luxury text-3xl font-bold text-[#4A1942]">Pesanan Saya</h1>

    @forelse($orders as $order)
        <div class="card-pastel rounded-3xl p-6 space-y-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pink-100 pb-3">
                <div>
                    <span class="font-bold text-[#4A1942]">{{ $order->order_number }}</span>
                    <span class="text-xs text-[#6D3B63] ml-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/80 border border-pink-200 text-[#4A1942]">
                    {{ $order->status }}
                </span>
            </div>

            @foreach($order->items as $item)
                <div class="flex items-center justify-between gap-4 text-sm">
                    <div>
                        <p class="font-semibold text-[#4A1942]">{{ $item->product->name ?? 'Produk' }} ({{ $item->quantity }}x)</p>
                        <p class="text-xs text-[#6D3B63]">Wrapping: {{ $item->wrapping_color }} | Tipe: {{ $item->bouquet_type }}</p>
                    </div>
                    <p class="font-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                </div>
            @endforeach

            <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-pink-100 text-sm">
                <div>
                    <p class="text-xs text-[#6D3B63]">Total Bayar ({{ $order->payment_method }} - {{ $order->payment_status }}):</p>
                    <p class="text-lg font-bold text-[#4A1942]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @if($order->status === 'Menunggu Pembayaran')
                        <form action="{{ route('buyer.orders.pay', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-mauve px-4 py-1.5 text-xs font-semibold">
                                💳 Konfirmasi Sudah Bayar
                            </button>
                        </form>
                    @endif

                    @if(in_array($order->status, ['Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses']))
                        <form action="{{ route('buyer.orders.cancel', $order) }}" method="POST" class="flex gap-2">
                            @csrf
                            <select name="cancellation_reason" required class="px-3 py-1.5 rounded-full bg-white/80 border border-pink-200 text-xs">
                                <option value="">Pilih Alasan Batal...</option>
                                <option value="Ingin ubah alamat/pesanan">Ingin ubah alamat/pesanan</option>
                                <option value="Berubah pikiran">Berubah pikiran</option>
                                <option value="Salah pilih metode pembayaran">Salah pilih metode pembayaran</option>
                            </select>
                            <button type="submit" class="px-4 py-1.5 rounded-full bg-rose-100 text-rose-700 text-xs font-semibold hover:bg-rose-200">
                                Batalkan
                            </button>
                        </form>
                    @endif

                    @if($order->status === 'Selesai')
                        <a href="{{ route('buyer.catalog') }}" class="btn-mauve px-5 py-1.5 text-xs font-semibold">
                            Beli Lagi
                        </a>
                    @endif
                </div>
            </div>

            @if($order->status === 'Selesai' && !$order->review)
                <form action="{{ route('buyer.orders.review', $order) }}" method="POST" class="pt-3 border-t border-pink-100 space-y-2">
                    @csrf
                    <p class="text-xs font-bold text-[#4A1942]">⭐ Beri Ulasan Toko (Bonus +500 Koin)</p>
                    <div class="flex flex-wrap gap-2">
                        <select name="rating" class="px-3 py-1.5 rounded-xl bg-white/80 border border-pink-200 text-xs">
                            <option value="5">⭐⭐⭐⭐⭐ (5/5)</option>
                            <option value="4">⭐⭐⭐⭐ (4/5)</option>
                            <option value="3">⭐⭐⭐ (3/5)</option>
                            <option value="2">⭐⭐ (2/5)</option>
                            <option value="1">⭐ (1/5)</option>
                        </select>
                        <input type="text" name="comment" placeholder="Tulis komentar Anda..."
                               class="flex-1 px-3 py-1.5 rounded-xl bg-white/80 border border-pink-200 text-xs">
                        <button type="submit" class="btn-mauve px-4 py-1.5 text-xs font-semibold">Kirim Ulasan</button>
                    </div>
                </form>
            @elseif($order->review)
                <div class="pt-2 text-xs text-[#6D3B63]">
                    <strong>Ulasan Anda:</strong> {{ $order->review->rating }}/5 — "{{ $order->review->comment }}"
                </div>
            @endif
        </div>
    @empty
        <div class="card-pastel rounded-3xl p-8 text-center text-[#6D3B63]">
            Belum ada pesanan. <a href="{{ route('buyer.catalog') }}" class="underline font-semibold text-[#4A1942]">Mulai belanja buket!</a>
        </div>
    @endforelse
</div>
@endsection
