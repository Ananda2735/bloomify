@extends('layouts.app')

@section('title', 'Dashboard Penjual — Bloomify')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 space-y-10">
    <h1 class="font-serif-luxury text-3xl font-bold text-[#4A1942]">Dashboard Penjual</h1>

    {{-- Tambah Produk --}}
    <div class="card-pastel rounded-3xl p-6 space-y-4">
        <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">+ Tambah Produk Buket Baru</h2>
        <form action="{{ route('products.store') }}" method="POST" class="grid sm:grid-cols-2 lg:grid-cols-6 gap-3">
            @csrf
            <input type="text" name="name" placeholder="Nama Buket" required class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <input type="text" name="category" placeholder="Kategori (cth: Bunga Palsu)" required class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <input type="number" name="price" placeholder="Harga (Rp)" required class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <input type="number" name="stock" placeholder="Stok" required class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <input type="url" name="image" placeholder="URL Gambar (https://...)" class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <button type="submit" class="btn-mauve py-2 text-sm font-semibold">Simpan Produk</button>
        </form>
    </div>

    {{-- Daftar Produk & Stok --}}
    <div class="card-pastel rounded-3xl p-6 space-y-4">
        <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Daftar Produk &amp; Stok</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-pink-200 text-[#6D3B63]">
                        <th class="py-2">Nama</th>
                        <th class="py-2">Harga</th>
                        <th class="py-2">Stok</th>
                        <th class="py-2">Ubah Gambar (URL)</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr class="border-b border-pink-100">
                            <td class="py-3 font-semibold">{{ $product->name }}</td>
                            <td class="py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="py-3">
                                <form action="{{ route('products.stock', $product) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="stock" value="{{ $product->stock }}" min="0" class="w-16 px-2 py-1 rounded-lg bg-white/80 border border-pink-200 text-xs">
                                    <button type="submit" class="text-xs font-semibold text-[#9D5C8E] underline">Update</button>
                                </form>
                            </td>
                            <td class="py-3">
                                <form action="{{ route('products.image', $product) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <input type="url" name="image" value="{{ $product->image }}" required class="w-44 px-2 py-1 rounded-lg bg-white/80 border border-pink-200 text-xs">
                                    <button type="submit" class="text-xs font-semibold text-[#9D5C8E] underline">Simpan</button>
                                </form>
                            </td>
                            <td class="py-3">
                                <form action="{{ route('products.destroy', $product) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-rose-600 font-semibold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kelola Pesanan Masuk --}}
    <div class="card-pastel rounded-3xl p-6 space-y-4">
        <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Kelola Status Pesanan</h2>
        <div class="space-y-3">
            @foreach($orders as $order)
                <div class="p-4 rounded-2xl bg-white/70 border border-pink-100 space-y-3 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <button type="button" onclick="document.getElementById('detail-{{ $order->id }}').classList.toggle('hidden')"
                                    class="font-bold text-left text-[#4A1942] hover:text-[#9D5C8E] underline">
                                {{ $order->order_number }} — {{ $order->recipient_name }} (Lihat Detail ▾)
                            </button>
                            <p class="text-xs text-[#6D3B63] mt-0.5">
                                Status saat ini: <strong>{{ $order->status }}</strong> | {{ $order->payment_method }} ({{ $order->payment_status }})
                            </p>
                        </div>
                        <form action="{{ route('orders.status', $order) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="px-3 py-1.5 rounded-full bg-white border border-pink-200 text-xs">
                                @foreach(['Diproses', 'Dipacking', 'Diantar', 'Dibatalkan'] as $st)
                                    <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <select name="courier_id" class="px-3 py-1.5 rounded-full bg-white border border-pink-200 text-xs">
                                <option value="">Pilih Kurir...</option>
                                @foreach($couriers as $courier)
                                    <option value="{{ $courier->id }}" @selected($order->courier_id === $courier->id)>{{ $courier->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-mauve px-4 py-1.5 text-xs font-semibold">Simpan</button>
                        </form>
                    </div>

                    <div id="detail-{{ $order->id }}" class="hidden pt-3 border-t border-pink-100 grid sm:grid-cols-2 gap-4 text-xs text-[#6D3B63]">
                        <div>
                            <p class="font-bold text-[#4A1942] mb-1">💐 Produk Dipesan:</p>
                            <ul class="space-y-1">
                                @foreach($order->items as $item)
                                    <li>• <strong>{{ $item->product->name ?? 'Buket' }}</strong> ({{ $item->quantity }}x) — Wrapping: {{ $item->wrapping_color }}, Tipe: {{ $item->bouquet_type }}</li>
                                @endforeach
                            </ul>
                            @if($order->notes)
                                <p class="mt-2"><strong>Catatan:</strong> {{ $order->notes }}</p>
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-[#4A1942] mb-1">📍 Info Pengiriman &amp; Pembayaran:</p>
                            <p>Penerima: {{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                            <p>Alamat: {{ $order->shipping_address }}</p>
                            <p class="mt-1 font-bold text-[#4A1942]">Total Bayar: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
