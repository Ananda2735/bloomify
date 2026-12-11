<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Bloomify - Katalog Bunga</title>
    <script>
        if (!localStorage.getItem('bloomify_token')) {
            window.location.replace('/login');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #8e5b74;
            --pink-dark: #70435a;
            --pink-bg: #f6eff2;
            --purple: #8e5b74;
            --purple-dark: #5c3448;
            --text: #2c2129;
            --muted: #7c6476;
            --border: rgba(142, 91, 116, 0.16);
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

        /* NAVBAR */
        .navbar-web {
            background: rgba(253, 251, 249, 0.88);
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
            max-width: none;
            padding: 0 28px;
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
            background: #f4ebe6;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            color: #241b20;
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
            background: #ffffff;
            border: 1px solid rgba(142, 91, 116, 0.22);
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

        /* MAIN CATALOG */
        .main-web {
            flex: 1;
            padding: 32px 0 52px;
        }

        .catalog-header {
            background: linear-gradient(120deg, #fff7fc 0%, #fce8f6 60%, #f4cfe9 100%);
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 28px 32px;
            margin-bottom: 28px;
        }

        .catalog-header h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 32px;
            color: #7d366c;
            margin-bottom: 6px;
        }

        .catalog-header p {
            font-size: 13px;
            color: var(--muted);
        }

        .category-section {
            margin-bottom: 30px;
        }

        .category-heading {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 22px;
            color: #5b3452;
            margin-bottom: 12px;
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

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 25px;
            color: #5b3452;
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

        footer {
            background: #fff7fc;
            border-top: 1px solid var(--border);
            text-align: center;
            padding: 24px 16px;
            color: #8c6b83;
            font-size: 12px;
        }

        footer strong {
            color: #241b20;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            display: block;
            margin-bottom: 4px;
        }

        @media (max-width: 1024px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .catalog-header {
                padding: 22px 18px;
            }

            .catalog-header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<header class="navbar-web">
    <div class="container-web navbar-inner">
        <a href="/" class="brand">
            <img src="{{ asset('images/bloomify-logo.jpg') }}" alt="Bloomify Logo" class="brand-icon" style="object-fit: cover; border-radius: 50%;">
            <span class="brand-name">Bloomify</span>
        </a>

        <nav class="nav-links" aria-label="Navigasi Utama">
            <a href="/">Home</a>
            <a href="/#kategori">Kategori</a>
            <a href="/katalog" class="active">Katalog Bunga</a>
            <a href="/keranjang">Keranjang</a>
            <a href="/pesanan">Pesanan Saya</a>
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

        <section class="catalog-header">
            <h1>Katalog Bunga Bloomify</h1>
            <p>Pilih rangkaian buket bunga segar untuk setiap momen spesialmu.</p>
        </section>

        <section class="category-section" id="kategori">
            <h2 class="category-heading">Filter Kategori</h2>
            <div class="category-list">
                <button type="button" class="category-button active" data-category="all">Semua</button>
                <button type="button" class="category-button" data-category="pernikahan">Pernikahan</button>
                <button type="button" class="category-button" data-category="mawar">Mawar</button>
                <button type="button" class="category-button" data-category="lily">Lily</button>
                <button type="button" class="category-button" data-category="ulang tahun">Ulang Tahun</button>
                <button type="button" class="category-button" data-category="wisuda">Wisuda</button>
            </div>
        </section>

        <section class="product-section" id="produk">
            <div class="section-heading">
                <h2>Semua Koleksi Buket</h2>
            </div>

            <div class="product-grid" id="productGrid">
                @forelse ($products as $product)
                    @php
                        $productImage = null;

                        if ($product->image) {
                            if (file_exists(public_path($product->image))) {
                                $productImage = asset($product->image);
                            } elseif (file_exists(storage_path('app/public/' . $product->image))) {
                                $productImage = asset('storage/' . $product->image);
                            }
                        }

                        if (! $productImage) {
                            $productImage = asset('images/romantic-velvet-roses.jpg');
                        }
                    @endphp

                    <article
                        class="product-card"
                        data-name="{{ strtolower($product->name) }}"
                        data-category="{{ strtolower($product->category->name ?? '') }}"
                    >
                        <div class="product-image-wrapper">
                            <img
                                class="product-image"
                                src="{{ $productImage }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='{{ asset('images/romantic-velvet-roses.jpg') }}';"
                            >

                            <button
                                type="button"
                                class="favorite-button"
                                aria-label="Tambahkan ke favorit"
                                onclick="toggleFavorite(this)"
                            >♡</button>
                        </div>

                        <div class="product-info">
                            <span class="product-category">
                                {{ $product->category->name ?? 'Bloomify Collection' }}
                            </span>

                            <h3>{{ $product->name }}</h3>

                            <div class="product-rating">
                                ⭐ 5.0 | Bloomify
                            </div>

                            <div class="product-price">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </div>

                            <div class="product-stock">
                                Stok: {{ $product->stock }}
                            </div>

                            <button type="button" class="buy-button" onclick="addToCart({{ $product->id }}, this)">
                                Pesan Sekarang
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="empty-products">
                        <div style="font-size:32px; margin-bottom:8px;">🌷</div>
                        <strong>Belum Ada Produk</strong>
                        <p>Produk Bloomify akan segera tersedia.</p>
                    </div>
                @endforelse
            </div>

            <p id="noSearchResult">
                Produk yang kamu cari belum ditemukan 🌸
            </p>
        </section>

    </div>
</main>

<footer>
    <strong>Bloomify ✿</strong>
    <p>Bloom Your Special Moments.</p>
    <p>© 2026 Bloomify. All Rights Reserved.</p>
</footer>

<script>
    const searchInput = document.getElementById('searchProduct');
    const productCards = document.querySelectorAll('.product-card');
    const categoryButtons = document.querySelectorAll('.category-button');
    const noSearchResult = document.getElementById('noSearchResult');

    let activeCategory = 'all';

    function filterProducts() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        productCards.forEach(card => {
            const name = card.dataset.name || '';
            const category = card.dataset.category || '';

            const matchesSearch =
                name.includes(keyword) ||
                category.includes(keyword);

            const matchesCategory =
                activeCategory === 'all' ||
                name.includes(activeCategory) ||
                category.includes(activeCategory);

            if (matchesSearch && matchesCategory) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        noSearchResult.style.display =
            visibleCount === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterProducts);

    categoryButtons.forEach(button => {
        button.addEventListener('click', function () {
            categoryButtons.forEach(item => {
                item.classList.remove('active');
            });

            this.classList.add('active');
            activeCategory = this.dataset.category;

            filterProducts();
        });
    });

    if (localStorage.getItem('bloomify_token')) {
        const authBtn = document.querySelector('.btn-auth');
        if (authBtn) {
            authBtn.textContent = '🌸 Akun Saya';
            authBtn.href = '/dashboard';
        }
    }

    function toggleFavorite(button) {
        button.classList.toggle('liked');
        button.innerHTML = button.classList.contains('liked')
            ? '♥'
            : '♡';
    }

    async function addToCart(productId, btn) {
        const token = localStorage.getItem('bloomify_token');
        const user = JSON.parse(localStorage.getItem('bloomify_user') || '{}');
        if (!token || !user.id) {
            window.location.href = '/login';
            return;
        }
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Menambahkan...';
        try {
            const res = await fetch('/api/cart/items', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                },
                body: JSON.stringify({ user_id: user.id, product_id: productId, quantity: 1 })
            });
            if (res.status === 401) {
                window.location.href = '/login';
                return;
            }
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                alert(err.message || 'Gagal menambahkan ke keranjang.');
                btn.disabled = false;
                btn.textContent = originalText;
                return;
            }
            window.location.href = '/keranjang';
        } catch (e) {
            alert('Terjadi kesalahan jaringan.');
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }
</script>

</body>
</html>
