
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Bloomify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                radial-gradient(circle at 12% 18%, rgba(255, 192, 224, 0.55) 0%, transparent 45%),
                radial-gradient(circle at 88% 75%, rgba(255, 182, 219, 0.35) 0%, transparent 50%),
                linear-gradient(180deg, #fdfbf9 0%, #f7f1ee 100%);
            color: #4a2341;
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        button, input, select, textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 5%;
            background: rgba(255, 249, 253, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1.5px solid rgba(197, 160, 125, 0.35);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font: bold 28px 'Playfair Display', serif;
            color: #bd7184;
        }

        .logout, .primary-btn {
            border: 0;
            background: #bd7184;
            color: white;
            padding: 11px 19px;
            border-radius: 25px;
            font-weight: 600;
        }

        .logout:hover, .primary-btn:hover {
            background: #a85e73;
        }

        .layout {
            display: grid;
            grid-template-columns: 245px minmax(0, 1fr);
            min-height: calc(100vh - 68px);
        }

        aside {
            background: white;
            border-right: 1px solid #f2e7e4;
            padding: 24px 15px;
        }

        .profile {
            padding: 17px;
            background: #fff4f2;
            border-radius: 15px;
            margin-bottom: 23px;
            overflow-wrap: anywhere;
        }

        .profile strong {
            display: block;
            margin-bottom: 5px;
        }

        .profile small {
            color: #bd7184;
        }

        .nav-title {
            font-size: 11px;
            color: #b49da2;
            font-weight: bold;
            padding: 10px;
            letter-spacing: 1px;
        }

        .nav-btn {
            width: 100%;
            text-align: left;
            padding: 12px;
            margin-bottom: 5px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #684b52;
            font-size: 14px;
        }

        .nav-btn:hover, .nav-btn.active {
            background: #f9e9e8;
            color: #ad6175;
        }

        main {
            padding: 32px;
            min-width: 0;
        }

        .welcome {
            background: #f9e9e8;
            border-radius: 20px;
            padding: 27px;
            margin-bottom: 22px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        h1 {
            margin: 12px 0;
            font-size: 30px;
        }

        .role {
            display: inline-block;
            padding: 7px 14px;
            background: white;
            color: #bd7184;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
        }

        .content {
            background: white;
            border: 1px solid #f2e7e4;
            border-radius: 18px;
            padding: 24px;
            min-height: 320px;
        }

        .content-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .content h2 {
            color: #bd7184;
            margin: 0;
        }

        .muted {
            color: #9c858b;
            font-size: 13px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
            gap: 13px;
            margin-bottom: 20px;
        }

        .stat {
            padding: 20px;
            border: 1px solid #f2e7e4;
            background: #fffaf8;
            border-radius: 15px;
        }

        .stat span {
            font-size: 13px;
            color: #9c858b;
        }

        .stat strong {
            display: block;
            color: #bd7184;
            font-size: 26px;
            margin-top: 8px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 500px;
        }

        th, td {
            text-align: left;
            padding: 13px 11px;
            border-bottom: 1px solid #f2e7e4;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            color: #ad6175;
            background: #fff4f2;
        }

        .empty {
            padding: 35px 15px;
            text-align: center;
            background: #fffaf8;
            border-radius: 12px;
            color: #9c858b;
        }

        .notice {
            padding: 13px;
            background: #fff4f2;
            border-radius: 10px;
            margin: 12px 0;
            font-size: 13px;
        }

        .error {
            color: #b64242;
        }

        .loading {
            color: #ad6175;
            padding: 20px 0;
        }

        .refresh-btn {
            border: 1px solid #e8cbd0;
            background: white;
            color: #ad6175;
            padding: 9px 15px;
            border-radius: 20px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            background: #fff0f1;
            color: #ad6175;
            border-radius: 15px;
            font-size: 11px;
        }

        @media (max-width: 750px) {
            .layout {
                grid-template-columns: 1fr;
            }

            aside {
                border-right: 0;
                border-bottom: 1px solid #f2e7e4;
            }

            main {
                padding: 18px 13px;
            }

            .welcome {
                padding: 21px;
            }

            h1 {
                font-size: 25px;
            }

            .logo {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Bloomify ✿</div>
    <button class="logout" id="logoutButton">Keluar</button>
</header>

<div class="layout">

    <aside>
        <div class="profile">
            <strong id="sideName">Memuat pengguna...</strong>
            <small id="sideRole">Pengguna Bloomify</small>
        </div>

        <div class="nav-title">MENU UTAMA</div>
        <nav id="navigation"></nav>
    </aside>

    <main>

        <section class="welcome">
            <span class="role" id="userRole">MEMUAT...</span>
            <h1>Selamat Datang, <span id="userName">...</span>!</h1>
            <p>Selamat beraktivitas dan temukan keindahan bersama Bloomify.</p>
        </section>

        <section class="content" id="content">
            <div class="loading">Menyiapkan Dashboard Bloomify...</div>
        </section>

    </main>

</div>

<script>
(() => {
    'use strict';

    const token = localStorage.getItem('bloomify_token');
    let user = null;

    try {
        user = JSON.parse(localStorage.getItem('bloomify_user'));
    } catch (error) {
        user = null;
    }

    if (!token || !user || !user.role) {
        localStorage.removeItem('bloomify_token');
        localStorage.removeItem('bloomify_user');
        window.location.replace('/');
        return;
    }

    const role = String(user.role).toLowerCase();

    const menus = {
        admin: [
            ['overview', '🏠 Dashboard'],
            ['users', '👥 Pengguna'],
            ['categories', '🌸 Kategori'],
            ['products', '🌷 Produk'],
            ['orders', '📦 Semua Pesanan'],
            ['payments', '💳 Pembayaran'],
            ['deliveries', '🚚 Pengiriman'],
            ['messages', '💬 Chat']
        ],

        seller: [
            ['overview', '🏠 Dashboard'],
            ['products', '🌷 Produk Saya'],
            ['categories', '🌸 Kategori'],
            ['orders', '📦 Pesanan Masuk'],
            ['payments', '💳 Pembayaran'],
            ['messages', '💬 Chat']
        ],

        buyer: [
            ['overview', '🏠 Dashboard'],
            ['products', '🌷 Belanja Produk'],
            ['cart', '🛒 Keranjang'],
            ['orders', '📦 Pesanan Saya'],
            ['payments', '💳 Pembayaran'],
            ['messages', '💬 Chat']
        ],

        courier: [
            ['overview', '🏠 Dashboard'],
            ['deliveries', '🚚 Tugas Pengiriman'],
            ['orders', '📦 Informasi Pesanan']
        ]
    };

    const pageTitles = {
        overview: 'Dashboard',
        users: 'Manajemen Pengguna',
        categories: 'Manajemen Kategori',
        products: 'Manajemen Produk',
        orders: 'Daftar Pesanan',
        payments: 'Pembayaran',
        deliveries: 'Pengiriman',
        cart: 'Keranjang Belanja',
        messages: 'Chat'
    };

    const endpoints = {
        users: '/users',
        categories: '/categories',
        products: '/products',
        orders: '/orders',
        payments: '/payments',
        deliveries: '/deliveries',
        cart: '/cart',
        messages: '/messages'
    };

    const navigation = document.getElementById('navigation');
    const content = document.getElementById('content');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char]));
    }

    function displayUser() {
        const name = user.name || 'Pengguna Bloomify';
        const formattedRole = role.toUpperCase();

        document.getElementById('userName').textContent = name;
        document.getElementById('sideName').textContent = name;
        document.getElementById('userRole').textContent = formattedRole;
        document.getElementById('sideRole').textContent = formattedRole;
    }

    function createNavigation() {
        const roleMenus = menus[role] || menus.buyer;

        navigation.innerHTML = roleMenus.map((item, index) => `
            <button
                class="nav-btn ${index === 0 ? 'active' : ''}"
                data-page="${item[0]}"
                type="button"
            >
                ${item[1]}
            </button>
        `).join('');

        navigation.querySelectorAll('.nav-btn').forEach(button => {
            button.addEventListener('click', () => {
                navigation.querySelectorAll('.nav-btn').forEach(item => {
                    item.classList.remove('active');
                });

                if (role === 'buyer') {
                    if (button.dataset.page === 'products') {
                        window.location.href = '/katalog';
                        return;
                    }
                    if (button.dataset.page === 'cart') {
                        window.location.href = '/keranjang';
                        return;
                    }
                    if (button.dataset.page === 'orders') {
                        window.location.href = '/pesanan';
                        return;
                    }
                }

                button.classList.add('active');
                loadPage(button.dataset.page);
            });
        });
    }

    async function apiRequest(endpoint, options = {}) {
        const response = await fetch('/api' + endpoint, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token,
                ...(options.headers || {})
            }
        });

        let result = {};

        try {
            result = await response.json();
        } catch (error) {
            result = {};
        }

        if (!response.ok) {
            throw new Error(
                result.message || 'Terjadi kesalahan saat mengambil data.'
            );
        }

        return result;
    }

    function getRecords(result) {
        if (Array.isArray(result)) return result;
        if (Array.isArray(result.data)) return result.data;
        if (Array.isArray(result.data?.data)) return result.data.data;
        if (Array.isArray(result.users)) return result.users;
        if (Array.isArray(result.products)) return result.products;
        if (Array.isArray(result.orders)) return result.orders;
        if (Array.isArray(result.messages)) return result.messages;
        if (Array.isArray(result.deliveries)) return result.deliveries;
        if (Array.isArray(result.categories)) return result.categories;
        if (Array.isArray(result.payments)) return result.payments;
        if (Array.isArray(result.items)) return result.items;

        return [];
    }

    function renderOverview() {
        const overviewMenus = menus[role] || menus.buyer;

        const availablePages = overviewMenus
            .filter(item => item[0] !== 'overview')
            .map(item => `
                <div class="stat">
                    <span>${escapeHtml(item[1])}</span>
                    <strong>›</strong>
                    <button class="refresh-btn" data-open="${item[0]}">
                        Buka halaman
                    </button>
                </div>
            `).join('');

        content.innerHTML = `
            <div class="content-head">
                <div>
                    <h2>Ringkasan Dashboard</h2>
                    <p class="muted">Selamat datang di halaman utama Bloomify.</p>
                </div>
            </div>

            <div class="notice">
                Halo, ${escapeHtml(user.name || 'Pengguna Bloomify')}!
                Kamu login sebagai ${escapeHtml(role)}.
            </div>

            <h3>Menu Aktivitas</h3>
            <div class="stats">
                ${availablePages}
            </div>

            <p class="muted">
                Gunakan menu di sebelah kiri untuk mengakses fitur Bloomify.
            </p>
        `;

        content.querySelectorAll('[data-open]').forEach(button => {
            button.addEventListener('click', () => {
                const page = button.dataset.open;

                navigation.querySelectorAll('.nav-btn').forEach(item => {
                    item.classList.toggle('active', item.dataset.page === page);
                });

                loadPage(page);
            });
        });
    }

    function formatValue(key, value) {
        if (key === 'delivery' && (value === null || value === undefined || value === '')) {
            return 'Kurir Bloomify (Siap Antar)';
        }

        if (value === null || value === undefined || value === '') {
            return '-';
        }

        if (typeof value === 'object') {
            if (Array.isArray(value)) {
                return value.map(item => {
                    if (typeof item === 'object' && item !== null) {
                        if (item.product && item.product.name) {
                            return `${item.product.name} (${item.quantity || 1}x)`;
                        }
                        return item.name || item.title || item.order_number || '-';
                    }
                    return String(item);
                }).join(', ');
            }

            if (value.payment_method || value.payment_status) {
                return `${value.payment_method || '-'} (${value.payment_status || 'pending'})`;
            }
            if (value.courier || value.delivery_status) {
                return `${value.courier || 'Kurir'} (${value.delivery_status || 'pending'})`;
            }

            return value.name || value.title || value.email || value.order_number || '-';
        }

        if (
            ['price', 'total_amount', 'amount'].includes(key.toLowerCase()) &&
            !isNaN(Number(value))
        ) {
            return 'Rp ' + Number(value).toLocaleString('id-ID');
        }

        return String(value);
    }

    function renderTable(records) {
        if (!records.length) {
            return `
                <div class="empty">
                    <h3>Belum Ada Data</h3>
                    <p>Data belum tersedia untuk halaman ini.</p>
                </div>
            `;
        }

        const ignored = ['created_at', 'updated_at', 'deleted_at'];

        const columns = Object.keys(records[0]).filter(key =>
            !ignored.includes(key)
        );

        return `
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            ${columns.map(key => `
                                <th>${escapeHtml(key.replaceAll('_', ' ').toUpperCase())}</th>
                            `).join('')}
                        </tr>
                    </thead>

                    <tbody>
                        ${records.map(record => `
                            <tr>
                                ${columns.map(key => {
                                    if (key === 'status' && record.order_number && role !== 'buyer') {
                                        if (role === 'courier') {
                                            if (window.activeCourierPage !== 'deliveries') {
                                                if (key === 'delivery' && record.order_number) {
                                        const proofs = JSON.parse(localStorage.getItem('bloomify_delivery_proofs') || '{}');
                                        const hasProof = Boolean(proofs[record.id]);
                                        return `
                                            <td>
                                                <div>${escapeHtml(formatValue(key, record[key]))}</div>
                                                ${hasProof ? `<button type="button" onclick="viewDeliveryProof(${record.id})" style="margin-top:6px; padding:4px 10px; border-radius:8px; border:1px solid #e57bb2; background:#fdfbf9; color:#8c4a7b; font-size:11px; font-weight:600; cursor:pointer;">🖼️ Lihat Bukti</button>` : ''}
                                            </td>
                                        `;
                                    }
                                    return `<td>${escapeHtml(formatValue(key, record[key]))}</td>`;
                                            }
                                            return `
                                                <td>
                                                    <div style="display:flex; flex-direction:column; gap:6px;">
                                                        <select onchange="updateOrderStatus(${record.id}, this.value, this)" style="padding:6px 10px; border-radius:8px; border:1px solid #e2c6da; background:#fff; color:#4a2341; font-size:12px; font-weight:600; cursor:pointer;">
                                                            <option value="" disabled ${!['shipped', 'completed'].includes(record.status) ? 'selected' : ''}>Pilih Status Kurir</option>
                                                            <option value="shipped" ${record.status === 'shipped' ? 'selected' : ''}>🚚 Dalam Perjalanan (shipped)</option>
                                                            <option value="completed" ${record.status === 'completed' ? 'selected' : ''}>✅ Selesai Mengirim (completed)</option>
                                                        </select>
                                                        <label style="display:inline-block; padding:5px 10px; border-radius:8px; background:#fdf6fb; border:1px dashed #70435a; color:#8c4a7b; font-size:11px; font-weight:600; cursor:pointer; text-align:center;">
                                                            📷 Upload Bukti Terima
                                                            <input type="file" accept="image/*" style="display:none;" onchange="handleProofUpload(${record.id}, this)">
                                                        </label>
                                                        <label style="display:inline-block; padding:5px 10px; border-radius:8px; background:#fdfbf9; border:1px solid #e57bb2; color:#8c4a7b; font-size:11px; font-weight:600; cursor:pointer; text-align:center;">
                                                            📸 Buka Kamera
                                                            <input type="file" accept="image/*" capture="environment" style="display:none;" onchange="handleProofUpload(${record.id}, this)">
                                                        </label>
                                                        <button type="button" onclick="pickDelivery(${record.id}, this)" style="padding:6px 10px; border-radius:8px; border:none; background:${record.status === 'shipped' ? '#16803c' : '#8c4a7b'}; color:#fff; font-size:11px; font-weight:600; cursor:pointer;">
                                                            ${record.status === 'shipped' ? '✅ Sedang Diantar' : '🚚 Pilih & Antar'}
                                                        </button>
                                                    </div>
                                                </td>
                                            `;
                                        }
                                        const statuses = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
                                        return `
                                            <td>
                                                <select onchange="updateOrderStatus(${record.id}, this.value, this)" style="padding:6px 10px; border-radius:8px; border:1px solid #e2c6da; background:#fff; color:#4a2341; font-size:12px; font-weight:600; cursor:pointer;">
                                                    ${statuses.map(s => `<option value="${s}" ${record.status === s ? 'selected' : ''}>${s}</option>`).join('')}
                                                </select>
                                            </td>
                                        `;
                                    }
                                    if (key === 'delivery' && record.order_number) {
                                        const proofs = JSON.parse(localStorage.getItem('bloomify_delivery_proofs') || '{}');
                                        const hasProof = Boolean(proofs[record.id]);
                                        return `
                                            <td>
                                                <div>${escapeHtml(formatValue(key, record[key]))}</div>
                                                ${hasProof ? `<button type="button" onclick="viewDeliveryProof(${record.id})" style="margin-top:6px; padding:4px 10px; border-radius:8px; border:1px solid #e57bb2; background:#fdfbf9; color:#8c4a7b; font-size:11px; font-weight:600; cursor:pointer;">🖼️ Lihat Bukti</button>` : ''}
                                            </td>
                                        `;
                                    }
                                    return `<td>${escapeHtml(formatValue(key, record[key]))}</td>`;
                                }).join('')}
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    async function loadDataPage(page) {
        window.activeCourierPage = page;
        const title = pageTitles[page] || 'Data Bloomify';

        content.innerHTML = `
            <div class="content-head">
                <div>
                    <h2>${escapeHtml(title)}</h2>
                    <p class="muted">Informasi ${escapeHtml(title.toLowerCase())} Bloomify.</p>
                </div>

                <button class="refresh-btn" id="refreshButton">
                    ↻ Muat Ulang
                </button>
            </div>

            <div class="loading">Mengambil data...</div>
        `;

        document.getElementById('refreshButton').addEventListener('click', () => {
            loadDataPage(page);
        });

        try {
            const result = await apiRequest(endpoints[page]);
            let records = getRecords(result);
            if (role === 'courier' && page === 'deliveries' && records.length === 0) {
                const ordersResult = await apiRequest('/orders');
                records = getRecords(ordersResult).filter(r => r.status !== 'cancelled');
            }

            const courierBanner = (role === 'courier' && page === 'deliveries') ? `
                <div style="background:#fdf6fb; border:1px solid #f2ddef; border-radius:16px; padding:16px 20px; margin-bottom:16px; display:flex; flex-wrap:wrap; gap:16px; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:46px; height:46px; border-radius:50%; background:linear-gradient(135deg, #e57bb2, #8c4a7b); color:#fff; display:flex; align-items:center; justify-content:center; font-size:20px;">🚚</div>
                        <div>
                            <div style="font-size:11px; font-weight:700; color:#8c4a7b; text-transform:uppercase;">Profil Kurir</div>
                            <div style="font-size:15px; font-weight:700; color:#4a2341;">${escapeHtml(user.name || 'Courier Bloomify')}</div>
                            <div style="font-size:12px; color:#6c4f65;">${escapeHtml(user.email || '-')}</div>
                        </div>
                    </div>
                    <span style="background:#e6f8ec; color:#16803c; font-size:12px; font-weight:600; padding:6px 14px; border-radius:999px;">● Siap Mengantar</span>
                </div>
            ` : '';

            content.innerHTML = `
                <div class="content-head">
                    <div>
                        <h2>${escapeHtml(title)}</h2>
                        <p class="muted">Data terbaru dari sistem Bloomify.</p>
                    </div>

                    <button class="refresh-btn" id="refreshButton">
                        ↻ Muat Ulang
                    </button>
                </div>

                ${courierBanner}

                <div class="notice">
                    Jumlah data: <strong>${records.length}</strong>
                </div>

                ${renderTable(records)}
            `;

            document.getElementById('refreshButton').addEventListener('click', () => {
                loadDataPage(page);
            });

        } catch (error) {
            content.innerHTML = `
                <div class="content-head">
                    <h2>${escapeHtml(title)}</h2>
                </div>

                <div class="notice error">
                    ${escapeHtml(error.message)}
                </div>

                <button class="refresh-btn" id="retryButton">
                    Coba Lagi
                </button>
            `;

            document.getElementById('retryButton').addEventListener('click', () => {
                loadDataPage(page);
            });
        }
    }

    function loadPage(page) {
        if (page === 'overview') {
            renderOverview();
            return;
        }

        if (endpoints[page]) {
            loadDataPage(page);
            return;
        }

        content.innerHTML = `
            <div class="empty">
                <h3>Halaman Tidak Ditemukan</h3>
                <p>Menu yang dipilih belum tersedia.</p>
            </div>
        `;
    }

    async function updateOrderStatus(orderId, newStatus, selectEl) {
        selectEl.disabled = true;
        try {
            await apiRequest('/orders/' + orderId, {
                method: 'PUT',
                body: JSON.stringify({ status: newStatus })
            });
            selectEl.style.borderColor = '#22c55e';
        } catch (error) {
            alert('Gagal mengubah status: ' + error.message);
        } finally {
            selectEl.disabled = false;
        }
    }

    async function pickDelivery(orderId, btnEl) {
        btnEl.disabled = true;
        btnEl.textContent = 'Memproses...';
        try {
            await apiRequest('/orders/' + orderId, {
                method: 'PUT',
                body: JSON.stringify({ status: 'shipped' })
            });
            btnEl.textContent = '✅ Sedang Diantar';
            btnEl.style.background = '#16803c';
        } catch (error) {
            alert('Gagal memilih pengiriman: ' + error.message);
            btnEl.textContent = '🚚 Pilih & Antar';
        } finally {
            btnEl.disabled = false;
        }
    }

    function handleProofUpload(orderId, inputEl) {
        const file = inputEl.files && inputEl.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            const proofs = JSON.parse(localStorage.getItem('bloomify_delivery_proofs') || '{}');
            proofs[orderId] = {
                name: file.name,
                dataUrl: e.target.result,
                time: new Date().toLocaleString('id-ID')
            };
            localStorage.setItem('bloomify_delivery_proofs', JSON.stringify(proofs));
            const label = inputEl.parentElement;
            label.innerHTML = '✅ Bukti Tersimpan';
            label.style.borderColor = '#22c55e';
            label.style.color = '#15803d';
        };
        reader.readAsDataURL(file);
    }

    function viewDeliveryProof(orderId) {
        const proofs = JSON.parse(localStorage.getItem('bloomify_delivery_proofs') || '{}');
        const proof = proofs[orderId];
        if (!proof) {
            alert('Belum ada foto bukti pengiriman untuk pesanan ini.');
            return;
        }
        const modal = document.createElement('div');
        modal.style.cssText = 'position:fixed; inset:0; background:rgba(74,35,65,0.5); backdrop-filter:blur(6px); display:flex; align-items:center; justify-content:center; z-index:9999; padding:20px;';
        modal.innerHTML = `
            <div style="background:#fff; border-radius:24px; max-width:420px; width:100%; padding:24px; text-align:center; border:1.5px solid rgba(197, 160, 125, 0.35); box-shadow:0 20px 45px rgba(140,74,123,0.25);">
                <h3 style="margin:0 0 6px; color:#4a2341; font-size:18px;">📷 Bukti Pengiriman</h3>
                <p style="margin:0 0 14px; font-size:12px; color:#8c4a7b;">Pesanan #${orderId} &bull; ${escapeHtml(proof.time || '')}</p>
                <img src="${proof.dataUrl}" alt="Bukti Pengiriman" style="width:100%; max-height:320px; object-fit:contain; border-radius:14px; border:1px solid #f2ddef; margin-bottom:16px;">
                <button onclick="this.closest('div').parentElement.remove()" style="width:100%; padding:11px; border:none; border-radius:999px; background:#8c4a7b; color:#fff; font-weight:600; cursor:pointer;">Tutup</button>
            </div>
        `;
        document.body.appendChild(modal);
    }

    window.pickDelivery = pickDelivery;
    window.updateOrderStatus = updateOrderStatus;
    window.handleProofUpload = handleProofUpload;
    window.viewDeliveryProof = viewDeliveryProof;

    async function logout() {
        try {
            await apiRequest('/logout', {
                method: 'POST'
            });
        } catch (error) {
            console.warn('Logout API:', error.message);
        }

        localStorage.removeItem('bloomify_token');
        localStorage.removeItem('bloomify_user');

        window.location.replace('/');
    }

    document.getElementById('logoutButton')
        .addEventListener('click', logout);

    displayUser();
    createNavigation();
    loadPage('overview');

})();
</script>

</body>
</html>

