@extends('layouts.app')

@section('title', 'Tugas Pengiriman Kurir — Bloomify')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10 space-y-6">
    <h1 class="font-serif-luxury text-3xl font-bold text-[#4A1942]">Tugas Pengiriman Kurir</h1>

    @forelse($deliveries as $order)
        <div class="card-pastel rounded-3xl p-6 space-y-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pink-100 pb-3">
                <div>
                    <span class="font-bold text-[#4A1942]">{{ $order->order_number }}</span>
                    <span class="ml-2 px-3 py-0.5 rounded-full text-xs font-semibold {{ $order->payment_status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $order->payment_method }} — {{ $order->payment_status === 'lunas' ? 'Sudah Dibayar (Lunas)' : 'Tagih COD: Rp ' . number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/80 border border-pink-200">{{ $order->status }}</span>
            </div>

            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="font-semibold text-[#4A1942]">Penerima: {{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                    <p class="text-[#6D3B63] mt-1">{{ $order->shipping_address }}</p>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($order->shipping_address) }}" target="_blank"
                       class="inline-block mt-2 text-xs font-semibold text-[#9D5C8E] underline">
                        Buka Alamat di Google Maps ↗
                    </a>
                </div>
                <div>
                    <p class="font-semibold text-[#4A1942]">Daftar Produk ({{ $order->items->sum('quantity') }} item):</p>
                    <ul class="list-disc list-inside text-xs text-[#6D3B63] mt-1">
                        @foreach($order->items as $item)
                            <li>{{ $item->product->name ?? 'Buket' }} ({{ $item->quantity }}x) — {{ $item->wrapping_color }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @if($order->status !== 'Selesai')
                <form action="{{ route('courier.orders.status', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-2 border-t border-pink-100">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-[#4A1942] mb-1">📷 Upload Foto Bukti Paket Diterima (Opsional)</label>
                        <input type="file" name="delivery_proof" accept="image/*" class="text-xs text-[#6D3B63]">
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" name="status" value="Dalam Perjalanan"
                                class="px-5 py-2 rounded-full border border-[#9D5C8E] text-xs font-semibold hover:bg-pink-50">
                            🚚 Dalam Perjalanan
                        </button>
                        <button type="submit" name="status" value="Selesai"
                                class="btn-mauve px-5 py-2 text-xs font-semibold">
                            ✅ Selesai (Sudah Sampai)
                        </button>
                    </div>
                </form>
            @elseif($order->delivery_proof)
                <div class="pt-2 border-t border-pink-100">
                    <a href="{{ asset($order->delivery_proof) }}" target="_blank" class="text-xs font-semibold text-[#9D5C8E] underline">
                        📷 Lihat Foto Bukti Pengiriman ↗
                    </a>
                </div>
            @endif
        </div>
    @empty
        <div class="card-pastel rounded-3xl p-8 text-center text-[#6D3B63]">
            Belum ada tugas pengiriman saat ini.
        </div>
    @endforelse
</div>
@endsection
