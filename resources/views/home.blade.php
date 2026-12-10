<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bloomify - Home</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #df82c8;
            --pink-dark: #b95aa5;
            --pink-bg: #fae8f5;
            --purple: #9b5996;
            --purple-dark: #84457f;
            --text: #2c2129;
            --muted: #7c6476;
            --border: #ecd2e6;
        }

        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 12% 18%, rgba(255, 192, 224, 0.65) 0%, transparent 45%),
                radial-gradient(circle at 88% 75%, rgba(255, 182, 219, 0.45) 0%, transparent 50%),
                linear-gradient(180deg, #fff5fa 0%, #fdeaf4 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .hero-section {
            background: linear-gradient(135deg, #ffffff 0%, #ffe8f4 100%) !important;
            border: 1.5px solid #ffd1e8 !important;
            border-radius: 32px !important;
            box-shadow: 0 18px 42px rgba(219, 112, 168, 0.16) !important;
        }

        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .genz-marquee {
            margin-top: 22px;
            overflow: hidden;
            background: linear-gradient(90deg, #e57bb2, #f49ac9, #e57bb2);
            color: #fff;
            border-radius: 999px;
            padding: 11px 0;
            box-shadow: 0 10px 24px rgba(229, 123, 178, 0.28);
            border: 1px solid #ffd6eb;
        }

        .genz-marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 22s linear infinite;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            gap: 32px;
            padding-right: 32px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        .container-web {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* NAVBAR ATAS */

        .navbar-web {
            background: rgba(255, 249, 253, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 72px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #f6d5ec;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            color: #9f4b8e;
            font-size: 22px;
            font-weight: 700;
            font-style: italic;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 13px;
            font-weight: 500;
            color: #4f3b4a;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--purple-dark);
            font-weight: 600;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .search-box {
            width: 230px;
            display: flex;
            align-items: center;
            background: #fff4fb;
            border: 1px solid #e7c4df;
            border-radius: 999px;
            padding: 7px 14px;
        }

        .search-box span {
            font-size: 13px;
            margin-right: 7px;
            color: #9e7b95;
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: none;
            background: transparent;
            font-size: 12px;
            color: var(--text);
        }

        .search-box input::placeholder {
            color: #b095a9;
        }

        .btn-auth {
            background: var(--purple);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 9px 18px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            transition: background 0.2s ease;
        }

        .btn-auth:hover {
            background: var(--purple-dark);
        }

        /* HERO BANNER */

        .main-web {
            flex: 1;
            padding: 28px 0 48px;
        }

        .hero-card {
            background: linear-gradient(120deg, #fff7fc 0%, #fce8f6 55%, #f4cfe9 100%);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 36px 40px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 32px;
            box-shadow: 0 10px 28px rgba(155, 89, 150, 0.08);
        }

        .hero-logo {
            font-family: 'Playfair Display', Georgia, serif;
            color: #a85294;
            font-size: 18px;
            font-style: italic;
            margin-bottom: 8px;
        }

        .hero-label {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #9c4d88;
            margin-bottom: 10px;
        }

        .hero-content h1 {
            font-family: 'Playfair Display', Georgia, serif;
            color: #7d366c;
            font-size: 40px;
            line-height: 1.18;
            margin-bottom: 14px;
        }

        .hero-content p {
            font-size: 14px;
            line-height: 1.7;
            color: #674e60;
            max-width: 470px;
            margin-bottom: 22px;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--purple);
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .hero-btn:hover {
            background: var(--purple-dark);
            transform: translateY(-1px);
        }

        .hero-media {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image {
            width: 100%;
            max-width: 420px;
            height: 310px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 12px 24px rgba(125, 54, 108, 0.14);
            background: #f8dff1;
        }

        /* KATEGORI */

        .category-section {
            margin-top: 36px;
        }

        .category-heading {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 26px;
            color: #5b3452;
            margin-bottom: 14px;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .category-button {
            background: #fff9fd;
            color: #6b4c63;
            border: 1px solid #dfb4d5;
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .category-button:hover {
            border-color: var(--purple);
            color: var(--purple-dark);
        }

        .category-button.active {
            background: var(--purple);
            color: #ffffff;
            border-color: var(--purple);
        }

        /* PRODUK */

        .product-section {
            margin-top: 38px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 26px;
            color: #5b3452;
        }

        .section-heading a {
            color: var(--purple-dark);
            font-size: 13px;
            font-weight: 600;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #ead2e4;
            border-radius: 18px;
            overflow: hidden;
            padding: 10px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 12px rgba(120, 68, 109, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(120, 68, 109, 0.12);
        }

        .product-image-wrapper {
            position: relative;
        }

        .product-image {
            display: block;
            width: 100%;
            height: 210px;
            object-fit: cover;
            object-position: center;
            border-radius: 13px;
            background: #f8e5f2;
        }

        .favorite-button {
            position: absolute;
            right: 10px;
            bottom: 10px;
            width: 32px;
            height: 32px;
            border: 1px solid #f0c7e6;
            border-radius: 50%;
            background: #ffffff;
            color: #d976bf;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .favorite-button.liked {
            color: #df3b8e;
        }

        .product-info {
            padding: 10px 4px 4px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-category {
            font-size: 11px;
            font-weight: 600;
            color: #a46895;
            margin-bottom: 3px;
        }

        .product-info h3 {
            font-size: 14px;
            line-height: 1.35;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }

        .product-rating {
            font-size: 11px;
            color: #8f7789;
            margin-bottom: 6px;
        }

        .product-price {
            color: #4d2844;
            font-size: 15px;
            font-weight: 700;
        }

        .product-stock {
            color: #957e90;
            font-size: 11px;
            margin-top: 2px;
            margin-bottom: 12px;
        }

        .buy-button {
            margin-top: auto;
            display: block;
            width: 100%;
            text-align: center;
            background: var(--purple);
            color: #ffffff;
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 12px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .buy-button:hover {
            background: var(--purple-dark);
        }

        .empty-products {
            grid-column: 1 / -1;
            text-align: center;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 44px 20px;
            font-size: 14px;
            color: #8b6c83;
        }

        #noSearchResult {
            display: none;
            padding: 32px 16px;
            text-align: center;
            font-size: 14px;
            color: #8b6c83;
        }

        /* FOOTER */

        footer {
            background: #fff7fc;
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 24px 16px;
            color: #8c6b83;
            font-size: 12px;
        }

        footer strong {
            color: #9f4b8e;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            display: block;
            margin-bottom: 4px;
        }

        /* RESPONSIVE */

        @media (max-width: 1024px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero-card {
                grid-template-columns: 1fr;
                padding: 28px 24px;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .container-web {
                padding: 0 14px;
            }

            .search-box {
                width: 100%;
                order: 3;
            }

            .nav-right {
                width: 100%;
                margin-left: 0;
                flex-wrap: wrap;
                justify-content: space-between;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-image {
                height: 150px;
            }

            .hero-content h1 {
                font-size: 26px;
            }

            .hero-image {
                height: 220px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar-web">
    <div class="container-web navbar-inner">
        <a href="/" class="brand">
            <span class="brand-icon">🌸</span>
            <span class="brand-name">Bloomify</span>
        </a>

        <nav class="nav-links" aria-label="Navigasi Utama">
            <a href="/" class="active">Home</a>
            <a href="#kategori">Kategori</a>
            <a href="#produk">Katalog Bunga</a>
            <a href="/login">Keranjang</a>
            <a href="/login">Pesanan Saya</a>
        </nav>

        <div class="nav-right">
            <div class="search-box">
                <span>🔍</span>
                <input
                    type="text"
                    id="searchProduct"
                    placeholder="Cari buket impianmu..."
                    autocomplete="off"
                >
            </div>

            <a href="/login" class="btn-auth">Masuk / Daftar</a>
        </div>
    </div>
</header>

<main class="main-web">
    <div class="container-web">

        <!-- HERO BANNER -->
        <section class="hero-card">
            <div class="hero-content">
                <div class="hero-logo">🌸 Bloomify</div>
                <span class="hero-label">Special Moment With Bloomify</span>
                <h1>Hari Ibu,<br>Kasih Sayang Terindah</h1>
                <p>
                    Berikan buket bunga terbaik untuk orang tersayang.
                    Jadikan setiap momen lebih berkesan bersama rangkaian bunga segar Bloomify.
                </p>
                <a href="#produk" class="hero-btn">
                    Belanja Sekarang →
                </a>
            </div>

            <div class="hero-media">
                <img
                    class="hero-image"
                    src="{{ asset('images/banner.jpg') }}"
                    alt="Buket bunga Lily Bloomify"
                    onerror="this.onerror=null; this.src='{{ asset('images/banner.jpg') }}';"
                    >
            </div>
        </section>

        <!-- GEN-Z MARQUEE BANNER -->
        <div class="genz-marquee">
            <div class="genz-marquee-track">
                <span>🎀 Coquette &amp; Fresh Blooms</span>
                <span>🌸 Soft-Girl Aesthetic</span>
                <span>✨ Free Cute Gift Card</span>
                <span>💖 Made With Love</span>
                <span>🎀 Coquette &amp; Fresh Blooms</span>
                <span>🌸 Soft-Girl Aesthetic</span>
                <span>✨ Free Cute Gift Card</span>
                <span>💖 Made With Love</span>
            </div>
        </div>

        <!-- KATEGORI -->
        <section class="category-section" id="kategori">
            <h2 class="category-heading">Temukan Bunga Favoritmu</h2>
            <div class="category-list">
                <button type="button" class="category-button active" data-category="all">
                    Semua
                </button>
                <button type="button" class="category-button" data-category="pernikahan">
                    Pernikahan
                </button>
                <button type="button" class="category-button" data-category="mawar">
                    Mawar
                </button>
                <button type="button" class="category-button" data-category="lily">
                    Lily
                </button>
                <button type="button" class="category-button" data-category="ulang tahun">
                    Ulang Tahun
                </button>
                <button type="button" class="category-button" data-category="wisuda">
                    Wisuda
                </button>
            </div>
        </section>

        <!-- PRODUK -->
        <section id="produk" style="margin-top: 36px;">
            @php
                $fallbackImages = [
                    asset('images/lily.jpg'),
                    asset('images/romantic-velvet-roses.jpg'),
                    asset('images/pure-white-vintage-rose.jpg'),
                    asset('images/sunny-sunflower-cheer.jpg'),
                ];
            @endphp
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 24px;">
                @forelse($products as $product)
                    @php
                        $categoryName = strtolower($product->category->name ?? 'umum');
                        $productName = strtolower($product->name);
                        if (str_contains($productName, 'lily') || str_contains($categoryName, 'lily')) {
                            $fallback = asset('images/lily.jpg');
                        } elseif (str_contains($productName, 'putih') || str_contains($productName, 'white') || str_contains($productName, 'bridal') || str_contains($categoryName, 'pernikahan')) {
                            $fallback = asset('images/pure-white-vintage-rose.jpg');
                        } elseif (str_contains($productName, 'mawar') || str_contains($productName, 'rose') || str_contains($categoryName, 'mawar')) {
                            $fallback = asset('images/romantic-velvet-roses.jpg');
                        } elseif (str_contains($productName, 'wisuda') || str_contains($productName, 'ceria') || str_contains($productName, 'sunflower')) {
                            $fallback = asset('images/sunny-sunflower-cheer.jpg');
                        } else {
                            $fallback = $fallbackImages[$loop->index % count($fallbackImages)];
                        }
                        $imageFile = $product->image ? asset('storage/' . $product->image) : $fallback;
                    @endphp
                    <div class="product-card" data-category="{{ $categoryName }}" data-name="{{ strtolower($product->name) }}" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(125, 54, 108, 0.08); border: 1px solid #f2ddef; display: flex; flex-direction: column; transition: transform 0.25s ease, box-shadow 0.25s ease;" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 16px 32px rgba(125,54,108,0.14)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 10px 25px rgba(125,54,108,0.08)'">
                        <div style="position: relative; overflow: hidden; height: 220px; background: #fdf6fb;">
                            <img src="{{ $imageFile }}" alt="{{ $product->name }}" onerror="this.onerror=null; this.src='{{ $fallback }}';" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                            <span style="position: absolute; top: 12px; left: 12px; background: rgba(255,255,255,0.92); color: #8c4a7b; font-size: 11px; font-weight: 700; padding: 5px 12px; border-radius: 999px; text-transform: uppercase; letter-spacing: 0.04em;">{{ $product->category->name ?? 'Buket' }}</span>
                        </div>
                        <div style="padding: 18px; display: flex; flex-direction: column; flex: 1; justify-content: space-between; gap: 12px;">
                            <div>
                                <h3 style="margin: 0 0 6px; font-family: 'Playfair Display', Georgia, serif; font-size: 18px; color: #4a2341;">{{ $product->name }}</h3>
                                <p style="margin: 0; font-size: 16px; font-weight: 700; color: #8c4a7b;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            <a href="/katalog" style="display: block; text-align: center; padding: 11px 16px; border-radius: 999px; background: linear-gradient(135deg, #8c4a7b, #6f3561); color: #fff; text-decoration: none; font-size: 13px; font-weight: 600;">Lihat di Katalog →</a>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 44px; background: #fff; border-radius: 20px; color: #6c4f65; border: 1px solid #f2ddef;">
                        Belum ada produk tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- PENGENALAN E-COMMERCE BLOOMIFY -->
        <section id="tentang" style="margin-top: 64px; background: linear-gradient(135deg, #fff5fc 0%, #ffffff 55%, #fbe8f6 100%); border-radius: 28px; padding: 48px 36px; box-shadow: 0 16px 40px rgba(140, 74, 123, 0.1); border: 1px solid #f2ddef;">
            <div style="text-align: center; max-width: 680px; margin: 0 auto 38px;">
                <span style="display: inline-block; background: linear-gradient(135deg, #f8dff1, #f3c4e6); color: #7d366c; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; padding: 7px 16px; border-radius: 999px;">✨ Fresh Blooms, Good Vibes Only</span>
                <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: 32px; color: #4a2341; margin: 14px 0 12px;">Bunga Estetik untuk Setiap Momen Spesialmu</h2>
                <p style="margin: 0; font-size: 14px; color: #6c4f65; line-height: 1.8;">
                    Bloomify hadir buat kamu yang pengen kasih hadiah berkesan tanpa ribet. Pilih buket favoritmu, checkout dalam hitungan detik, dan biar kami yang antar dengan penuh cinta.
                </p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
                <div style="background: rgba(255,255,255,0.85); backdrop-filter: blur(8px); border-radius: 22px; padding: 26px 22px; border: 1px solid #f2ddef; text-align: center; box-shadow: 0 8px 20px rgba(140, 74, 123, 0.05);">
                    <div style="font-size: 30px; margin-bottom: 10px;">🌷</div>
                    <h3 style="margin: 0 0 8px; font-size: 16px; color: #4a2341; font-weight: 700;">100% Fresh &amp; Aesthetic</h3>
                    <p style="margin: 0; font-size: 13px; color: #6c4f65; line-height: 1.65;">Dipetik dan dirangkai setiap hari biar tetap segar dan Instagrammable.</p>
                </div>
                <div style="background: rgba(255,255,255,0.85); backdrop-filter: blur(8px); border-radius: 22px; padding: 26px 22px; border: 1px solid #f2ddef; text-align: center; box-shadow: 0 8px 20px rgba(140, 74, 123, 0.05);">
                    <div style="font-size: 30px; margin-bottom: 10px;">⚡</div>
                    <h3 style="margin: 0 0 8px; font-size: 16px; color: #4a2341; font-weight: 700;">Same-Day Delivery</h3>
                    <p style="margin: 0; font-size: 13px; color: #6c4f65; line-height: 1.65;">Kirim cepat &amp; aman langsung ke tangan orang tersayang tepat waktu.</p>
                </div>
                <div style="background: rgba(255,255,255,0.85); backdrop-filter: blur(8px); border-radius: 22px; padding: 26px 22px; border: 1px solid #f2ddef; text-align: center; box-shadow: 0 8px 20px rgba(140, 74, 123, 0.05);">
                    <div style="font-size: 30px; margin-bottom: 10px;">🎀</div>
                    <h3 style="margin: 0 0 8px; font-size: 16px; color: #4a2341; font-weight: 700;">Curated Wrapping</h3>
                    <p style="margin: 0; font-size: 13px; color: #6c4f65; line-height: 1.65;">Desain wrapping kekinian untuk wisuda, ulang tahun, hingga anniversary.</p>
                </div>
            </div>
        </section>

        <!-- TEAM OF BLOOMIFY -->
        <section id="team" style="margin-top: 64px; text-align: center;">
            <span style="display: inline-block; background: #f8dff1; color: #8c4a7b; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; padding: 7px 16px; border-radius: 999px;">🌸 Meet The Squad</span>
            <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: 32px; color: #4a2341; margin: 14px 0 8px;">Team of Bloomify</h2>
            <p style="margin: 0 auto 36px; max-width: 560px; font-size: 14px; color: #6c4f65;">Tim kreatif di balik Bloomify yang bikin pengalaman belanja bungamu makin estetik.</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 22px;">
                <div style="background: #fff; border-radius: 24px; padding: 24px 18px; border: 1px solid #f2ddef; box-shadow: 0 10px 28px rgba(125, 54, 108, 0.08); transition: transform 0.25s ease;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
                    <img src="/images/jara.jpg" alt="Zahra Zaskia Aulia Putri" onerror="this.onerror=null; this.src='/images/jara.jpg';" style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; margin: 0 auto 14px; display: block; border: 4px solid #f8dff1; box-shadow: 0 6px 16px rgba(140, 74, 123, 0.18);">
                    <h3 style="margin: 0 0 6px; font-family: 'Playfair Display', Georgia, serif; font-size: 18px; color: #4a2341;">Ananda Tasya</h3>
                    <p style="margin: 0 0 10px; font-size: 12.5px; color: #8c4a7b; font-weight: 600;">Junior Fullstack &amp; Web Developer</p>
                    <span style="display: inline-block; background: #fdf6fb; color: #7d366c; font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 999px; border: 1px solid #f2ddef;">@ananda.dev</span>
               </div>
               <div style="background: #fff; border-radius: 24px; padding: 24px 18px; border: 1px solid #f2ddef; box-shadow: 0 10px 28px rgba(125, 54, 108, 0.08); transition: transform 0.25s ease;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
                    <img src="/images/jara.jpg" alt="Zahra Zaskia Aulia Putri" onerror="this.onerror=null; this.src='/images/jara.jpg';" style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; margin: 0 auto 14px; display: block; border: 4px solid #f8dff1; box-shadow: 0 6px 16px rgba(140, 74, 123, 0.18);">
                    <h3 style="margin: 0 0 6px; font-family: 'Playfair Display', Georgia, serif; font-size: 18px; color: #4a2341;">Zahra Zaskia Aulia Putri</h3>
                    <p style="margin: 0 0 10px; font-size: 12.5px; color: #8c4a7b; font-weight: 600;">Junior Fullstack &amp; Web Developer</p>
                    <span style="display: inline-block; background: #fdf6fb; color: #7d366c; font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 999px; border: 1px solid #f2ddef;">@aku.zahrae_</span>
            </div>
                <div style="background: #fff; border-radius: 24px; padding: 24px 18px; border: 1px solid #f2ddef; box-shadow: 0 10px 28px rgba(125, 54, 108, 0.08); transition: transform 0.25s ease;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
                    <img src="/images/rahma.jpeg" alt="Zahra Zaskia Aulia Putri" onerror="this.onerror=null; this.src='/images/jara.jpg';" style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; margin: 0 auto 14px; display: block; border: 4px solid #f8dff1; box-shadow: 0 6px 16px rgba(140, 74, 123, 0.18);">
                    <h3 style="margin: 0 0 6px; font-family: 'Playfair Display', Georgia, serif; font-size: 18px; color: #4a2341;">Rahma Hervina Dwi Lestari</h3>
                    <p style="margin: 0 0 10px; font-size: 12.5px; color: #8c4a7b; font-weight: 600;">Junior Fullstack Developer</p>
                    <span style="display: inline-block; background: #fdf6fb; color: #7d366c; font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 999px; border: 1px solid #f2ddef;">@rahma.tech</span>
                </div>
                <div style="background: #fff; border-radius: 24px; padding: 24px 18px; border: 1px solid #f2ddef; box-shadow: 0 10px 28px rgba(125, 54, 108, 0.08); transition: transform 0.25s ease;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
                    <img src="/images/alifa.jpeg" alt="Zahra Zaskia Aulia Putri" onerror="this.onerror=null; this.src='/images/jara.jpg';" style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; margin: 0 auto 14px; display: block; border: 4px solid #f8dff1; box-shadow: 0 6px 16px rgba(140, 74, 123, 0.18);">
                    <h3 style="margin: 0 0 6px; font-family: 'Playfair Display', Georgia, serif; font-size: 18px; color: #4a2341;">Alifa Fazilatun Nisa</h3>
                    <p style="margin: 0 0 10px; font-size: 12.5px; color: #8c4a7b; font-weight: 600;">Junior Fullstack Developer</p>
                    <span style="display: inline-block; background: #fdf6fb; color: #7d366c; font-size: 11px; font-weight: 600; padding: 4px 12px; border-radius: 999px; border: 1px solid #f2ddef;">@alifa.build</span>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer style="margin-top: 64px; padding: 32px 20px; text-align: center; background: linear-gradient(135deg, #fff0f7 0%, #ffe3f1 100%); border-top: 1.5px solid #ffd1e8; color: #6c4f65; font-size: 14px; display: block;">
        <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 20px; font-weight: 700; color: #7d366c; margin-bottom: 6px;">🌸 Bloomify</div>
        <p style="margin: 0; font-size: 13px; color: #8c4a7b;">&copy; <span style="font-weight: 700;">bloomify.2026</span> &mdash; Toko Bunga Online Terpercaya</p>
    </footer>

    <script>
        document.querySelectorAll('.category-button').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.category-button').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const selected = btn.dataset.category;
                document.querySelectorAll('.product-card').forEach(card => {
                    const cat = card.dataset.category || '';
                    card.style.display = (selected === 'all' || cat.includes(selected)) ? 'flex' : 'none';
                });
            });
        });

        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const q = e.target.value.toLowerCase();
                document.querySelectorAll('.product-card').forEach(card => {
                    const name = card.dataset.name || '';
                    card.style.display = name.includes(q) ? 'flex' : 'none';
                });
            });
        }

        if (localStorage.getItem('bloomify_token')) {
            const authBtn = document.querySelector('.btn-auth');
            if (authBtn) {
                authBtn.textContent = '🌸 Akun Saya';
                authBtn.href = '/dashboard';
            }
        }

        document.querySelectorAll('a[href="/katalog"]').forEach(link => {
            link.addEventListener('click', (e) => {
                if (!localStorage.getItem('bloomify_token')) {
                    e.preventDefault();
                    window.location.href = '/login';
                }
            });
        });
    </script>
</body>
</html>
