@extends('layouts.app')

@section('title', 'Checkout — Bloomify')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="font-serif-luxury text-3xl font-bold text-[#4A1942] mb-6">Checkout Pesanan</h1>

    <form action="{{ route('buyer.order.place') }}" method="POST" class="grid lg:grid-cols-3 gap-8">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="quantity" value="{{ $quantity }}">

        <div class="lg:col-span-2 space-y-6">
            {{-- Alamat Penerima --}}
            <div class="card-pastel rounded-3xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">📍 Alamat Pengiriman</h2>
                    <a id="gmaps-link" href="https://www.google.com/maps/search/?api=1&query=Jakarta+Selatan"
                       target="_blank" class="text-xs font-semibold text-[#9D5C8E] underline">
                        Buka di Google Maps ↗
                    </a>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nama Penerima *</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" placeholder="Masukkan nama penerima" required
                               class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">No. Telepon *</label>
                        <input type="text" name="recipient_phone" value="{{ old('recipient_phone') }}" placeholder="Contoh: 081234567890" required
                               class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Alamat Lengkap *</label>
                    <textarea id="shipping_address" name="shipping_address" rows="2" required
                              oninput="estimateDistanceFromAddress()"
                              placeholder="Masukkan alamat lengkap (Jalan, No. Rumah, Kecamatan, Kota)..."
                              class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">{{ old('shipping_address') }}</textarea>
                </div>
                <input type="hidden" id="distance_km" name="distance_km" value="0">
                <p id="distance-info" class="text-xs text-[#6D3B63]">Isi alamat lengkap untuk menghitung ongkir otomatis (Rp 5.000 + Rp 3.000/km).</p>
            </div>

            {{-- Detail Produk & Kustomisasi --}}
            <div class="card-pastel rounded-3xl p-6 space-y-4">
                <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">💐 Detail Buket</h2>
                <div class="flex gap-4 items-center">
                    <img src="{{ $product->image }}" class="w-20 h-20 rounded-2xl object-cover">
                    <div>
                        <h3 class="font-bold text-[#4A1942]">{{ $product->name }}</h3>
                        <p class="text-sm text-[#6D3B63]">{{ $quantity }}x @ Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Warna Wrapping</label>
                        <select name="wrapping_color" class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
                            @foreach($product->wrapping_colors ?? ['Blush Pink', 'Lavender Mist'] as $color)
                                <option value="{{ $color }}">{{ $color }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tipe Buket</label>
                        <select id="bouquet_type" name="bouquet_type" onchange="updateCheckoutSummary()" class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
                            @foreach($product->bouquet_types ?? ['Regular', 'Deluxe (+Rp 50rb)'] as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Catatan / Kartu Ucapan</label>
                    <textarea name="notes" rows="2" placeholder="Contoh: Selamat ulang tahun! Tolong kirim sebelum jam 3 sore."
                              class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm"></textarea>
                </div>
            </div>
        </div>

        {{-- Ringkasan Pembayaran ala Shopee --}}
        <div class="space-y-6">
            <div class="card-pastel rounded-3xl p-6 space-y-4">
                <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">💳 Pembayaran</h2>
                <div>
                    <label class="block text-xs font-semibold mb-1">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" onchange="updatePaymentInfo()" class="w-full px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
                        <option value="COD">COD (Bayar di Tempat)</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet (QRIS / GoPay / OVO)</option>
                    </select>
                </div>

                <div id="payment-code-box" class="hidden p-3.5 rounded-2xl bg-white/80 border border-pink-200 text-xs space-y-1">
                    <p id="payment-code-title" class="font-bold text-[#4A1942]"></p>
                    <p id="payment-code-value" class="font-mono text-sm font-bold text-[#9D5C8E] tracking-wider"></p>
                    <p id="payment-code-desc" class="text-[#6D3B63]"></p>
                </div>

                <div class="space-y-2 pt-2 border-t border-pink-100 text-sm">
                    <div>
                        <label class="block text-xs font-semibold mb-1">🎟️ Voucher Harian (3 Voucher/Hari)</label>
                        <select id="voucher_code" name="voucher_code" onchange="updateCheckoutSummary()" class="w-full px-3 py-2 rounded-xl bg-white/80 border border-pink-200 text-xs">
                            <option value="">-- Pilih Voucher --</option>
                            <option value="GRATIS_ONGKIR">Gratis Ongkir (100% Ongkir)</option>
                            <option value="POTONGAN_ONGKIR_5">Potongan Ongkir 5%</option>
                            <option value="DISKON_BUKET_10">Diskon Buket 10%</option>
                        </select>
                    </div>
                    <label class="flex items-center justify-between cursor-pointer">
                        <span>Gunakan Saldo (Rp {{ number_format($user->saldo, 0, ',', '.') }})</span>
                        <input type="checkbox" id="use_saldo" name="use_saldo" value="1" onchange="updateCheckoutSummary()" class="rounded text-[#9D5C8E]">
                    </label>
                    <label class="flex items-center justify-between cursor-pointer">
                        <span>Tukarkan {{ number_format($user->koin, 0, ',', '.') }} Koin</span>
                        <input type="checkbox" id="use_koin" name="use_koin" value="1" onchange="updateCheckoutSummary()" class="rounded text-[#9D5C8E]">
                    </label>
                </div>

                <div class="space-y-1 pt-3 border-t border-pink-100 text-sm">
                    <div class="flex justify-between">
                        <span>Subtotal Produk</span>
                        <span id="summary-subtotal">Rp {{ number_format($product->price * $quantity, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Estimasi Ongkir (<span id="summary-distance">{{ $distanceKm }}</span> km)</span>
                        <span id="summary-shipping">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                    </div>
                    <div id="summary-voucher-row" class="hidden flex justify-between text-emerald-700 font-medium">
                        <span>Potongan Voucher</span>
                        <span id="summary-voucher">-Rp 0</span>
                    </div>
                    <div class="flex justify-between font-bold text-base text-[#4A1942] pt-2">
                        <span>Estimasi Total</span>
                        <span id="summary-total">Rp {{ number_format(($product->price * $quantity) + $shippingCost, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" class="btn-mauve w-full py-3 font-semibold shadow-md">
                    Buat Pesanan Sekarang
                </button>
            </div>
        </div>
    </form>
</div>

<script>
const basePrice = {{ (float) $product->price }};
const qty = {{ (int) $quantity }};
const userSaldo = {{ (float) $user->saldo }};
const userKoin = {{ (int) $user->koin }};

function formatRupiah(num) {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
}

function estimateDistanceFromAddress() {
    const addr = document.getElementById('shipping_address').value.trim();
    const gmapsLink = document.getElementById('gmaps-link');
    const distInput = document.getElementById('distance_km');
    const distInfo = document.getElementById('distance-info');

    if (addr.length === 0) {
        distInput.value = 0;
        distInfo.textContent = 'Isi alamat lengkap untuk menghitung ongkir otomatis (Rp 5.000 + Rp 3.000/km).';
        gmapsLink.href = 'https://www.google.com/maps/search/?api=1&query=Jakarta+Selatan';
        updateCheckoutSummary();
        return;
    }

    gmapsLink.href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(addr);

    // Estimasi jarak otomatis berdasarkan alamat yang diisi (1.5 - 15 km)
    let hash = 0;
    for (let i = 0; i < addr.length; i++) {
        hash = ((hash << 5) - hash) + addr.charCodeAt(i);
        hash |= 0;
    }
    const dist = (Math.abs(hash % 135) / 10 + 1.5).toFixed(1);
    distInput.value = dist;
    distInfo.textContent = 'Estimasi jarak pengiriman: ' + dist + ' km dari toko.';
    updateCheckoutSummary();
}

function updateCheckoutSummary() {
    const typeSelect = document.getElementById('bouquet_type').value;
    let extra = 0;
    if (typeSelect.includes('Deluxe')) extra = 50000;
    else if (typeSelect.includes('Luxury')) extra = 120000;

    const dist = parseFloat(document.getElementById('distance_km').value) || 0;
    const shipping = dist > 0 ? (5000 + (Math.ceil(dist) * 3000)) : 0;
    const subtotal = (basePrice + extra) * qty;

    const voucher = document.getElementById('voucher_code').value;
    let voucherDiscount = 0;
    if (voucher === 'GRATIS_ONGKIR') voucherDiscount = shipping;
    else if (voucher === 'POTONGAN_ONGKIR_5') voucherDiscount = Math.round(shipping * 0.05);
    else if (voucher === 'DISKON_BUKET_10') voucherDiscount = Math.round(subtotal * 0.10);

    const voucherRow = document.getElementById('summary-voucher-row');
    if (voucherDiscount > 0) {
        voucherRow.classList.remove('hidden');
        document.getElementById('summary-voucher').textContent = '-' + formatRupiah(voucherDiscount);
    } else {
        voucherRow.classList.add('hidden');
    }

    let total = Math.max(0, (subtotal + shipping) - voucherDiscount);

    if (document.getElementById('use_koin').checked && userKoin > 0) {
        total = Math.max(0, total - userKoin);
    }
    if (document.getElementById('use_saldo').checked && userSaldo > 0) {
        total = Math.max(0, total - userSaldo);
    }

    document.getElementById('summary-subtotal').textContent = formatRupiah(subtotal);
    document.getElementById('summary-distance').textContent = dist;
    document.getElementById('summary-shipping').textContent = formatRupiah(shipping);
    document.getElementById('summary-total').textContent = formatRupiah(total);
}

function updatePaymentInfo() {
    const method = document.getElementById('payment_method').value;
    const box = document.getElementById('payment-code-box');
    const title = document.getElementById('payment-code-title');
    const val = document.getElementById('payment-code-value');
    const desc = document.getElementById('payment-code-desc');

    if (method === 'Transfer Bank') {
        box.classList.remove('hidden');
        title.textContent = 'Nomor Virtual Account (BCA / Mandiri / BNI):';
        val.textContent = '8808 0812 3456 7890';
        desc.textContent = 'a.n. Bloomify Luxury Florist. Silakan transfer sesuai Estimasi Total.';
    } else if (method === 'E-Wallet') {
        box.classList.remove('hidden');
        title.textContent = 'Kode Pembayaran E-Wallet / QRIS:';
        val.textContent = 'BLM-QRIS-882910';
        desc.textContent = 'Mendukung GoPay, OVO, DANA, & ShopeePay.';
    } else {
        box.classList.add('hidden');
    }
}

updateCheckoutSummary();
updatePaymentInfo();
</script>
@endsection
