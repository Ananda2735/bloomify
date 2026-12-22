@extends('layouts.app')

@section('title', 'Bloomify — Luxury Pastel Florist')

@section('content')
<section id="tentang" class="relative overflow-hidden bg-gradient-to-br from-[#FCEEF2] via-[#FDF7F9] to-[#F9E3EC]">
    <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-pink-200/35 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-16 w-96 h-96 rounded-full bg-rose-200/35 blur-3xl"></div>
    <div class="relative max-w-7xl mx-auto px-4 pt-12 pb-14 sm:pt-16 sm:pb-20 grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <div class="lg:col-span-5 space-y-5">
            <span class="inline-block px-3.5 py-1 rounded-full bg-white/80 border border-pink-200/80 text-[#A84C7A] text-[11px] font-semibold tracking-widest uppercase shadow-sm">
                🌸 Fresh &amp; Pastel Floral Artistry
            </span>
            <h1 class="font-serif-luxury text-3xl sm:text-[42px] font-bold leading-[1.15] tracking-tight text-[#5B2C44]">
                Rangkaian Bunga Pastel yang <span class="italic text-[#B55B82]">Elegan &amp; Glamor</span>
            </h1>
            <p class="text-[#7A4D63] text-sm sm:text-base leading-relaxed">
                Bloomify menghadirkan buket bunga premium bernuansa pastel pink dan lavender untuk setiap momen berharga Anda. Dirangkai oleh florist profesional dengan bunga impor pilihan.
            </p>
            <div class="flex flex-wrap gap-3 pt-1">
                <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full bg-[#6E8B6B] hover:bg-[#5E7A5B] text-white text-sm font-semibold shadow-md transition">
                    Masuk untuk Lihat Katalog
                </a>
                <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full border border-pink-300/90 bg-white/85 text-[#5B2C44] text-sm font-semibold hover:bg-pink-50 transition">
                    Buat Akun Pembeli
                </a>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 pt-2 text-xs text-[#7A4D63]">
                <span>✓ Same-day Delivery</span>
                <span>•</span>
                <span>✓ 100% Handcrafted</span>
                <span>•</span>
                <span>✓ Bunga Segar Pilihan</span>
            </div>
        </div>
        <div class="lg:col-span-7">
            <img src="{{ asset('images/benner.jpeg') }}"
                 alt="Bloomify Signature Bouquet"
                 class="w-full h-auto rounded-2xl shadow-xl shadow-pink-200/60">
        </div>
    </div>
</section>

<div class="bg-[#FBF0F4] border-y border-pink-100/90">
    <div class="max-w-7xl mx-auto px-4 py-3.5 grid grid-cols-2 sm:grid-cols-4 gap-4 text-center text-xs font-medium text-[#6B4458]">
        <div class="flex items-center justify-center gap-2"><span>🌸</span><span>Fresh Stems Daily</span></div>
        <div class="flex items-center justify-center gap-2"><span>✨</span><span>Custom Desain Buket</span></div>
        <div class="flex items-center justify-center gap-2"><span>🚚</span><span>Same-Day Delivery</span></div>
        <div class="flex items-center justify-center gap-2"><span>🎀</span><span>Artisanal Wrapping</span></div>
    </div>
</div>

<section id="tim" class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#4A1942]">Tim Kreatif Bloomify</h2>
        <p class="text-[#6D3B63] mt-3">Para perangkai bunga dan kurator estetika di balik setiap buket mewah kami.</p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
         <div class="card-pastel rounded-3xl p-6 text-center shadow-sm hover:shadow-lg transition">
        <img src="images/tasya.jpeg"
         alt="Ananda Tasya" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-white shadow-md mb-4">
        <h3 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Ananda Tasya</h3>
        <p class="text-xs uppercase tracking-wider text-[#9D5C8E] font-semibold mt-1">Head Team Backend Developer & UI Design</p>
        <p class="text-sm text-[#6D3B63] mt-3">Mengelola logika server, database pesanan, dan keamanan sistem agar setiap transaksi buket berjalan mulus.</p>
    </div>
        <div class="card-pastel rounded-3xl p-6 text-center shadow-sm hover:shadow-lg transition">
        <img src="images/jara.jpg"
         alt="Zahra Zaskia Aulia Putri" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-white shadow-md mb-4">
        <h3 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Zahra Zaskia Aulia Putri</h3>
        <p class="text-xs uppercase tracking-wider text-[#9D5C8E] font-semibold mt-1">Backend Developer & UI Design</p>
        <p class="text-sm text-[#6D3B63] mt-3">Merancang antarmuka pengguna yang rapi sekaligus mengelola arsitektur database, API, dan logika sistem di balik layar.</p>
    </div>
    <div class="card-pastel rounded-3xl p-6 text-center shadow-sm hover:shadow-lg transition">
        <img src="images/alifa.jpeg"
         alt="Alifa Fazilatun Nisa" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-white shadow-md mb-4">
        <h3 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Alifa Fazilatun Nisa</h3>
        <p class="text-xs uppercase tracking-wider text-[#9D5C8E] font-semibold mt-1">Backend & Frontend Developer </p>
        <p class="text-sm text-[#6D3B63] mt-3">Menghubungkan antarmuka pengguna dengan logika server, API, dan database untuk menghadirkan aplikasi web yang cepat dan andal.</p>
    </div>
     <div class="card-pastel rounded-3xl p-6 text-center shadow-sm hover:shadow-lg transition">
        <img src="images/rahma.jpeg"
         alt="Rahma Heriva Dwi Lestari" class="w-28 h-28 mx-auto rounded-full object-cover border-4 border-white shadow-md mb-4">
        <h3 class="font-serif-luxury text-xl font-bold text-[#4A1942]">Rahma Hervina Dwi Lestari</h3>
        <p class="text-xs uppercase tracking-wider text-[#9D5C8E] font-semibold mt-1">Dokumentasi & Presentasi</p>
        <p class="text-sm text-[#6D3B63] mt-3">Merancang tampilan slide presentasi yang jelas, ringkas, dan menarik untuk kebutuhan demo atau pemaparan tim.</p>
    </div>
    </div>
</section>

<section id="lokasi" class="max-w-7xl mx-auto px-4 py-16">
    <div class="card-pastel rounded-3xl p-8 sm:p-12 shadow-lg grid md:grid-cols-2 gap-8 items-center">
        <div class="space-y-4">
            <h2 class="font-serif-luxury text-3xl font-bold text-[#4A1942]">Lokasi Butik Bloomify</h2>
            <p class="text-[#6D3B63]">
                Kunjungi butik kami untuk melihat langsung koleksi bunga segar atau konsultasi buket custom.
            </p>
            <div class="space-y-2 text-sm text-[#4A1942]">
                <p>📍 <strong>Alamat:</strong> Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan</p>
                <p>🕒 <strong>Jam Operasional:</strong> Setiap Hari, 08.00 – 21.00 WIB</p>
                <p>📞 <strong>Telepon:</strong> 0812-3456-7890</p>
            </div>
            <div class="pt-2">
                <a href="https://www.google.com/maps/search/?api=1&query=-6.229728,106.809545" target="_blank"
                   class="btn-mauve inline-block px-6 py-2.5 text-sm font-semibold">
                    Buka di Google Maps ↗
                </a>
            </div>
        </div>
        <div class="rounded-2xl overflow-hidden border border-white shadow-inner bg-white/60 h-64">
            <img src="{{ asset('images/butik-senopati.jpg') }}"
                 alt="Butik Bloomify Senopati, Jakarta Selatan"
                 class="w-full h-full object-cover">
        </div>
    </div>
</section>
@endsection
