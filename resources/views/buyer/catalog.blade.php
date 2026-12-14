@extends('layouts.app')

@section('title', 'Katalog Buket — Bloomify')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#4A1942]">Katalog Buket Eksklusif</h1>
            <p class="text-sm text-[#6D3B63] mt-1">Pilih rangkaian bunga pastel favorit Anda dan atur jumlah pesanan.</p>
        </div>

        <form method="GET" action="{{ route('buyer.catalog') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buket..."
                   class="px-4 py-2 rounded-full bg-white/80 border border-pink-200 text-sm focus:outline-none">
            <select name="category" class="px-4 py-2 rounded-full bg-white/80 border border-pink-200 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-mauve px-5 py-2 text-sm font-semibold">Filter</button>
        </form>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($products as $product)
            <div class="card-pastel rounded-3xl overflow-hidden shadow-md hover:shadow-xl transition flex flex-col">
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-60 object-cover">
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between text-xs text-[#9D5C8E] font-semibold uppercase tracking-wider">
                            <span>{{ $product->category }}</span>
                            <span>Stok: {{ $product->stock }}</span>
                        </div>
                        <h2 class="font-serif-luxury text-2xl font-bold text-[#4A1942] mt-1">{{ $product->name }}</h2>
                        <p class="text-sm text-[#6D3B63] mt-2 line-clamp-2">{{ $product->description }}</p>
                    </div>

                    <div class="pt-3 border-t border-pink-100 space-y-3">
                        <p class="text-xl font-bold text-[#4A1942]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                        <form action="{{ route('buyer.checkout') }}" method="POST" class="flex items-center gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="flex items-center bg-white/80 rounded-full border border-pink-200 px-2 py-1">
                                <button type="button" onclick="changeQty({{ $product->id }}, -1, {{ $product->stock }})"
                                        class="w-7 h-7 rounded-full hover:bg-pink-100 font-bold text-[#4A1942]">-</button>
                                <input type="number" id="qty-{{ $product->id }}" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                       class="w-10 text-center bg-transparent text-sm font-semibold focus:outline-none" readonly>
                                <button type="button" onclick="changeQty({{ $product->id }}, 1, {{ $product->stock }})"
                                        class="w-7 h-7 rounded-full hover:bg-pink-100 font-bold text-[#4A1942]">+</button>
                            </div>
                            <button type="submit" class="btn-mauve flex-1 py-2.5 text-sm font-semibold">
                                Beli Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-[#6D3B63]">
                Belum ada buket yang tersedia saat ini.
            </div>
        @endforelse
    </div>
</div>

<script>
function changeQty(id, delta, max) {
    const input = document.getElementById('qty-' + id);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
}
</script>
@endsection
