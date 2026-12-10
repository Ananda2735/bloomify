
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
            background: #fffaf8;
            color: #684b52;
            font-family: 'DM Sans', sans-serif;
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
            background: white;
            border-bottom: 1px solid #f2e7e4;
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
        window.location.replace('/login');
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
        if (value === null || value === undefined || value === '') {
            return '-';
        }

        if (typeof value === 'object') {
            if (Array.isArray(value)) {
                return value.map(item =>
                    typeof item === 'object'
                        ? JSON.stringify(item)
                        : String(item)
                ).join(', ');
            }

            return JSON.stringify(value);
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
                                ${columns.map(key => `
                                    <td>
                                        ${escapeHtml(formatValue(key, record[key]))}
                                    </td>
                                `).join('')}
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    async function loadDataPage(page) {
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
            const records = getRecords(result);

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

        window.location.replace('/login');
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

