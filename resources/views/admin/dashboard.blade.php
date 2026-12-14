@extends('layouts.app')

@section('title', 'Dashboard Admin — Bloomify')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-serif-luxury text-3xl font-bold text-[#4A1942]">Dashboard Admin &amp; Analitik</h1>
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['hari' => 'Hari Ini', 'minggu' => 'Minggu Ini', 'bulan' => 'Bulan Ini', 'tahun' => 'Tahun Ini'] as $key => $label)
                <a href="{{ route('admin.dashboard', ['period' => $key]) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold {{ $period === $key ? 'btn-mauve' : 'bg-white/80 border border-pink-200 text-[#4A1942]' }}">
                    {{ $label }}
                </a>
            @endforeach
            <a href="{{ route('admin.export', ['period' => $period]) }}"
               class="px-4 py-1.5 rounded-full bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                📥 Export Excel (.csv)
            </a>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card-pastel rounded-3xl p-6">
            <p class="text-xs uppercase tracking-wider text-[#6D3B63] font-semibold">Total Pendapatan ({{ ucfirst($period) }})</p>
            <p class="font-serif-luxury text-3xl font-bold text-[#4A1942] mt-2">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="card-pastel rounded-3xl p-6">
            <p class="text-xs uppercase tracking-wider text-[#6D3B63] font-semibold">Sisa Saldo Tersedia</p>
            <p class="font-serif-luxury text-3xl font-bold text-emerald-700 mt-2">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</p>
        </div>
        <div class="card-pastel rounded-3xl p-6">
            <p class="text-xs uppercase tracking-wider text-[#6D3B63] font-semibold">Total Pesanan ({{ ucfirst($period) }})</p>
            <p class="font-serif-luxury text-3xl font-bold text-[#4A1942] mt-2">{{ $totalOrders }} Pesanan</p>
        </div>
        <div class="card-pastel rounded-3xl p-6">
            <p class="text-xs uppercase tracking-wider text-[#6D3B63] font-semibold">Total Produk Aktif</p>
            <p class="font-serif-luxury text-3xl font-bold text-[#4A1942] mt-2">{{ $totalProducts }} Buket</p>
        </div>
    </div>

    {{-- Tarik Saldo Pendapatan --}}
    <div class="card-pastel rounded-3xl p-6 space-y-4">
        <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">💸 Tarik Saldo Pendapatan</h2>
        <form action="{{ route('admin.withdraw') }}" method="POST" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="amount" placeholder="Jumlah (cth: 410000)" required
                   class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <select name="bank_name" required class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
                <option value="">Pilih Bank / E-Wallet...</option>
                <option value="BCA">Bank BCA</option>
                <option value="Mandiri">Bank Mandiri</option>
                <option value="BNI">Bank BNI</option>
                <option value="BRI">Bank BRI</option>
                <option value="GoPay / OVO">GoPay / OVO</option>
            </select>
            <input type="text" name="account_number" placeholder="No. Rekening / No. HP" required
                   class="px-4 py-2 rounded-xl bg-white/80 border border-pink-200 text-sm">
            <button type="submit" class="btn-mauve py-2 text-sm font-semibold">Tarik Saldo</button>
        </form>
    </div>

    <div class="card-pastel rounded-3xl p-6 space-y-4">
        <h2 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Seluruh Data Penjualan &amp; Proses Pesanan</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="border-b border-pink-200 text-[#6D3B63]">
                        <th class="py-2">No. Pesanan</th>
                        <th class="py-2">Pembeli &amp; Produk</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Pembayaran</th>
                        <th class="py-2">Proses / Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allOrders as $order)
                        <tr class="border-b border-pink-100">
                            <td class="py-3 font-semibold align-top">{{ $order->order_number }}</td>
                            <td class="py-3 align-top">
                                <p class="font-semibold">{{ $order->recipient_name }} <span class="text-xs font-normal text-[#6D3B63]">(Akun: {{ $order->buyer->name ?? '-' }})</span></p>
                                <ul class="text-xs text-[#6D3B63] mt-0.5">
                                    @foreach($order->items as $item)
                                        <li>• {{ $item->product->name ?? 'Buket' }} ({{ $item->quantity }}x) — {{ $item->wrapping_color }}, {{ $item->bouquet_type }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-3 align-top">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="py-3 align-top">{{ $order->payment_method }} ({{ $order->payment_status }})</td>
                            <td class="py-3 align-top">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/80 border border-pink-200">
                                    {{ $order->status }}
                                </span>
                                @if($order->courier)
                                    <p class="text-[11px] text-[#6D3B63] mt-1">Kurir: {{ $order->courier->name }}</p>
                                @endif
                                @if($order->delivery_proof)
                                    <a href="{{ asset($order->delivery_proof) }}" target="_blank" class="inline-block mt-1 text-[11px] font-semibold text-[#9D5C8E] underline">
                                        📷 Lihat Bukti Terima ↗
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tambah Akun Kurir Baru -->
    <div class="mt-8 bg-white/80 backdrop-blur border border-pink-200 rounded-2xl p-6 shadow-sm">
        <h2 class="text-lg font-bold text-[#6D3B63] mb-1">Tambah Akun Kurir Baru</h2>
        <p class="text-xs text-gray-500 mb-4">Buat akun untuk kurir atau karyawan toko yang baru bergabung agar bisa langsung login.</p>
        <form action="{{ route('admin.couriers.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-[#6D3B63] mb-1">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Contoh: Budi Santoso" class="w-full rounded-xl border border-pink-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#6D3B63] mb-1">Email</label>
                <input type="email" name="email" required placeholder="kurir.baru@bloomify.id" class="w-full rounded-xl border border-pink-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#6D3B63] mb-1">Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full rounded-xl border border-pink-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#6D3B63] mb-1">No. HP / WhatsApp</label>
                <input type="text" name="phone" required placeholder="081234567890" class="w-full rounded-xl border border-pink-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-[#6D3B63] mb-1">Alamat (Opsional)</label>
                <input type="text" name="address" placeholder="Pool Kurir Bloomify" class="w-full rounded-xl border border-pink-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#6D3B63] hover:bg-[#572d4f] text-white text-sm font-semibold transition">
                    + Buat Akun Kurir
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
