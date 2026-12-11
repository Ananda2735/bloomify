
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - Bloomify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #faeafa;
            color: #222;
            font-family: 'Poppins', sans-serif;
        }

        .app {
            width: 100%;
            max-width: 650px;
            min-height: 100vh;
            margin: auto;
            padding-bottom: 110px;
            background: white;
        }

        header {
            padding: 22px 20px;
            border-bottom: 1px solid #eadde7;
            background: white;
        }

        .back {
            display: inline-block;
            margin-bottom: 12px;
            color: #c77ca8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        header h1 { font-size: 21px; }
        header p { color: #888; font-size: 12px; }

        .products {
            padding: 15px 20px;
            background: white;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .product img {
            width: 65px;
            height: 65px;
            border-radius: 12px;
            object-fit: cover;
        }

        .product-info { flex: 1; }
        .product-info h3 { font-size: 12px; }
        .product-info p { margin-top: 3px; color: #888; font-size: 10px; }
        .product-info strong { display: block; margin-top: 4px; font-size: 12px; }

        .section {
            margin-top: 8px;
            padding: 17px 15px;
            background: #f5d8ed;
        }

        .panel {
            padding: 15px;
            border-radius: 12px;
            background: white;
        }

        .panel h2 {
            margin-bottom: 13px;
            font-size: 14px;
        }

        .field { margin-bottom: 13px; }

        .field label {
            display: block;
            margin-bottom: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .field input,
        .field textarea,
        .field select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d8c6d3;
            border-radius: 8px;
            outline: none;
            background: white;
            font-family: inherit;
            font-size: 12px;
        }

        .field textarea {
            min-height: 75px;
            resize: vertical;
        }

        .field input:focus,
        .field textarea:focus,
        .field select:focus {
            border-color: #d98db8;
        }

        .map-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 13px;
            padding: 13px;
            border-radius: 10px;
            background: #f8e6f3;
        }

        .map-icon {
            display: grid;
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 12px;
            background: #eac9e2;
            font-size: 30px;
        }

        .map-text { flex: 1; }
        .map-text strong { display: block; font-size: 11px; }
        .map-text p { margin-top: 4px; color: #888; font-size: 10px; }

        .map-text a {
            display: inline-block;
            margin-top: 7px;
            color: #bd7198;
            font-size: 10px;
            font-weight: 600;
            text-decoration: none;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 10px 0;
            font-size: 12px;
        }

        .summary-row.muted { color: #888; }

        .summary-total {
            display: flex;
            justify-content: space-between;
            margin-top: 13px;
            padding-top: 13px;
            border-top: 1px solid #333;
            font-size: 14px;
            font-weight: 700;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 10px 0;
            padding: 12px;
            border: 1px solid #ead7e5;
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
        }

        .payment-option input { accent-color: #d98db8; }
        .payment-option span { flex: 1; }

        .bottom-checkout {
            position: fixed;
            z-index: 10;
            bottom: 0;
            left: 50%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            max-width: 650px;
            padding: 14px;
            transform: translateX(-50%);
            border-top: 1px solid #eee;
            border-radius: 15px 15px 0 0;
            background: white;
            box-shadow: 0 -3px 12px #0000000b;
        }

        .grand-total small { display: block; color: #888; font-size: 10px; }
        .grand-total strong { font-size: 18px; }

        .checkout-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #269442;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .checkout-btn:disabled {
            opacity: .6;
            cursor: wait;
        }

        .empty {
            padding: 60px 20px;
            text-align: center;
        }

        .empty h2 { margin-bottom: 8px; font-size: 16px; }
        .empty p { margin-bottom: 15px; color: #888; font-size: 12px; }

        .shop-btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            background: #d98db8;
            color: white;
            text-decoration: none;
            font-size: 12px;
        }

        .toast {
            position: fixed;
            z-index: 20;
            bottom: 95px;
            left: 50%;
            max-width: 90%;
            padding: 12px 17px;
            transform: translateX(-50%);
            border-radius: 20px;
            background: #302630;
            color: white;
            font-size: 11px;
            opacity: 0;
            pointer-events: none;
        }

        .toast.show { opacity: 1; }

        @media (min-width: 700px) {
            .app { min-height: 100vh; }
        }
    </style>
</head>

<body>
<div class="app">
    <header>
        <a href="/keranjang" class="back">← Kembali ke Keranjang</a>
        <h1>Checkout 🌷</h1>
        <p>Lengkapi informasi pengiriman pesananmu</p>
    </header>

    <main>
        <section class="products">
            <h2 style="font-size:14px; margin-bottom:8px;">Keranjang Saya</h2>
            <div id="productList">
                <p style="padding:20px; color:#888; font-size:12px;">Memuat produk...</p>
            </div>
        </section>

        <section class="section">
            <div class="panel">
                <h2>📍 Detail Pengiriman</h2>

                <div class="map-box">
                    <div class="map-icon">📍</div>
                    <div class="map-text">
                        <strong>Alamat Tujuan</strong>
                        <p>Masukkan alamat lengkap penerima di bawah ini.</p>
                        <a href="https://www.google.com/maps" target="_blank" rel="noopener">
                            Buka Google Maps ↗
                        </a>
                    </div>
                </div>

                <div class="field">
                    <label>Nama Penerima</label>
                    <input id="recipient" type="text" placeholder="Nama lengkap penerima">
                </div>

                <div class="field">
                    <label>Nomor HP</label>
                    <input id="phone" type="tel" placeholder="08xxxxxxxxxx">
                </div>

                <div class="field">
                    <label>Alamat Lengkap</label>
                    <textarea id="address" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos"></textarea>
                </div>

                <div class="field">
                    <label>Request / Catatan untuk Penjual (Opsional)</label>
                    <textarea id="notes" placeholder="Contoh: Request warna pita pink, tambahkan kartu ucapan 'Happy Birthday!'..."></textarea>
                </div>
            </div>

            <div class="panel" style="margin-top:12px;">
                <h2>💳 Metode Pembayaran</h2>

                <label class="payment-option">
                    <input type="radio" name="payment" value="COD" checked>
                    <span>Bayar di Tempat (COD)</span>
                    <strong>💵</strong>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment" value="Transfer Bank">
                    <span>Transfer Bank</span>
                    <strong>🏦</strong>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment" value="E-Wallet">
                    <span>E-Wallet</span>
                    <strong>📱</strong>
                </label>

                <p style="color:#999; font-size:10px; margin-top:10px;">
                    Pembayaran akan dicatat di sistem. Transfer dan E-Wallet belum terhubung ke payment gateway.
                </p>
            </div>

            <div class="panel" style="margin-top:12px;">
                <h2>Ringkasan Pesanan</h2>

                <div class="summary-row">
                    <span>Jumlah Produk</span>
                    <strong id="itemCount">0 item</strong>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong id="subtotal">Rp0</strong>
                </div>

                <div class="summary-row muted">
                    <span>Ongkos Kirim</span>
                    <span>Belum dihitung</span>
                </div>

                <div class="summary-total">
                    <span>Total Pembayaran</span>
                    <span id="total">Rp0</span>
                </div>
            </div>
        </section>
    </main>
</div>

<div class="bottom-checkout">
    <div class="grand-total">
        <small>Grand Total</small>
        <strong id="grandTotal">Rp0</strong>
    </div>
    <button id="checkoutButton" class="checkout-btn" onclick="submitOrder()" disabled>
        Checkout
    </button>
</div>

<div id="toast" class="toast"></div>

<script>
    const token = localStorage.getItem('bloomify_token');
    const user = JSON.parse(localStorage.getItem('bloomify_user') || 'null');

    let cartItems = [];
    let cartId = null;
    let subtotal = 0;

    const productList = document.getElementById('productList');
    const checkoutButton = document.getElementById('checkoutButton');

    function rupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value || 0));
    }

    function safe(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function imageUrl(path) {
        if (!path) return '/images/romantic-velvet-roses.jpg';
        if (path.startsWith('http') || path.startsWith('/')) return path;
        if (path.startsWith('products/')) return '/storage/' + path;
        return '/' + path;
    }

    function toast(message) {
        const element = document.getElementById('toast');
        element.textContent = message;
        element.classList.add('show');
        setTimeout(() => element.classList.remove('show'), 3000);
    }

    async function api(url, options = {}) {
        const response = await fetch('/api' + url, {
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
            const message = result.message ||
                (result.errors ? Object.values(result.errors).flat().join(' ') : 'Permintaan gagal.');
            throw new Error(message);
        }

        return result;
    }

    async function loadCheckout() {
        if (!token || !user?.id) {
            productList.innerHTML = `
                <div class="empty">
                    <h2>Silakan login terlebih dahulu</h2>
                    <p>Login untuk melanjutkan checkout.</p>
                    <a href="/login" class="shop-btn">Login</a>
                </div>
            `;
            return;
        }

        try {
            const result = await api('/cart?user_id=' + user.id);
            const cart = result.data;

            cartId = cart.id;
            cartItems = cart.cart_items || [];

            if (!cartItems.length) {
                productList.innerHTML = `
                    <div class="empty">
                        <h2>Keranjang masih kosong</h2>
                        <p>Tambahkan buket sebelum checkout.</p>
                        <a href="/katalog" class="shop-btn">Pilih Buket</a>
                    </div>
                `;
                return;
            }

            renderProducts();
            checkoutButton.disabled = false;

        } catch (error) {
            productList.innerHTML = `<p style="padding:20px;color:#c44;font-size:12px;">${safe(error.message)}</p>`;
        }
    }

    function renderProducts() {
        subtotal = 0;
        let quantityTotal = 0;

        productList.innerHTML = cartItems.map(item => {
            const product = item.product || {};
            const price = Number(item.price || product.price || 0);
            const quantity = Number(item.quantity || 0);

            subtotal += price * quantity;
            quantityTotal += quantity;

            return `
                <div class="product">
                    <img src="${safe(imageUrl(product.image))}"
                         alt="${safe(product.name)}"
                         onerror="this.src='/images/romantic-velvet-roses.jpg'">

                    <div class="product-info">
                        <h3>${safe(product.name || 'Produk Bloomify')}</h3>
                        <p>${quantity} produk</p>
                        <strong>${rupiah(price * quantity)}</strong>
                    </div>
                </div>
            `;
        }).join('');

        document.getElementById('itemCount').textContent = quantityTotal + ' item';
        document.getElementById('subtotal').textContent = rupiah(subtotal);
        document.getElementById('total').textContent = rupiah(subtotal);
        document.getElementById('grandTotal').textContent = rupiah(subtotal);
    }

    async function submitOrder() {
        if (!cartItems.length) {
            toast('Keranjang masih kosong.');
            return;
        }

        const recipient = document.getElementById('recipient').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const address = document.getElementById('address').value.trim();
        const notes = document.getElementById('notes').value.trim();
        const paymentMethod = document.querySelector('input[name="payment"]:checked').value;

        if (!recipient || !phone || !address) {
            toast('Lengkapi nama penerima, nomor HP, dan alamat.');
            return;
        }

        const shippingAddress =
            'Penerima: ' + recipient +
            '\nNo. HP: ' + phone +
            '\nAlamat: ' + address;

        checkoutButton.disabled = true;
        checkoutButton.textContent = 'Memproses...';

        try {
            const currentUser = JSON.parse(localStorage.getItem('bloomify_user') || '{}');
            const orderResult = await api('/orders', {
                method: 'POST',
                body: JSON.stringify({
                    user_id: currentUser.id,
                    shipping_address: shippingAddress,
                    notes: notes,
                    items: cartItems.map(item => ({
                        product_id: item.product_id,
                        quantity: Number(item.quantity)
                    }))
                })
            });

            const order = orderResult.data;

            try {
                await api('/payments', {
                    method: 'POST',
                    body: JSON.stringify({
                        order_id: order.id,
                        payment_method: paymentMethod
                    })
                });
            } catch (paymentError) {
                toast('Pesanan dibuat, tetapi pencatatan pembayaran gagal: ' + paymentError.message);
                checkoutButton.disabled = false;
                checkoutButton.textContent = 'Coba Lagi';
                return;
            }

            // Kosongkan keranjang setelah pesanan dan pembayaran berhasil dicatat.
            for (const item of cartItems) {
                await api('/cart/items/' + item.id, {
                    method: 'DELETE'
                });
            }

            showPaymentModal(order, paymentMethod);

        } catch (error) {
            toast(error.message);
            checkoutButton.disabled = false;
            checkoutButton.textContent = 'Checkout';
        }
    }

    function showPaymentModal(order, method) {
        const m = String(method || '').toLowerCase();
        let title = 'Pesanan Berhasil Dibuat! 💗';
        let infoHtml = '';

        if (m.includes('transfer') || m.includes('bank')) {
            const vaNumber = '8800 0812 3456 7890';
            title = 'Silakan Transfer ke Virtual Account 🏦';
            infoHtml = `
                <div style="background:#fdfbf9; border:1.5px solid rgba(197, 160, 125, 0.35); border-radius:16px; padding:16px; margin:14px 0; text-align:center;">
                    <div style="font-size:12px; color:#8c4a7b; font-weight:600;">BCA Virtual Account</div>
                    <div style="font-size:20px; font-weight:700; color:#4a2341; letter-spacing:1px; margin:6px 0;">${vaNumber}</div>
                    <div style="font-size:12px; color:#6c4f65;">a.n. Bloomify Official</div>
                </div>
            `;
        } else if (m.includes('wallet') || m.includes('ewallet') || m.includes('dana') || m.includes('ovo') || m.includes('gopay')) {
            const ewNumber = '0812-3456-7890';
            title = 'Silakan Transfer ke E-Wallet 📱';
            infoHtml = `
                <div style="background:#fdfbf9; border:1.5px solid rgba(197, 160, 125, 0.35); border-radius:16px; padding:16px; margin:14px 0; text-align:center;">
                    <div style="font-size:12px; color:#8c4a7b; font-weight:600;">DANA / OVO / GoPay</div>
                    <div style="font-size:20px; font-weight:700; color:#4a2341; letter-spacing:1px; margin:6px 0;">${ewNumber}</div>
                    <div style="font-size:12px; color:#6c4f65;">a.n. Bloomify Official</div>
                </div>
            `;
        } else {
            infoHtml = `
                <div style="background:#fdfbf9; border:1.5px solid rgba(197, 160, 125, 0.35); border-radius:16px; padding:14px; margin:14px 0; text-align:center; font-size:13px; color:#6c4f65;">
                    💵 Bayar di Tempat (COD). Siapkan uang pas saat kurir tiba ya!
                </div>
            `;
        }

        const modal = document.createElement('div');
        modal.style.cssText = 'position:fixed; inset:0; background:rgba(74,35,65,0.45); backdrop-filter:blur(6px); display:flex; align-items:center; justify-content:center; z-index:9999; padding:20px;';
        modal.innerHTML = `
            <div style="background:#fff; border-radius:26px; max-width:400px; width:100%; padding:28px 24px; box-shadow:0 20px 45px rgba(140,74,123,0.25); border:1.5px solid rgba(197, 160, 125, 0.35); text-align:center;">
                <h3 style="margin:0 0 6px; font-size:18px; color:#4a2341;">${title}</h3>
                <p style="margin:0; font-size:12.5px; color:#8c4a7b;">No. Pesanan: <strong>${order.order_number}</strong></p>
                ${infoHtml}
                <div style="font-size:14px; color:#4a2341; margin-bottom:18px;">
                    Total Pembayaran: <strong style="color:#8c4a7b; font-size:16px;">${rupiah(order.total_amount)}</strong>
                </div>
                <button onclick="window.location.href='/pesanan'" style="width:100%; padding:13px; border:none; border-radius:999px; background:linear-gradient(135deg, #e57bb2, #8c4a7b); color:#fff; font-weight:600; font-size:14px; cursor:pointer;">
                    Lihat Pesanan Saya →
                </button>
            </div>
        `;
        document.body.appendChild(modal);
    }

    loadCheckout();
</script>
</body>
</html>
