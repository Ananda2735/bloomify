
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang - Bloomify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #faeaf5;
            color: #29232a;
        }

        .app {
            width: 100%;
            max-width: 650px;
            min-height: 100vh;
            margin: auto;
            padding-bottom: 105px;
            background: #fff;
        }

        .header {
            padding: 25px 22px 20px;
            background: #fff;
        }

        .back {
            display: inline-block;
            margin-bottom: 18px;
            color: #bd789e;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .header h1 {
            font-size: 25px;
            font-weight: 700;
        }

        .header p {
            margin-top: 5px;
            color: #999;
            font-size: 12px;
        }

        .content {
            min-height: 65vh;
            padding: 20px;
            background: #f7d9ed;
        }

        .section-title {
            margin-bottom: 15px;
            font-size: 15px;
            font-weight: 600;
        }

        .cart-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px;
            background: #fff;
            border: 1px solid #ead4e2;
            border-radius: 17px;
            box-shadow: 0 3px 8px #00000008;
        }

        .product-image {
            width: 92px;
            height: 105px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 12px;
            background: #f8edf4;
        }

        .item-info {
            flex: 1;
            min-width: 0;
        }

        .item-info h3 {
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 600;
        }

        .item-price {
            margin-bottom: 12px;
            color: #bd7198;
            font-size: 13px;
            font-weight: 700;
        }

        .item-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 8px;
            border: 1px solid #e8bfd8;
            border-radius: 20px;
        }

        .quantity-control button {
            width: 22px;
            height: 22px;
            border: none;
            background: transparent;
            color: #bd7198;
            font-size: 18px;
            cursor: pointer;
        }

        .quantity {
            min-width: 15px;
            text-align: center;
            font-size: 12px;
            font-weight: 600;
        }

        .delete-btn {
            border: none;
            background: transparent;
            color: #d47c9e;
            font-size: 11px;
            cursor: pointer;
        }

        .empty {
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            margin-bottom: 15px;
            font-size: 55px;
        }

        .empty h2 {
            margin-bottom: 7px;
            font-size: 17px;
        }

        .empty p {
            margin-bottom: 20px;
            color: #999;
            font-size: 12px;
        }

        .shop-btn {
            display: inline-block;
            padding: 11px 23px;
            border-radius: 25px;
            background: #d98db8;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .summary {
            margin-top: 22px;
            padding: 18px;
            border-radius: 17px;
            background: #fff;
        }

        .summary h3 {
            margin-bottom: 15px;
            font-size: 15px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #777;
            font-size: 12px;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 13px;
            padding-top: 14px;
            border-top: 1px solid #eee;
            font-size: 14px;
            font-weight: 700;
        }

        .total-price {
            color: #c36e9c;
        }

        .checkout-btn {
            width: 100%;
            margin-top: 18px;
            padding: 13px;
            border: none;
            border-radius: 25px;
            background: #d98db8;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .checkout-btn:disabled {
            background: #d9c4d1;
            cursor: not-allowed;
        }

        .loading, .error {
            padding: 45px 15px;
            text-align: center;
            color: #777;
            font-size: 13px;
        }

        .bottom-nav {
            position: fixed;
            z-index: 10;
            bottom: 0;
            left: 50%;
            display: flex;
            justify-content: space-around;
            width: 100%;
            max-width: 650px;
            padding: 12px 5px 10px;
            transform: translateX(-50%);
            border-top: 1px solid #eee;
            background: #fff;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            color: #333;
            text-decoration: none;
            font-size: 11px;
        }

        .nav-item span {
            font-size: 22px;
        }

        .nav-item.active {
            color: #d47fb0;
        }

        .toast {
            position: fixed;
            z-index: 20;
            bottom: 95px;
            left: 50%;
            max-width: 90%;
            padding: 12px 18px;
            transform: translateX(-50%);
            border-radius: 25px;
            background: #302630;
            color: white;
            font-size: 12px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s;
        }

        .toast.show {
            opacity: 1;
        }

        @media (min-width: 700px) {
            .app {
                min-height: 100vh;
            }

            .content {
                min-height: 70vh;
            }
        }
    </style>
</head>

<body>
<div class="app">
    <header class="header">
        <a href="/katalog" class="back">← Kembali ke Katalog</a>
        <h1>Keranjang Saya 🛒</h1>
        <p>Periksa kembali buket pilihanmu sebelum memesan</p>
    </header>

    <main class="content">
        <h2 class="section-title">Produk Pilihanmu</h2>

        <div id="cartContent">
            <div class="loading">Memuat keranjang...</div>
        </div>
    </main>
</div>

<nav class="bottom-nav">
    <a href="/" class="nav-item">
        <span>⌂</span>
        Home
    </a>
    <a href="/katalog" class="nav-item">
        <span>▱</span>
        Katalog
    </a>
    <a href="/keranjang" class="nav-item active">
        <span>🛒</span>
        Keranjang
    </a>
    <a href="/login" class="nav-item">
        <span>▤</span>
        Pesanan
    </a>
    <a href="/login" class="nav-item">
        <span>●</span>
        Profile
    </a>
