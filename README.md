# Bloomify

KELOMPOK 8
- Ananda Tasya — 0110224144
- Zahra Zaskia Aulia Putri — 0110124011
- Alifa Fazilatun Nisa — 0110224198
- Rahma Hervina Dwi Lestari — 0110124120


Aplikasi web e-commerce buket bunga berbasis Laravel 12, Vite, React, dan MySQL (Kelompok 8 — SIB Fullstack Web Developer, NF Academy).

## Fitur Utama
- Autentikasi & pembagian akses berbasis peran (`pembeli`/`buyer`, `penjual`/`seller`, `admin`, `courier`)
- Katalog produk, detail buket, keranjang belanja, dan alur pemesanan
- Manajemen produk, stok, dan status pesanan untuk penjual/admin
- Riwayat transaksi dan alur pengiriman

## Tech Stack
- Backend: PHP 8.2+, Laravel 12, MySQL
- Frontend: React, Vite, CSS/Blade (`resources/frontend`, `resources/views`)

## Cara Menjalankan di Lokal
1. Clone repositori :
 
   git clone <https://github.com/Ananda2735/bloomify)>
 - cd bloomify
 -  composer install
 -  npm install
 -  cp .env.example .env (atur koneksi database MYSQL di .env)
 - php artisan key:generate
 - php artisan migrate:fresh --seed
 - php artisan serve & npm run dev (jalanin server backend & frontend)

## Akun Uji
- penjual@bloomify.id
- pembeli@bloomify.id
- kurir@bloomify.id
- admin@bloomify.id
pw : password
   
