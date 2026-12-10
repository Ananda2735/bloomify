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
            background: var(--pink-bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
                    src="{{ asset('images/banner-bouquet.jpg') }}"
                    alt="Buket bunga Bloomify"
                    onerror="this.onerror=null; this.src='{{ asset('images/romantic-velvet-roses.jpg') }}';"
                >
            </div>
        </section>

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
