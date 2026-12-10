
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Pesanan - Bloomify</title>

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
            background: #f8e8f3;
            color: #222;
            font-family: 'Poppins', sans-serif;
        }

        .app {
            width: 100%;
            max-width: 650px;
            min-height: 100vh;
            margin: auto;
            padding-bottom: 100px;
            background: #f5d8ed;
        }

        .header {
            padding: 25px 20px 15px;
            background: #fff;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #c77ca8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .header h1 {
            font-size: 21px;
            font-weight: 700;
        }

        .search-wrap {
            padding: 14px 9px 5px;
            background: #f5d8ed;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 11px 12px;
            border: 1px solid #c9aabe;
            border-radius: 9px;
            background: #fff;
        }

        .search-box span {
            color: #888;
            font-size: 17px;
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: inherit;
            font-size: 12px;
        }

        .tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            margin-top: 5px;
            background: #f5d8ed;
        }

        .tab {
            padding: 13px 3px 10px;
            border: 0;
            border-bottom: 2px solid transparent;
            background: transparent;
            color: #222;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .tab.active {
            border-bottom-color: #d77fb8;
            color: #c77ca8;
        }

        .orders {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 8px 9px 25px;
        }

        .order-card {
            overflow: hidden;
            border-radius: 9px;
            background: #fff;
        }

        .order-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 10px;
            border-bottom: 1px solid #333;
        }

        .order-date {
            color: #777;
            font-size: 10px;
        }

        .status {
            flex-shrink: 0;
            padding: 3px 6px;
            border-radius: 12px;
            background: #d9f2df;
            color: #26884b;
            font-size: 8px;
            font-weight: 600;
        }

        .status.cancelled {
            background: #ffe0e0;
            color: #c44;
        }

        .status.pending,
        .status.confirmed,
        .status.processing {
            background: #fff0ce;
            color: #a87517;
        }

        .order-product {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 74px;
            padding: 9px 10px;
            border-bottom: 1px solid #333;
        }

        .order-product img {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
            border-radius: 10px;
            object-fit: cover;
            background: #f8edf4;
        }

        .product-info {
            min-width: 0;
        }

        .product-info h3 {
            margin-bottom: 3px;
            font-size: 11px;
            font-weight: 600;
        }

        .product-info p {
            color: #888;
            font-size: 9px;
        }

        .product-info strong {
            display: block;
            margin-top: 3px;
            font-size: 12px;
        }

        .order-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            padding: 8px 10px;
        }

        .action-btn {
            min-width: 125px;
            padding: 6px 10px;
            border: 1px solid #e6b8d7;
            border-radius: 5px;
            background: #fff;
            color: #d28ab9;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }

        .action-btn.primary {
            border-color: #df91c8;
            background: #df91c8;
            color: #fff;
        }

        .empty {
            padding: 65px 20px;
            text-align: center;
        }

        .empty .emoji {
            margin-bottom: 12px;
            font-size: 48px;
        }

        .empty h3 {
            margin-bottom: 6px;
            font-size: 15px;
        }

        .empty p {
            margin-bottom: 18px;
            color: #888;
            font-size: 11px;
        }

        .shop-btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            background: #dc8fc0;
            color: #fff;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
        }

        .loading, .error {
            padding: 45px 15px;
            text-align: center;
            color: #777;
            font-size: 12px;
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
            padding: 10px 4px 9px;
            transform: translateX(-50%);
            border-top: 1px solid #ddd;
            background: #fff;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            color: #222;
            text-decoration: none;
            font-size: 10px;
        }

        .nav-item span {
            font-size: 23px;
        }

        .nav-item.active {
            color: #d88abe;
        }

        .toast {
            position: fixed;
            z-index: 20;
            bottom: 90px;
            left: 50%;
            max-width: 90%;
            padding: 11px 17px;
            transform: translateX(-50%);
            border-radius: 20px;
            background: #302630;
            color: #fff;
            font-size: 11px;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s;
        }

        .toast.show {
            opacity: 1;
        }
    </style>
</head>

