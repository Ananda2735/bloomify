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
        title.textContent = 'SeaBank — No. Rekening:';
        val.textContent = '781 0815 8593 1016';
        desc.textContent = 'Menerima transfer dari semua bank. Pastikan memilih SeaBank sebagai bank tujuan.';
        openCheckoutBankModal();
    } else if (method === 'E-Wallet') {
        box.classList.remove('hidden');
        title.textContent = 'QRIS (GoPay / OVO / DANA / ShopeePay):';
        val.textContent = 'NMID: ID2025444802321';
        desc.textContent = 'Scan kode QRIS untuk menyelesaikan pembayaran.';
        openCheckoutQrisModal();
    } else {
        box.classList.add('hidden');
    }
}

updateCheckoutSummary();
updatePaymentInfo();
</script>

{{-- Modal Pembayaran Transfer Bank (Shopee-style SeaBank) --}}
<div id="checkoutBankModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-0 sm:p-4">
    <div class="w-full max-w-[440px] h-full sm:h-auto sm:max-h-[92vh] bg-[#f5f5f5] sm:rounded-2xl overflow-y-auto flex flex-col relative shadow-2xl font-sans text-[#222222]">
        <div class="flex items-center gap-3 bg-white px-4 py-3.5 border-b border-[#eeeeee] sticky top-0 z-10">
            <button type="button" onclick="closeCheckoutBankModal()" class="p-1 text-[#222222] hover:opacity-70" aria-label="Kembali">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
            </button>
            <h2 class="text-[18px] font-medium text-[#222222] m-0">Pembayaran</h2>
        </div>

        <div class="bg-white px-4 py-3.5 flex items-center justify-between border-b border-[#f0f0f0]">
            <span class="text-[14px] text-[#333333]">Total Pembayaran</span>
            <span id="cbModalAmount" class="text-[15px] font-semibold text-[#ee4d2d]">Rp0</span>
        </div>

        <div class="bg-white px-4 py-3.5 flex items-start justify-between">
            <span class="text-[14px] text-[#333333]">Bayar Dalam</span>
            <div class="text-right">
                <div id="cbModalCountdown" class="text-[14px] font-medium text-[#ee4d2d] mb-1">23 jam 59 menit 56 detik</div>
                <div id="cbModalDueDate" class="text-[13px] text-[#757575]">Jatuh tempo 24 jam setelah checkout</div>
            </div>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        <div class="bg-white px-4 pt-3 pb-4">
            {{-- Pilihan Bank --}}
            <div class="flex flex-wrap gap-1.5 pb-3 border-b border-[#f0f0f0]">
                <button type="button" onclick="selectCheckoutBank('SeaBank')" class="cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#ee4d2d] bg-[#fff5f2] text-[#ee4d2d]" data-bank="SeaBank">SeaBank</button>
                <button type="button" onclick="selectCheckoutBank('BCA')" class="cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#e5e5e5] bg-white text-[#555555]" data-bank="BCA">BCA</button>
                <button type="button" onclick="selectCheckoutBank('Mandiri')" class="cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#e5e5e5] bg-white text-[#555555]" data-bank="Mandiri">Mandiri</button>
                <button type="button" onclick="selectCheckoutBank('BRI')" class="cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#e5e5e5] bg-white text-[#555555]" data-bank="BRI">BRI</button>
                <button type="button" onclick="selectCheckoutBank('BNI')" class="cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#e5e5e5] bg-white text-[#555555]" data-bank="BNI">BNI</button>
            </div>

            <div class="flex items-center gap-3 py-3 border-b border-[#f0f0f0]">
                <div id="cbBankLogo" class="w-7 h-7 rounded-full flex items-center justify-center text-white font-bold text-[13px] shadow-sm" style="background: linear-gradient(135deg, #ff7a18 0%, #ee4d2d 100%);">
                    S
                </div>
                <span id="cbBankName" class="text-[15px] font-medium text-[#222222]">SeaBank</span>
            </div>

            <div class="pl-10 pt-3.5 pb-3 border-b border-[#f0f0f0]">
                <div class="text-[13px] text-[#757575] mb-1.5">No. Rekening</div>
                <div class="flex items-center justify-between gap-3">
                    <span id="cbModalAccountNumber" class="text-[20px] font-medium text-[#ee4d2d] tracking-wide">781 0815 8593 1016</span>
                    <button type="button" id="cbCopyBtn" onclick="copyCheckoutBankAccount()" class="text-[14px] font-medium text-[#009688] hover:opacity-80 px-1.5 py-1">
                        Salin
                    </button>
                </div>
            </div>

            <div class="pl-10 pt-3 pb-1.5 text-[13px] leading-relaxed text-[#009688]">
                Proses verifikasi kurang dari 10 menit setelah pembayaran berhasil
            </div>
            <p id="cbBankNote" class="pl-10 pt-1 text-[13px] leading-relaxed text-[#757575] m-0">
                Menerima transfer dari semua bank. Pastikan memilih SeaBank sebagai bank tujuan.
            </p>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        <div class="bg-white">
            <button type="button" onclick="toggleCheckoutBtAccordion('auto')" class="w-full px-4 py-3.5 flex items-center justify-between text-[14px] font-medium text-[#222222] text-left">
                <span>Transfer Bank</span>
                <svg id="cbChevronAuto" class="text-[#757575] transition-transform duration-200 rotate-180" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </button>
            <ol id="cbPanelAuto" class="px-4 pb-4 pt-1 border-t border-[#f5f5f5] space-y-3.5 list-none m-0">
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">1</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Klik <strong>Buka Aplikasi SeaBank</strong> dan log in ke akun SeaBank</div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">2</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Masuk ke halaman Transfer Virtual Account untuk memeriksa Virtual Account Number <span class="whitespace-nowrap">781 081585931016</span></div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">3</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Pastikan <strong>jumlah</strong> pembayaran sudah benar dan klik <strong>Selanjutnya</strong></div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">4</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Periksa semua informasi yang ada di layar sudah benar, kemudian klik <strong>Konfirmasi</strong> dan masukkan <strong>PIN</strong></div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">5</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Transaksi akan diproses di aplikasi SeaBank. Setelah transaksi berhasil, klik <strong>Selesai</strong> untuk kembali ke aplikasi Bloomify</div>
                </li>
            </ol>
        </div>

        <div class="bg-white border-t border-[#eeeeee]">
            <button type="button" onclick="toggleCheckoutBtAccordion('manual')" class="w-full px-4 py-3.5 flex items-center justify-between text-[14px] font-medium text-[#222222] text-left">
                <span>Transfer Bank (Buka App SeaBank Secara Manual)</span>
                <svg id="cbChevronManual" class="text-[#757575] transition-transform duration-200" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </button>
            <ol id="cbPanelManual" class="hidden px-4 pb-4 pt-1 border-t border-[#f5f5f5] space-y-3.5 list-none m-0">
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">1</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Buka aplikasi SeaBank atau m-Banking bank lain di perangkat Anda</div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">2</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Pilih menu <strong>Transfer</strong> lalu pilih <strong>Bank Tujuan: SeaBank</strong></div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">3</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Masukkan Nomor Rekening tujuan dan nominal yang sesuai</div>
                </li>
                <li class="flex items-start gap-3">
                    <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">4</span>
                    <div class="text-[13.5px] leading-relaxed text-[#555555]">Periksa detail transaksi, lalu konfirmasi dengan PIN Anda</div>
                </li>
            </ol>
        </div>

        <div class="bg-white px-4 py-3 border-t border-[#eeeeee] sticky bottom-0 mt-auto">
            <button type="button" id="cbCtaBtn" onclick="simulateCheckoutBankPayment()" class="w-full bg-[#ee4d2d] hover:bg-[#d73f22] text-white font-medium text-[15px] py-3 rounded-[4px] transition-colors">
                Buka Aplikasi SeaBank
            </button>
        </div>
    </div>
