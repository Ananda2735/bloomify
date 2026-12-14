<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bloomify — Luxury Pastel Florist')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(160deg, #FDF4F9 0%, #F5ECF9 50%, #FBF0F7 100%);
            color: #4A1942;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .font-serif-luxury {
            font-family: 'Playfair Display', serif;
        }
        .card-pastel {
            background: linear-gradient(135deg, rgba(252, 231, 243, 0.85) 0%, rgba(237, 233, 254, 0.85) 100%);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.75);
        }
        .btn-mauve {
            background: linear-gradient(135deg, #A2678A 0%, #7B4B7A 100%);
            color: #FFFFFF;
            border-radius: 9999px;
            transition: all 0.25s ease;
        }
        .btn-mauve:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -4px rgba(123, 75, 122, 0.45);
        }
    </style>
</head>
<body>
    <nav class="sticky top-0 z-50 backdrop-blur-md bg-[#FDF5F7]/90 border-b border-pink-100/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 group">
                <span class="w-9 h-9 rounded-full bg-gradient-to-br from-[#F4A7C5] to-[#C85A8E] flex items-center justify-center shadow-sm shadow-pink-200 group-hover:scale-105 transition">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2.5c1.6 0 2.7 1.6 2.3 3.2-.2.8-.7 1.5-1.3 2 .7-.2 1.6-.2 2.4.1 1.5.6 2.2 2.4 1.4 3.8-.5.8-1.3 1.3-2.1 1.5.8.5 1.4 1.2 1.7 2.1.5 1.5-.4 3.2-2 3.5-.9.2-1.8 0-2.4-.5 0 .9-.4 1.8-1.1 2.4-1.2 1.1-3.1.9-4.1-.4-.6-.7-.8-1.6-.6-2.5-.8.4-1.7.5-2.6.1-1.5-.6-2.2-2.4-1.4-3.8.5-.8 1.3-1.3 2.1-1.5-.8-.5-1.4-1.2-1.7-2.1-.5-1.5.4-3.2 2-3.5.9-.2 1.8 0 2.4.5 0-.9.4-1.8 1.1-2.4.5-.5 1.2-.8 1.9-.8Zm0 7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z"/>
                    </svg>
                </span>
                <div class="leading-none">
                    <span class="block font-serif-luxury text-xl font-bold tracking-tight text-[#4A1942]">Bloomify</span>
                    <span class="block text-[9px] font-semibold tracking-[0.22em] uppercase text-[#C85A8E] mt-0.5">Luxury Florist</span>
                </div>
            </a>

            <div class="flex items-center gap-4 text-sm font-medium">
                @auth
                    @if(auth()->user()->role === 'pembeli')
                        <a href="{{ route('buyer.catalog') }}" class="hover:text-[#9D5C8E]">Katalog</a>
                        <a href="{{ route('buyer.orders') }}" class="hover:text-[#9D5C8E]">Pesanan Saya</a>
                        <a href="{{ route('buyer.topup') }}" class="hover:text-[#9D5C8E]">Top Up Saldo</a>
                        <a href="{{ route('chat.index') }}" class="hover:text-[#9D5C8E]">Chat</a>
                        <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-xs">
                            <span>💳 Rp {{ number_format(auth()->user()->saldo, 0, ',', '.') }}</span>
                            <span class="text-pink-300">|</span>
                            <span>🪙 {{ number_format(auth()->user()->koin, 0, ',', '.') }} Koin</span>
                        </div>
                    @elseif(auth()->user()->role === 'penjual')
                        <a href="{{ route('seller.dashboard') }}" class="hover:text-[#9D5C8E]">Dashboard Penjual</a>
                        <a href="{{ route('chat.index') }}" class="hover:text-[#9D5C8E]">Chat Pembeli</a>
                    @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#9D5C8E]">Dashboard Admin</a>
                        <a href="{{ route('chat.index') }}" class="hover:text-[#9D5C8E]">Chat</a>
                    @elseif(auth()->user()->role === 'kurir')
                        <a href="{{ route('courier.dashboard') }}" class="hover:text-[#9D5C8E]">Tugas Pengiriman</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-1.5 rounded-full border border-[#9D5C8E] text-[#4A1942] hover:bg-pink-50 text-xs font-semibold">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="hidden sm:flex items-center gap-6 text-xs font-medium text-[#6B4458]">
                        <a href="#tentang" class="hover:text-[#6E8B6B] transition">Tentang</a>
                        <a href="#tim" class="hover:text-[#6E8B6B] transition">Tim Kami</a>
                        <a href="#lokasi" class="hover:text-[#6E8B6B] transition">Lokasi</a>
                    </div>
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full border border-pink-200 bg-white/80 text-[#5B2C44] text-xs font-semibold hover:bg-pink-50 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-1.5 rounded-full bg-[#6E8B6B] hover:bg-[#5E7A5B] text-white text-xs font-semibold shadow-sm transition">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-pink-100 bg-white/60 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-[#6D3B63]">
            <div class="flex items-center gap-2">
                <span class="font-serif-luxury font-bold text-lg text-[#4A1942]">Bloomify</span>
                <span>— Clean Pastel Luxury Florist</span>
            </div>
            <p class="font-medium">&copy; 2026 Bloomify. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