<body>
<div class="app">
    <header class="header">
        <a href="/keranjang" class="back">← Kembali</a>
        <h1>Riwayat Pesanan</h1>
    </header>

    <div class="search-wrap">
        <div class="search-box">
            <span>⌕</span>
            <input
                type="search"
                id="searchInput"
                placeholder="Cari pesanan berdasarkan nama/id..."
            >
        </div>
    </div>

    <div class="tabs">
        <button class="tab active" data-tab="berjalan">Berjalan</button>
        <button class="tab" data-tab="selesai">Selesai</button>
        <button class="tab" data-tab="dibatalkan">Dibatalkan</button>
    </div>

    <main id="ordersContainer" class="orders">
        <div class="loading">Memuat riwayat pesanan...</div>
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
    <a href="/keranjang" class="nav-item">
        <span>🛒</span>
        Keranjang
    </a>
    <a href="/pesanan" class="nav-item active">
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
    const token = localStorage.getItem('bloomify_token');
    const ordersContainer = document.getElementById('ordersContainer');
    const searchInput = document.getElementById('searchInput');

    let allOrders = [];
    let activeTab = 'berjalan';

    const statusGroups = {
        berjalan: ['pending', 'confirmed', 'processing', 'shipped'],
        selesai: ['completed'],
        dibatalkan: ['cancelled']
    };

    const statusLabels = {
        pending: 'Menunggu Konfirmasi',
        confirmed: 'Dikonfirmasi',
        processing: 'Sedang Diproses',
        shipped: 'Sedang Dikirim',
        completed: 'Selesai',
        cancelled: 'Dibatalkan'
    };

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function rupiah(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(Number(value || 0));
    }

    function formatDate(value) {
        if (!value) return '-';

        return new Date(value).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function imageUrl(path) {
        if (!path) return '/images/romantic-velvet-roses.jpg';
        if (path.startsWith('http') || path.startsWith('/')) return path;
        if (path.startsWith('products/')) return '/storage/' + path;
        return '/' + path;
    }

    function showToast(message) {
        const toast = document.getElementById('toast');
        toast.textContent = message;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2500);
    }

    async function loadOrders() {
        if (!token) {
            ordersContainer.innerHTML = `
                <div class="empty">
                    <div class="emoji">🛍️</div>
                    <h3>Login terlebih dahulu</h3>
                    <p>Masuk untuk melihat riwayat pesananmu.</p>
                    <a href="/login" class="shop-btn">Login Sekarang</a>
                </div>
            `;
            return;
        }

        try {
            const response = await fetch('/api/orders', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Gagal mengambil pesanan.');
            }

            allOrders = result.data || [];
            renderOrders();
        } catch (error) {
            ordersContainer.innerHTML = `
                <div class="error">${escapeHtml(error.message)}</div>
            `;
        }
    }

    function renderOrders() {
        const keyword = searchInput.value.trim().toLowerCase();

        const filtered = allOrders.filter(order => {
            const status = order.status || 'pending';
            const belongsToTab = statusGroups[activeTab].includes(status);

            const products = (order.details || [])
                .map(detail => detail.product?.name || '')
                .join(' ');

            const searchable = [
                order.order_number,
                products,
                order.id
            ].join(' ').toLowerCase();

            return belongsToTab && searchable.includes(keyword);
        });

        if (!filtered.length) {
            const messages = {
                berjalan: 'Belum ada pesanan yang sedang berjalan.',
                selesai: 'Belum ada pesanan yang selesai.',
                dibatalkan: 'Belum ada pesanan yang dibatalkan.'
            };

            ordersContainer.innerHTML = `
                <div class="empty">
                    <div class="emoji">🌷</div>
                    <h3>Belum ada pesanan</h3>
                    <p>${messages[activeTab]}</p>
                    <a href="/katalog" class="shop-btn">Cari Buket</a>
                </div>
            `;
            return;
        }

        ordersContainer.innerHTML = filtered.map(order => {
            const status = order.status || 'pending';
            const details = order.details || [];
            const first = details[0] || {};
            const product = first.product || {};
            const productCount = details.length;
            const otherCount = Math.max(productCount - 1, 0);

            let buttons = '';

            if (status === 'shipped') {
                buttons = `
                    <button class="action-btn" onclick="trackOrder()">
                        Lacak Pesanan
                    </button>
                    <button class="action-btn primary" onclick="showToast('Konfirmasi penerimaan akan kita aktifkan setelah validasi pesanan disiapkan.')">
                        Pesanan Diterima
                    </button>
                `;
            } else if (status === 'completed') {
                buttons = `
                    <button class="action-btn" onclick="showToast('Fitur ulasan akan kita buat berikutnya 💗')">
                        ⭐ Beri Ulasan
                    </button>
                    <button class="action-btn primary" onclick="location.href='/katalog'">
                        Beli Lagi
                    </button>
                `;
            } else if (status === 'cancelled') {
                buttons = `
                    <button class="action-btn primary" onclick="location.href='/katalog'">
                        Beli Lagi
                    </button>
                `;
            } else {
                buttons = `
                    <button class="action-btn" onclick="showToast('Pesanan sedang diproses oleh penjual.')">
                        Lihat Status
                    </button>
                `;
            }

            return `
                <article class="order-card">
                    <div class="order-top">
                        <span class="order-date">
                            ${escapeHtml(formatDate(order.created_at))}
                            #${escapeHtml(order.order_number || order.id)}
                        </span>

                        <span class="status ${escapeHtml(status)}">
                            ● ${escapeHtml(statusLabels[status] || status)}
                        </span>
                    </div>

                    <div class="order-product">
                        <img
                            src="${escapeHtml(imageUrl(product.image))}"
                            alt="${escapeHtml(product.name || 'Buket Bloomify')}"
                            onerror="this.src='/images/romantic-velvet-roses.jpg'"
                        >

                        <div class="product-info">
                            <h3>${escapeHtml(product.name || 'Produk Bloomify')}</h3>
                            <p>
                                ${Number(first.quantity || 0)} Barang
                                ${otherCount ? '+ ' + otherCount + ' Barang lainnya' : ''}
                            </p>
                            <strong>${rupiah(order.total_amount)}</strong>
                        </div>
                    </div>

                    <div class="order-actions">
                        ${buttons}
                    </div>
                </article>
            `;
        }).join('');
    }

    function trackOrder() {
        showToast('Fitur pelacakan kurir akan kita sambungkan berikutnya 💗');
    }

    document.querySelectorAll('.tab').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });

            button.classList.add('active');
            activeTab = button.dataset.tab;
            renderOrders();
        });
    });

    searchInput.addEventListener('input', renderOrders);

    loadOrders();
</script>
</body>
</html>