</div>

{{-- Dummy Simulasi Sedang Melakukan Pembayaran --}}
<div id="cbDummyPayOverlay" class="fixed inset-0 z-[60] hidden bg-black/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl p-6 max-w-xs w-full text-center space-y-3 shadow-2xl">
        <div id="cbDummySpinner" class="w-12 h-12 mx-auto rounded-full border-4 border-[#ffe2dc] border-t-[#ee4d2d] animate-spin"></div>
        <div id="cbDummyCheck" class="hidden w-12 h-12 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl font-bold">✓</div>
        <h3 id="cbDummyTitle" class="text-base font-semibold text-[#222222] m-0">Membuka Aplikasi Bank...</h3>
        <p id="cbDummyDesc" class="text-xs text-[#666666] m-0">Mohon tunggu, sedang menghubungkan ke aplikasi pembayaran Anda.</p>
    </div>
</div>

{{-- Modal Pembayaran QRIS --}}
<div id="checkoutQrisModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-0 sm:p-4">
    <div class="w-full max-w-[440px] h-full sm:h-auto sm:max-h-[92vh] bg-[#f5f5f5] sm:rounded-2xl overflow-y-auto flex flex-col relative shadow-2xl font-sans text-[#222222]">
        <div class="flex items-center gap-3 bg-white px-4 py-3.5 border-b border-[#eeeeee] sticky top-0 z-10">
            <button type="button" onclick="closeCheckoutQrisModal()" class="p-1 text-[#222222] hover:opacity-70" aria-label="Kembali">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
            </button>
            <h2 class="text-[18px] font-medium text-[#222222] m-0">Pembayaran</h2>
        </div>

        <div class="bg-white px-4 py-3.5 flex items-center justify-between border-b border-[#f0f0f0]">
            <span class="text-[14px] text-[#333333]">Total Pembayaran</span>
            <span id="cqModalAmount" class="text-[15px] font-semibold text-[#ee4d2d]">Rp0</span>
        </div>

        <div class="bg-white px-4 py-3.5 flex items-start justify-between">
            <span class="text-[14px] text-[#333333]">Bayar Dalam</span>
            <div class="text-right">
                <div id="cqModalCountdown" class="text-[14px] font-medium text-[#ee4d2d] mb-1">23 : 59 : 56</div>
                <div class="text-[13px] text-[#757575]">Jatuh tempo 24 jam setelah checkout</div>
            </div>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        {{-- QRIS Code Card --}}
        <div class="bg-white px-4 py-5 flex flex-col items-center text-center">
            <div class="flex items-center gap-1.5 mb-3">
                <span class="font-black text-base tracking-tight text-[#222222]">QRIS</span>
                <span class="text-[10px] leading-tight text-left text-[#555555] font-medium">QR Code Standar<br>Pembayaran Nasional</span>
            </div>

            <div class="p-2 bg-white border border-[#eeeeee] rounded-lg mb-3">
                <svg width="200" height="200" viewBox="0 0 21 21" shape-rendering="crispEdges" xmlns="http://www.w3.org/2000/svg">
                    <rect width="21" height="21" fill="#ffffff"/>
                    <path d="M1,1 h7 v7 h-7 z M2,2 v5 h5 v-5 z M3,3 h3 v3 h-3 z M13,1 h7 v7 h-7 z M14,2 v5 h5 v-5 z M15,3 h3 v3 h-3 z M1,13 h7 v7 h-7 z M2,14 v5 h5 v-5 z M3,15 h3 v3 h-3 z M9,2 h1 v2 h-1 z M11,1 h1 v3 h-1 z M9,5 h2 v1 h-2 z M10,7 h2 v2 h-2 z M1,9 h2 v1 h-2 z M4,9 h2 v2 h-2 z M7,9 h2 v1 h-2 z M9,10 h3 v1 h-3 z M13,9 h2 v2 h-2 z M16,9 h2 v1 h-2 z M19,9 h1 v3 h-1 z M9,12 h1 v2 h-1 z M11,13 h2 v1 h-2 z M14,12 h2 v2 h-2 z M17,13 h2 v2 h-2 z M9,15 h2 v2 h-2 z M12,15 h1 v3 h-1 z M14,16 h2 v2 h-2 z M17,16 h3 v1 h-3 z M9,18 h3 v2 h-3 z M13,19 h2 v1 h-2 z M16,18 h2 v2 h-2 z M19,18 h1 v2 h-1 z" fill="#111111"/>
                </svg>
            </div>

            <div class="text-[13px] text-[#757575]">NMID: ID2025444802321</div>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        {{-- Menerima Berbagai Pembayaran QR --}}
        <div class="bg-white px-4 py-3.5">
            <div class="text-[14px] font-medium text-[#222222] mb-3">Menerima Berbagai Pembayaran QR</div>
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                <span class="px-2 py-1 rounded bg-[#eef6ff] text-[#008ceb]">DANA</span>
                <span class="px-2 py-1 rounded bg-[#e8f8f5] text-[#00aa13]">gopay</span>
                <span class="px-2 py-1 rounded bg-[#eef3ff] text-[#005baa]">BCA</span>
                <span class="px-2 py-1 rounded bg-[#fff2ee] text-[#ee4d2d]">ShopeePay</span>
                <span class="px-2 py-1 rounded bg-[#fff4ec] text-[#ff6600]">SeaBank</span>
                <span class="px-2 py-1 rounded bg-[#eef4ff] text-[#00529c]">BRI</span>
                <span class="px-2 py-1 rounded bg-[#eef4ff] text-[#003d79]">mandiri</span>
                <span class="px-2 py-1 rounded bg-[#fff3ed] text-[#f15a23]">BNI</span>
                <span class="text-[#757575] font-normal">+ lainnya</span>
            </div>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        {{-- Petunjuk Pembayaran QRIS --}}
        <div class="bg-white px-4 py-3.5">
            <div class="text-[14px] font-medium text-[#222222] mb-3">Petunjuk Pembayaran QRIS</div>
            <div class="flex items-start gap-3">
                <span class="w-5 h-5 rounded-full bg-[#d9d9d9] text-white text-[11px] font-semibold flex items-center justify-center shrink-0 mt-0.5">1</span>
                <p class="text-[13px] leading-relaxed text-[#666666] m-0">
                    Simpan atau screenshot Kode QR, yang berlaku selama 20 menit. Kamu bisa muat ulang untuk dapatkan kode baru.
                </p>
            </div>
        </div>

        <div class="bg-white px-4 py-3 border-t border-[#eeeeee] sticky bottom-0 mt-auto">
            <button type="button" id="cqSaveBtn" onclick="saveCheckoutQrisCode()" class="w-full bg-[#ee4d2d] hover:bg-[#d73f22] text-white font-medium text-[15px] py-3 rounded-[4px] transition-colors">
                Simpan Kode QR
            </button>
        </div>
    </div>
</div>

<script>
const CB_BANKS = {
    SeaBank: { code: 'S', bg: 'linear-gradient(135deg, #ff7a18 0%, #ee4d2d 100%)', va: '781 0815 8593 1016', app: 'SeaBank' },
    BCA:     { code: 'BCA', bg: '#005baa', va: '8808 0815 8593 1016', app: 'myBCA / BCA mobile' },
    Mandiri: { code: 'MDR', bg: '#003d79', va: '8950 8081 5859 3101', app: 'Livin\' by Mandiri' },
    BRI:     { code: 'BRI', bg: '#00529c', va: '1234 0815 8593 1016', app: 'BRImo' },
    BNI:     { code: 'BNI', bg: '#f15a23', va: '8810 0815 8593 1016', app: 'BNI Mobile Banking' },
};

function selectCheckoutBank(bank) {
    const info = CB_BANKS[bank] || CB_BANKS.SeaBank;
    const logo = document.getElementById('cbBankLogo');
    logo.textContent = info.code;
    logo.style.background = info.bg;
    document.getElementById('cbBankName').textContent = bank;
    document.getElementById('cbModalAccountNumber').textContent = info.va;
    document.getElementById('cbBankNote').textContent = `Menerima transfer dari semua bank. Pastikan memilih ${bank} sebagai bank tujuan.`;
    document.getElementById('cbCtaBtn').textContent = `Buka Aplikasi ${info.app}`;

    document.querySelectorAll('.cb-bank-pill').forEach(btn => {
        const active = btn.dataset.bank === bank;
        btn.className = active
            ? 'cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#ee4d2d] bg-[#fff5f2] text-[#ee4d2d]'
            : 'cb-bank-pill px-3 py-1 rounded-full text-xs font-medium border border-[#e5e5e5] bg-white text-[#555555]';
    });
}
let cbCountdownInterval = null;
let cbSecondsLeft = 23 * 3600 + 59 * 60 + 56;

