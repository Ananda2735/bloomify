
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloomify - Bloom Your Special Moments</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #493b3d;
            background: #fffaf8;
            font-family: 'DM Sans', sans-serif;
        }
        .serif { font-family: 'Playfair Display', serif; }
        .navbar {
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            background: rgba(255,250,248,.96);
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid #f5e9e6;
        }
        .logo { font-size: 27px; font-weight: 700; color: #bd7184; }
        .nav-links { display: flex; gap: 32px; align-items: center; }
        .nav-links a { text-decoration: none; color: #69575a; font-size: 14px; }
        .nav-links a:hover { color: #bd7184; }
        .btn {
            display: inline-block;
            text-decoration: none;
            border-radius: 30px;
            padding: 13px 25px;
            font-weight: 600;
            font-size: 14px;
            transition: .2s;
        }
        .btn-primary { background: #bd7184; color: white; }
        .btn-primary:hover { background: #a95d72; transform: translateY(-2px); }
        .btn-outline { border: 1px solid #bd7184; color: #bd7184; }
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 50px;
            padding: 65px 9%;
            background: #f9e9e8;
            min-height: 530px;
        }
        .hero-tag {
            color: #ad6879;
            letter-spacing: 2px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5vw, 62px);
            line-height: 1.15;
            font-weight: 600;
            color: #684b52;
            margin: 18px 0;
        }
        .hero p { color: #806d70; line-height: 1.9; max-width: 470px; }
        .hero-image {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 48% 48% 18px 18px;
            box-shadow: 18px 18px 0 #e8c8c9;
        }
        .section { padding: 75px 8%; }
        .section-heading { text-align: center; margin-bottom: 38px; }
        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #684b52;
            margin: 10px 0;
        }
        .section-heading p { color: #927e80; font-size: 14px; }
        .categories, .products, .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        .category-card { text-align: center; }
        .category-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 16px;
        }
        .category-card h3 { color: #75535d; margin-top: 15px; }
        .product-card {
            background: white;
            border: 1px solid #f2e7e4;
            border-radius: 17px;
            overflow: hidden;
            transition: .25s;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px #d8bfc033; }
        .product-card img { width: 100%; height: 245px; object-fit: cover; }
        .product-info { padding: 18px; }
        .product-info h3 { margin: 0 0 8px; color: #684b52; }
        .product-info p { font-size: 13px; color: #927e80; }
        .price { color: #bd7184; font-weight: 700; margin: 13px 0; }
        .product-info a { text-decoration: none; color: #bd7184; font-size: 13px; font-weight: 700; }
        .features { grid-template-columns: repeat(3, 1fr); }
        .feature {
            background: white;
            border: 1px solid #f2e7e4;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
        }
        .feature .emoji { font-size: 30px; }
        .feature h3 { color: #75535d; }
        .feature p { color: #927e80; font-size: 13px; line-height: 1.7; }
        .cta {
            margin: 10px 8% 75px;
            background: #f4dfe0;
            padding: 48px 20px;
            text-align: center;
            border-radius: 20px;
        }
        .cta h2 { font-family: 'Playfair Display', serif; color: #684b52; font-size: 34px; }
        footer {
            background: #684b52;
            color: #fff4f1;
            padding: 38px 8%;
            text-align: center;
        }
        footer p { font-size: 13px; color: #f0dadd; }
        @media(max-width: 750px) {
            .navbar { padding: 0 5%; height: auto; min-height: 70px; flex-wrap: wrap; gap: 12px; }
            .nav-links { order: 3; width: 100%; justify-content: center; gap: 18px; padding-bottom: 15px; }
            .nav-links a { font-size: 12px; }
            .navbar .btn { padding: 10px 15px; }
            .hero { grid-template-columns: 1fr; padding: 45px 7%; gap: 30px; }
            .hero-image { height: 300px; }
            .section { padding: 55px 6%; }
            .categories, .products, .features { grid-template-columns: 1fr; }
            .category-card img { height: 240px; }
            .product-card img { height: 270px; }
            .section-heading h2 { font-size: 30px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/" class="logo serif" style="text-decoration:none;">Bloomify<span>✿</span></a>

        <div class="nav-links">
            <a href="/">Home</a>
            <a href="#categories">Kategori</a>
            <a href="#shop">Produk</a>
            <a href="#about">Tentang Kami</a>
            <a href="#contact">Kontak</a>
        </div>

        <a href="#login" class="btn btn-primary">Masuk / Daftar</a>
    </nav>

    <section class="hero">
        <div>
            <span class="hero-tag">Flowers for every moment</span>
            <h1>Give Love in Every <span style="color:#bd7184;">Bloom.</span></h1>
            <p>
                Setiap bunga punya cerita. Temukan bucket bunga cantik
                untuk menyampaikan perasaan, merayakan momen spesial,
                dan memberikan kebahagiaan kepada orang tersayang.
            </p>
            <br>
            <a href="#shop" class="btn btn-primary">Jelajahi Produk</a>
            <a href="#about" class="btn btn-outline" style="margin-left:8px;">Tentang Kami</a>
        </div>

        <div>
            <img class="hero-image"
                src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=1000"
                alt="Bucket bunga cantik">
        </div>
    </section>

    <section class="section" id="categories">
        <div class="section-heading">
            <span class="hero-tag">Find your favorite</span>
            <h2>Kategori Pilihan</h2>
            <p>Pilih rangkaian bunga sesuai momen spesialmu.</p>
        </div>

        <div class="categories">
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1494972308805-463bc619d34e?w=700" alt="Buket mawar">
                <h3>Rose Bouquet</h3>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?w=700" alt="Bunga pastel">
                <h3>Pastel Bouquet</h3>
            </div>
            <div class="category-card">
                <img src="https://images.unsplash.com/photo-1523438885200-e635ba2c371e?w=700" alt="Bunga spesial">
                <h3>Special Bouquet</h3>
            </div>
        </div>
    </section>

    <section class="section" id="shop" style="background:#fff3f0;">
        <div class="section-heading">
            <span class="hero-tag">Our collection</span>
            <h2>Produk Favorit</h2>
            <p>Rangkaian bunga pilihan untuk melengkapi hari istimewamu.</p>
        </div>

        <div class="products">
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=700" alt="Sweet Rose">
                <div class="product-info">
                    <h3>Sweet Rose</h3>
                    <p>Bucket mawar cantik dengan sentuhan elegan.</p>
                    <div class="price">Rp150.000</div>
                    <a href="#login">Lihat Produk →</a>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1494972308805-463bc619d34e?w=700" alt="Blush Romance">
                <div class="product-info">
                    <h3>Blush Romance</h3>
                    <p>Perpaduan warna lembut untuk orang tersayang.</p>
                    <div class="price">Rp185.000</div>
                    <a href="#login">Lihat Produk →</a>
                </div>
            </div>

            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1525310072745-f49212b5ac6d?w=700" alt="Pretty Bloom">
                <div class="product-info">
                    <h3>Pretty Bloom</h3>
                    <p>Rangkaian bunga manis untuk berbagai kesempatan.</p>
                    <div class="price">Rp200.000</div>
                    <a href="#login">Lihat Produk →</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="section-heading">
            <span class="hero-tag">Why Bloomify?</span>
            <h2>Lebih dari Sekadar Bunga</h2>
            <p>Kami ingin setiap pesanan menjadi pengalaman yang menyenangkan.</p>
        </div>

        <div class="features">
            <div class="feature">
                <div class="emoji">🌷</div>
                <h3>Bunga Berkualitas</h3>
                <p>Rangkaian bunga dipilih dan dibuat dengan penuh perhatian.</p>
            </div>
            <div class="feature">
                <div class="emoji">💌</div>
                <h3>Pesan Personal</h3>
                <p>Kirimkan ucapan spesial untuk orang yang kamu sayangi.</p>
            </div>
            <div class="feature">
                <div class="emoji">🚚</div>
                <h3>Pengiriman Mudah</h3>
                <p>Pantau proses pengiriman pesananmu dengan lebih praktis.</p>
            </div>
        </div>
    </section>

    <section class="cta">
        <span class="hero-tag">Make someone smile</span>
        <h2>Spread Happiness with Flowers</h2>
        <p style="color:#806d70;">Berikan hadiah kecil yang punya makna besar.</p>
        <a href="#shop" class="btn btn-primary">Temukan Bucket Favoritmu</a>
    </section>

    <footer id="contact">
        <div class="logo serif" style="color:#f5cbd2;">Bloomify ✿</div>
        <p>Bloom Your Special Moments.</p>
        <p>Website Pemesanan Bucket Bunga | Bloomify © 2026</p>
    </footer>

</body>
</html>
