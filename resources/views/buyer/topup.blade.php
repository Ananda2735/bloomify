@extends('layouts.app')

@section('title', 'Top Up Saldo — Bloomify')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10 space-y-6">
    <div class="card-pastel rounded-3xl p-6 flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wider text-[#6D3B63] font-semibold">Saldo Dompet Anda Saat Ini</p>
            <p class="font-serif-luxury text-3xl font-bold text-[#4A1942] mt-1">
                Rp {{ number_format(auth()->user()->saldo, 0, ',', '.') }}
            </p>
        </div>
        <span class="text-4xl">💳</span>
    </div>

    <div class="card-pastel rounded-3xl p-8 space-y-5 shadow-lg">
        <h1 class="font-serif-luxury text-2xl font-bold text-[#4A1942]">Isi Saldo (Top Up)</h1>

        <form action="{{ route('buyer.topup.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-2">Pilih Nominal Cepat</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach([50000, 100000, 250000, 500000] as $nom)
                        <button type="button" onclick="document.getElementById('topup-amount').value = '{{ $nom }}'"
                                class="py-2 rounded-xl bg-white/80 border border-pink-200 text-xs font-semibold hover:bg-pink-50">
                            Rp {{ number_format($nom, 0, ',', '.') }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Nominal Top Up (Minimal Rp 10.000)</label>
                <input type="text" id="topup-amount" name="amount" placeholder="Contoh: 100000" required
                       class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Metode Top Up</label>
                <select id="topup-method" name="method" onchange="updateTopupCode()" class="w-full px-4 py-2.5 rounded-xl bg-white/80 border border-pink-200 text-sm">
                    <option value="Alfamart">Alfamart (Bayar di Kasir)</option>
                    <option value="Indomaret">Indomaret (Bayar di Kasir)</option>
                    <option value="Transfer Bank">Transfer Bank (Virtual Account)</option>
                    <option value="E-Wallet">E-Wallet (QRIS / GoPay / OVO)</option>
                </select>
            </div>

            <div class="p-4 rounded-2xl bg-white/80 border border-pink-200 text-xs space-y-1">
                <p id="topup-code-title" class="font-bold text-[#4A1942]">Kode Pembayaran Alfamart:</p>
                <p id="topup-code-val" class="font-mono text-base font-bold text-[#9D5C8E] tracking-wider">ALFA-BLM-882910</p>
                <p id="topup-code-desc" class="text-[#6D3B63]">Tunjukkan kode ini ke kasir Alfamart terdekat, lalu klik Konfirmasi Top Up.</p>
            </div>

            <button type="submit" class="btn-mauve w-full py-3 font-semibold shadow-md">
                Konfirmasi Top Up Saldo
            </button>
        </form>
    </div>
</div>

<script>
function updateTopupCode() {
    const method = document.getElementById('topup-method').value;
    const title = document.getElementById('topup-code-title');
    const val = document.getElementById('topup-code-val');
    const desc = document.getElementById('topup-code-desc');

    if (method === 'Alfamart') {
        title.textContent = 'Kode Pembayaran Alfamart:';
        val.textContent = 'ALFA-BLM-882910';
        desc.textContent = 'Tunjukkan kode ini ke kasir Alfamart terdekat, lalu klik Konfirmasi Top Up.';
    } else if (method === 'Indomaret') {
        title.textContent = 'Kode Pembayaran Indomaret:';
        val.textContent = 'IDM-BLM-774120';
        desc.textContent = 'Tunjukkan kode ini ke kasir Indomaret terdekat, lalu klik Konfirmasi Top Up.';
    } else if (method === 'Transfer Bank') {
        title.textContent = 'Nomor Virtual Account:';
        val.textContent = '8808 0812 3456 7890';
        desc.textContent = 'Transfer ke VA BCA/Mandiri/BNI a.n. Bloomify, lalu klik Konfirmasi Top Up.';
    } else {
        title.textContent = 'Kode Pembayaran E-Wallet / QRIS:';
        val.textContent = 'BLM-QRIS-882910';
        desc.textContent = 'Scan / bayar via GoPay, OVO, atau DANA, lalu klik Konfirmasi Top Up.';
    }
}
</script>
@endsection
