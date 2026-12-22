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
                        @if($order->payment_method === 'Transfer Bank')
                            <button type="button"
                                    onclick="openBankTransferModal('{{ $order->id }}', '{{ number_format($order->total_amount, 0, ',', '.') }}', '{{ route('buyer.orders.pay', $order) }}', '{{ $order->created_at->copy()->addHours(24)->format('d M Y, H:i') }}')"
                                    class="btn-mauve px-4 py-1.5 text-xs font-semibold">
                                💳 Bayar / Konfirmasi Transfer
                            </button>
                        @else
                            <form action="{{ route('buyer.orders.pay', $order) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-mauve px-4 py-1.5 text-xs font-semibold">
                                    💳 Konfirmasi Sudah Bayar
                                </button>
                            </form>
                        @endif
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

                    @php
                        $canDownloadInvoice = $order->payment_method === 'COD'
                            ? ($order->status === 'Selesai')
                            : ($order->payment_status === 'lunas' || $order->status !== 'Menunggu Pembayaran');
                        $invoicePayload = [
                            'orderNumber' => $order->order_number,
                            'date' => $order->created_at->format('d M Y, H:i'),
                            'paymentMethod' => $order->payment_method,
                            'status' => $order->status,
                            'total' => 'Rp ' . number_format($order->total_amount, 0, ',', '.'),
                            'items' => $order->items->map(function ($i) {
                                return [
                                    'name' => $i->product->name ?? 'Produk',
                                    'qty' => $i->quantity,
                                    'wrapping' => $i->wrapping_color,
                                    'type' => $i->bouquet_type,
                                    'subtotal' => 'Rp ' . number_format($i->price * $i->quantity, 0, ',', '.'),
                                ];
                            })->values()->all(),
                        ];
                    @endphp
                    @if($canDownloadInvoice)
                        <button type="button"
                                onclick='openInvoiceModal(@json($invoicePayload))'
                                class="px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold hover:bg-emerald-200">
                            📄 Unduh Invoice
                        </button>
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