function formatCbCountdown(secs) {
    const h = Math.floor(secs / 3600);
    const m = Math.floor((secs % 3600) / 60);
    const s = secs % 60;
    return `${h} jam ${m} menit ${s} detik`;
}

function openCheckoutBankModal() {
    const totalText = document.getElementById('summary-total').textContent.replace('Rp ', 'Rp');
    document.getElementById('cbModalAmount').textContent = totalText;

    cbSecondsLeft = 23 * 3600 + 59 * 60 + 56;
    document.getElementById('cbModalCountdown').textContent = formatCbCountdown(cbSecondsLeft);
    if (cbCountdownInterval) clearInterval(cbCountdownInterval);
    cbCountdownInterval = setInterval(() => {
        if (cbSecondsLeft > 0) {
            cbSecondsLeft--;
            document.getElementById('cbModalCountdown').textContent = formatCbCountdown(cbSecondsLeft);
        }
    }, 1000);

    document.getElementById('checkoutBankModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeCheckoutBankModal() {
    document.getElementById('checkoutBankModal').classList.add('hidden');
    document.body.style.overflow = '';
    if (cbCountdownInterval) clearInterval(cbCountdownInterval);
}

function copyCheckoutBankAccount() {
    const acc = document.getElementById('cbModalAccountNumber').textContent.replace(/\s+/g, '');
    navigator.clipboard.writeText(acc).then(() => {
        const btn = document.getElementById('cbCopyBtn');
        btn.textContent = 'Tersalin';
        setTimeout(() => { btn.textContent = 'Salin'; }, 2000);
    });
}

function toggleCheckoutBtAccordion(which) {
    const panelAuto = document.getElementById('cbPanelAuto');
    const panelManual = document.getElementById('cbPanelManual');
    const chevAuto = document.getElementById('cbChevronAuto');
    const chevManual = document.getElementById('cbChevronManual');

    if (which === 'auto') {
        const isHidden = panelAuto.classList.contains('hidden');
        panelAuto.classList.toggle('hidden', !isHidden);
        chevAuto.classList.toggle('rotate-180', isHidden);
        panelManual.classList.add('hidden');
        chevManual.classList.remove('rotate-180');
    } else {
        const isHidden = panelManual.classList.contains('hidden');
        panelManual.classList.toggle('hidden', !isHidden);
        chevManual.classList.toggle('rotate-180', isHidden);
        panelAuto.classList.add('hidden');
        chevAuto.classList.remove('rotate-180');
    }
}

function simulateCheckoutBankPayment() {
    const bankName = document.getElementById('cbBankName').textContent;
    const overlay = document.getElementById('cbDummyPayOverlay');
    const spinner = document.getElementById('cbDummySpinner');
    const check = document.getElementById('cbDummyCheck');
    const title = document.getElementById('cbDummyTitle');
    const desc = document.getElementById('cbDummyDesc');

    spinner.classList.remove('hidden');
    check.classList.add('hidden');
    title.textContent = `Membuka Aplikasi ${bankName}...`;
    desc.textContent = 'Mohon tunggu, sedang memproses pembayaran Anda...';
    overlay.classList.remove('hidden');

    setTimeout(() => {
        spinner.classList.add('hidden');
        check.classList.remove('hidden');
        title.textContent = 'Simulasi Pembayaran Siap!';
        desc.textContent = 'Silakan klik "Buat Pesanan Sekarang" untuk menyelesaikan pesanan.';
        setTimeout(() => {
            overlay.classList.add('hidden');
            closeCheckoutBankModal();
        }, 1200);
    }, 1500);
}

let cqCountdownInterval = null;
let cqSecondsLeft = 23 * 3600 + 59 * 60 + 56;

function openCheckoutQrisModal() {
    const totalText = document.getElementById('summary-total').textContent.replace('Rp ', 'Rp');
    document.getElementById('cqModalAmount').textContent = totalText;

    cqSecondsLeft = 23 * 3600 + 59 * 60 + 56;
    const fmt = (s) => `${String(Math.floor(s/3600)).padStart(2,'0')} : ${String(Math.floor((s%3600)/60)).padStart(2,'0')} : ${String(s%60).padStart(2,'0')}`;
    document.getElementById('cqModalCountdown').textContent = fmt(cqSecondsLeft);
    if (cqCountdownInterval) clearInterval(cqCountdownInterval);
    cqCountdownInterval = setInterval(() => {
        if (cqSecondsLeft > 0) {
            cqSecondsLeft--;
            document.getElementById('cqModalCountdown').textContent = fmt(cqSecondsLeft);
        }
    }, 1000);

    document.getElementById('checkoutQrisModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeCheckoutQrisModal() {
    document.getElementById('checkoutQrisModal').classList.add('hidden');
    document.body.style.overflow = '';
    if (cqCountdownInterval) clearInterval(cqCountdownInterval);
}

function saveCheckoutQrisCode() {
    const btn = document.getElementById('cqSaveBtn');
    btn.textContent = 'Kode QR Tersimpan ✓';
    setTimeout(() => {
        btn.textContent = 'Simpan Kode QR';
        closeCheckoutQrisModal();
    }, 1000);
}
</script>
@endsection