</nav>

<div id="toast" class="toast"></div>

<script>
    const API_URL = '/api';
    const token = localStorage.getItem('bloomify_token');
    const userData = JSON.parse(localStorage.getItem('bloomify_user') || 'null');
    const cartContent = document.getElementById('cartContent');

    function rupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value || 0);
    }

    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.classList.add('show');

        setTimeout(() => toast.classList.remove('show'), 2500);
    }

    function imageUrl(path) {
        if (!path) {
            return '/images/romantic-velvet-roses.jpg';
        }

        if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
            return path;
        }

        if (path.startsWith('products/')) {
            return '/storage/' + path;
        }

        return '/' + path;
    }

    async function apiRequest(url, options = {}) {
        const response = await fetch(API_URL + url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token,
                ...(options.headers || {})
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Terjadi kesalahan.');
        }

        return result;
    }

    async function loadCart() {
        if (!token || !userData || !userData.id) {
            cartContent.innerHTML = `
                <div class="empty">
                    <div class="empty-icon">🛍️</div>
                    <h2>Masuk terlebih dahulu</h2>
                    <p>Login untuk melihat keranjang belanjamu.</p>
                    <a href="/login" class="shop-btn">Login Sekarang</a>
                </div>
            `;
            return;
        }

        try {
            const result = await apiRequest('/cart?user_id=' + userData.id);
            const cart = result.data;
            const items = cart.cart_items || [];

            renderCart(items);
        } catch (error) {
            cartContent.innerHTML = `
                <div class="error">${error.message}</div>
            `;
        }
    }

    function renderCart(items) {
        if (!items.length) {
            cartContent.innerHTML = `
                <div class="empty">
                    <div class="empty-icon">🌷</div>
                    <h2>Keranjangmu masih kosong</h2>
                    <p>Yuk, pilih buket cantik untuk orang tersayang!</p>
                    <a href="/katalog" class="shop-btn">Belanja Sekarang</a>
                </div>
            `;
            return;
        }

        let subtotal = 0;

        const productHtml = items.map(item => {
            const product = item.product || {};
            const price = Number(item.price || product.price || 0);
            const quantity = Number(item.quantity || 0);
            const total = price * quantity;

            subtotal += total;

            return `
                <article class="cart-item">
                    <img
                        class="product-image"
                        src="${imageUrl(product.image)}"
                        alt="${product.name || 'Produk Bloomify'}"
                        onerror="this.src='/images/romantic-velvet-roses.jpg'"
                    >

                    <div class="item-info">
                        <h3>${product.name || 'Produk Bloomify'}</h3>
                        <div class="item-price">${rupiah(price)}</div>

                        <div class="item-actions">
                            <div class="quantity-control">
                                <button onclick="changeQuantity(${item.id}, ${quantity - 1})">−</button>
                                <span class="quantity">${quantity}</span>
                                <button onclick="changeQuantity(${item.id}, ${quantity + 1})">+</button>
                            </div>

                            <button class="delete-btn" onclick="deleteItem(${item.id})">
                                Hapus
                            </button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');

        cartContent.innerHTML = `
            <div class="cart-list">${productHtml}</div>

            <section class="summary">
                <h3>Ringkasan Belanja</h3>

                <div class="summary-row">
                    <span>Jumlah produk</span>
                    <span>${items.reduce((sum, item) => sum + Number(item.quantity), 0)} item</span>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>${rupiah(subtotal)}</span>
                </div>

                <div class="summary-total">
                    <span>Total Belanja</span>
                    <span class="total-price">${rupiah(subtotal)}</span>
                </div>

                <button class="checkout-btn" onclick="window.location.href='/checkout'">
    Lanjut ke Pembayaran
</button>
            </section>
        `;
    }

    async function changeQuantity(itemId, quantity) {
        if (quantity < 1) {
            showToast('Jumlah minimal 1. Gunakan tombol hapus untuk menghapus produk.');
            return;
        }

        try {
            await apiRequest('/cart/items/' + itemId, {
                method: 'PUT',
                body: JSON.stringify({ quantity: quantity })
            });

            await loadCart();
            showToast('Jumlah produk berhasil diperbarui.');
        } catch (error) {
            showToast(error.message);
        }
    }

    async function deleteItem(itemId) {
        if (!confirm('Yakin ingin menghapus produk ini dari keranjang?')) {
            return;
        }

        try {
            await apiRequest('/cart/items/' + itemId, {
                method: 'DELETE'
            });

            await loadCart();
            showToast('Produk berhasil dihapus.');
        } catch (error) {
            showToast(error.message);
        }
    }

    loadCart();
</script>
</body>
</html>