{{-- Modal Pembayaran Transfer Bank (Shopee-style SeaBank) --}}
<div id="bankTransferModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-0 sm:p-4">
    <div class="w-full max-w-[440px] h-full sm:h-auto sm:max-h-[92vh] bg-[#f5f5f5] sm:rounded-2xl overflow-y-auto flex flex-col relative shadow-2xl font-sans text-[#222222]">
        {{-- Header --}}
        <div class="flex items-center gap-3 bg-white px-4 py-3.5 border-b border-[#eeeeee] sticky top-0 z-10">
            <button type="button" onclick="closeBankTransferModal()" class="p-1 text-[#222222] hover:opacity-70" aria-label="Kembali">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6" />
                </svg>
            </button>
            <h2 class="text-[18px] font-medium text-[#222222] m-0">Pembayaran</h2>
        </div>

        {{-- Total Pembayaran --}}
        <div class="bg-white px-4 py-3.5 flex items-center justify-between border-b border-[#f0f0f0]">
            <span class="text-[14px] text-[#333333]">Total Pembayaran</span>
            <span id="btModalAmount" class="text-[15px] font-semibold text-[#ee4d2d]">Rp0</span>
        </div>

        {{-- Bayar Dalam --}}
        <div class="bg-white px-4 py-3.5 flex items-start justify-between">
            <span class="text-[14px] text-[#333333]">Bayar Dalam</span>
            <div class="text-right">
                <div id="btModalCountdown" class="text-[14px] font-medium text-[#ee4d2d] mb-1">23 jam 59 menit 56 detik</div>
                <div id="btModalDueDate" class="text-[13px] text-[#757575]">Jatuh tempo -</div>
            </div>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        {{-- Bank Info & Rekening --}}
        <div class="bg-white px-4 pt-3 pb-4">
            <div class="flex items-center gap-3 pb-3 border-b border-[#f0f0f0]">
                <div class="w-7 h-7 rounded-full flex items-center justify-center text-white font-bold text-[15px] shadow-sm" style="background: linear-gradient(135deg, #ff7a18 0%, #ee4d2d 100%);">
                    S
                </div>
                <span class="text-[15px] font-medium text-[#222222]">SeaBank</span>
            </div>

            <div class="pl-10 pt-3.5 pb-3 border-b border-[#f0f0f0]">
                <div class="text-[13px] text-[#757575] mb-1.5">No. Rekening</div>
                <div class="flex items-center justify-between gap-3">
                    <span id="btModalAccountNumber" class="text-[20px] font-medium text-[#ee4d2d] tracking-wide">781 0815 8593 1016</span>
                    <button type="button" id="btCopyBtn" onclick="copyBankAccount()" class="text-[14px] font-medium text-[#009688] hover:opacity-80 px-1.5 py-1">
                        Salin
                    </button>
                </div>
            </div>

            <div class="pl-10 pt-3 pb-1.5 text-[13px] leading-relaxed text-[#009688]">
                Proses verifikasi kurang dari 10 menit setelah pembayaran berhasil
            </div>
            <p class="pl-10 pt-1 text-[13px] leading-relaxed text-[#757575] m-0">
                Menerima transfer dari semua bank. Pastikan memilih SeaBank sebagai bank tujuan.
            </p>
        </div>

        <div class="h-2.5 bg-[#f5f5f5]"></div>

        {{-- Accordion: Transfer Bank --}}
        <div class="bg-white">
            <button type="button" onclick="toggleBtAccordion('auto')" class="w-full px-4 py-3.5 flex items-center justify-between text-[14px] font-medium text-[#222222] text-left">
                <span>Transfer Bank</span>
                <svg id="btChevronAuto" class="text-[#757575] transition-transform duration-200 rotate-180" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </button>
            <ol id="btPanelAuto" class="px-4 pb-4 pt-1 border-t border-[#f5f5f5] space-y-3.5 list-none m-0">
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

        {{-- Accordion: Transfer Bank (Manual) --}}
        <div class="bg-white border-t border-[#eeeeee]">
            <button type="button" onclick="toggleBtAccordion('manual')" class="w-full px-4 py-3.5 flex items-center justify-between text-[14px] font-medium text-[#222222] text-left">
                <span>Transfer Bank (Buka App SeaBank Secara Manual)</span>
                <svg id="btChevronManual" class="text-[#757575] transition-transform duration-200" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </button>
            <ol id="btPanelManual" class="hidden px-4 pb-4 pt-1 border-t border-[#f5f5f5] space-y-3.5 list-none m-0">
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

        {{-- Bottom CTA --}}
        <div class="bg-white px-4 py-3 border-t border-[#eeeeee] sticky bottom-0 mt-auto">
            <form id="btPayForm" action="" method="POST">
                @csrf
                <button type="submit" class="w-full bg-[#ee4d2d] hover:bg-[#d73f22] text-white font-medium text-[15px] py-3 rounded-[4px] transition-colors">
                    Buka Aplikasi SeaBank & Konfirmasi Bayar
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    let btCountdownInterval = null;
    let btSecondsLeft = 23 * 3600 + 59 * 60 + 56;

    function formatBtCountdown(secs) {
        const h = Math.floor(secs / 3600);
        const m = Math.floor((secs % 3600) / 60);
        const s = secs % 60;
        return `${h} jam ${m} menit ${s} detik`;
    }

    function openBankTransferModal(orderId, formattedAmount, payActionUrl, dueDateText) {
        document.getElementById('btModalAmount').textContent = 'Rp' + formattedAmount;
        document.getElementById('btModalDueDate').textContent = 'Jatuh tempo ' + dueDateText;
        document.getElementById('btPayForm').action = payActionUrl;

        btSecondsLeft = 23 * 3600 + 59 * 60 + 56;
        document.getElementById('btModalCountdown').textContent = formatBtCountdown(btSecondsLeft);
        if (btCountdownInterval) clearInterval(btCountdownInterval);
        btCountdownInterval = setInterval(() => {
            if (btSecondsLeft > 0) {
                btSecondsLeft--;
                document.getElementById('btModalCountdown').textContent = formatBtCountdown(btSecondsLeft);
            }
        }, 1000);

        document.getElementById('bankTransferModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeBankTransferModal() {
        document.getElementById('bankTransferModal').classList.add('hidden');
        document.body.style.overflow = '';
        if (btCountdownInterval) clearInterval(btCountdownInterval);
    }

    function copyBankAccount() {
        const acc = document.getElementById('btModalAccountNumber').textContent.replace(/\s+/g, '');
        navigator.clipboard.writeText(acc).then(() => {
            const btn = document.getElementById('btCopyBtn');
            btn.textContent = 'Tersalin';
            setTimeout(() => { btn.textContent = 'Salin'; }, 2000);
        });
    }

    function toggleBtAccordion(which) {
        const panelAuto = document.getElementById('btPanelAuto');
        const panelManual = document.getElementById('btPanelManual');
        const chevAuto = document.getElementById('btChevronAuto');
        const chevManual = document.getElementById('btChevronManual');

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

    function openInvoiceModal(data) {
        document.getElementById('invOrderNumber').textContent = data.orderNumber;
        document.getElementById('invDate').textContent = data.date;
        document.getElementById('invPayment').textContent = data.paymentMethod + ' (LUNAS)';
        document.getElementById('invTotal').textContent = data.total;

        const tbody = document.getElementById('invItemsBody');
        tbody.innerHTML = '';
        data.items.forEach(item => {
            const tr = document.createElement('tr');
            tr.className = 'border-b border-gray-100';
            tr.innerHTML = `
                <td class="py-2 pr-2">
                    <div class="font-medium text-[#222222]">${item.name}</div>
                    <div class="text-[11px] text-gray-500">Wrapping: ${item.wrapping} | Tipe: ${item.type}</div>
                </td>
                <td class="py-2 text-center">${item.qty}x</td>
                <td class="py-2 text-right font-medium">${item.subtotal}</td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('invoiceModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeInvoiceModal() {
        document.getElementById('invoiceModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
</script>

{{-- Modal Invoice --}}
<div id="invoiceModal" class="fixed inset-0 z-50 hidden bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl text-sm text-[#222222]">
        <div class="flex items-center justify-between border-b border-gray-200 pb-3">
            <div>
                <h3 class="font-serif-luxury text-lg font-bold text-[#4A1942] m-0">INVOICE — Bloomify</h3>
                <p class="text-[11px] text-gray-500 m-0">Luxury Florist</p>
            </div>
            <button type="button" onclick="closeInvoiceModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold">✕</button>
        </div>

        <div class="space-y-1 text-xs">
            <div class="flex justify-between"><span class="text-gray-500">No. Pesanan:</span><span id="invOrderNumber" class="font-semibold"></span></div>
            <div class="flex justify-between"><span class="text-gray-500">Tanggal:</span><span id="invDate"></span></div>
            <div class="flex justify-between"><span class="text-gray-500">Pembayaran:</span><span id="invPayment" class="font-semibold text-emerald-700"></span></div>
        </div>

        <table class="w-full text-xs border-t border-gray-200">
            <thead>
                <tr class="border-b border-gray-200 text-gray-500">
                    <th class="py-2 text-left">Produk</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody id="invItemsBody"></tbody>
        </table>

        <div class="flex justify-between items-center pt-2 border-t border-gray-200 font-bold text-base text-[#4A1942]">
            <span>Total</span>
            <span id="invTotal"></span>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="button" onclick="window.print()" class="flex-1 bg-[#4A1942] text-white py-2.5 rounded-xl font-semibold text-xs hover:opacity-90">
                🖨️ Cetak / Simpan PDF
            </button>
            <button type="button" onclick="closeInvoiceModal()" class="px-4 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-semibold text-xs hover:bg-gray-200">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection
