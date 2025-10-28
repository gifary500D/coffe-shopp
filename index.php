<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warkop TVB - Kopi Terbaik di Kota Binjai</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-brand i {
            margin-right: 0.5rem;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .navbar-menu a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .navbar-menu a:hover {
            color: #f39c12;
        }

        .btn-login, .btn-logout {
            background: #f39c12;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            text-decoration: none !important;
            color: white !important;
        }

        .navbar-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .navbar-toggle span {
            width: 25px;
            height: 3px;
            background: white;
            margin: 3px 0;
            transition: 0.3s;
        }

        /* Hero Section */
        .hero {
            margin-top: 80px;
            min-height: 500px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .slider-container {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .slide {
            display: none;
            padding: 4rem 0;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .slide.active {
            display: flex;
        }

        .slide-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .slide-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .btn-primary {
            background: #f39c12;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1rem;
            transition: background 0.3s;
        }

        .btn-primary:hover {
            background: #e67e22;
        }

        .slider-controls {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
        }

        .slider-controls button {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 10px 15px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.2rem;
            transition: background 0.3s;
        }

        .slider-controls button:hover {
            background: rgba(255,255,255,0.3);
        }

        .slider-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.5);
            cursor: pointer;
            transition: background 0.3s;
        }

        .dot.active {
            background: white;
        }

        /* Sections */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #f39c12;
        }

        .bestseller, .menu-section, .about, .contact {
            padding: 5rem 0;
        }

        .promo {
            padding: 5rem 0;
            background: #f8f9fa;
        }

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .menu-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .menu-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .menu-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .menu-card:hover .menu-image img {
            transform: scale(1.05);
        }

        .menu-info {
            padding: 1.5rem;
        }

        .menu-category {
            background: #f39c12;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: bold;
        }

        .menu-info h3 {
            margin: 1rem 0 0.5rem 0;
            font-size: 1.3rem;
            color: #2c3e50;
        }

        .menu-info p {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .menu-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: #f39c12;
        }

        /* Menu Filter */
        .menu-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .filter-btn {
            background: #ecf0f1;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }

        .filter-btn.active, .filter-btn:hover {
            background: #f39c12;
            color: white;
        }

        /* Promo Grid */
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .promo-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .promo-card:hover {
            transform: translateY(-5px);
        }

        .promo-image {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }

        .promo-content {
            padding: 1.5rem;
        }

        .promo-content h3 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-size: 1.2rem;
        }

        .promo-content p {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .promo-period {
            background: #f8f9fa;
            padding: 0.75rem;
            border-radius: 5px;
            font-size: 0.9rem;
            color: #666;
        }

        /* About Section */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-text h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .about-text p {
            margin-bottom: 1.5rem;
            color: #666;
            line-height: 1.8;
        }

        .about-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .feature {
            text-align: center;
            padding: 1.5rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .feature i {
            font-size: 3rem;
            color: #f39c12;
            margin-bottom: 1rem;
        }

        .feature h4 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .about-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* Contact Section */
        .contact {
            background: #f8f9fa;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .contact-item i {
            font-size: 1.5rem;
            color: #f39c12;
            margin-top: 0.25rem;
        }

        .contact-item h4 {
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .contact-item p {
            color: #666;
            line-height: 1.5;
        }

        .contact-map iframe {
            width: 100%;
            height: 300px;
            border: none;
            border-radius: 10px;
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3, .footer-section h4 {
            margin-bottom: 1rem;
            color: #f39c12;
        }

        .footer-section p {
            margin-bottom: 1rem;
            color: #bdc3c7;
            line-height: 1.6;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: #f39c12;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #34495e;
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
        }

        .social-links a:hover {
            background: #f39c12;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
        }

        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            grid-column: 1 / -1;
            padding: 2rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .navbar-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: #2c3e50;
                flex-direction: column;
                padding: 1rem;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }

            .navbar-menu.active {
                display: flex;
            }

            .navbar-menu a {
                padding: 0.5rem 0;
                border-bottom: 1px solid #34495e;
            }

            .navbar-toggle {
                display: flex;
            }

            .hero {
                margin-top: 70px;
                min-height: 400px;
                padding: 2rem 0;
            }

            .slide-content h1 {
                font-size: 2rem;
            }

            .slide-content p {
                font-size: 1rem;
            }

            .btn-primary {
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .promo-grid {
                grid-template-columns: 1fr;
            }

            .about-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .about-text h2 {
                font-size: 2rem;
            }

            .about-features {
                grid-template-columns: 1fr;
            }

            .contact-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .menu-filter {
                justify-content: center;
                gap: 0.5rem;
            }

            .filter-btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .slider-controls {
                display: none;
            }

            .container {
                padding: 0 15px;
            }

            .bestseller, .menu-section, .about, .contact, .promo {
                padding: 3rem 0;
            }
        }

        @media (max-width: 480px) {
            .slide-content h1 {
                font-size: 1.8rem;
            }

            .section-title {
                font-size: 1.8rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .menu-card {
                margin: 0 auto;
                max-width: 350px;
            }

            .hero {
                min-height: 350px;
            }

            .about-image img {
                height: 250px;
            }

            .contact-map iframe {
                height: 250px;
            }
        }

        /* Utility Classes */
        .text-center {
            text-align: center;
        }

        .mt-2 {
            margin-top: 2rem;
        }

        .mb-2 {
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <i class="fas fa-coffee"></i>
                <span>Coffee Shop</span>
            </div>
            <div class="navbar-menu" id="navbar-menu">
                <a href="#home">Beranda</a>
                <a href="#menu">Menu</a>
                <a href="#promo">Promo</a>
                <a href="#about">Tentang</a>
                <a href="#contact">Kontak</a>
                <a href="#" class="btn-login">Login</a>
            </div>
            <div class="navbar-toggle" id="navbar-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="slider-container">
            <div class="slide active">
                <div class="slide-content">
                    <h1>Selamat Datang di Warkop TVB</h1>
                    <p>Nikmati kopi terbaik dengan suasana yang nyaman dan pelayanan terbaik di Kota Binjai</p>
                    <a href="#menu" class="btn-primary">Lihat Menu</a>
                </div>
            </div>
            <div class="slide">
                <div class="slide-content">
                    <h1>Kopi Berkualitas Tinggi</h1>
                    <p>Dibuat dari biji kopi pilihan terbaik dengan proses yang sempurna</p>
                    <a href="#menu" class="btn-primary">Pesan Sekarang</a>
                </div>
            </div>
            <div class="slide">
                <div class="slide-content">
                    <h1>Promo Spesial</h1>
                    <p>Dapatkan penawaran menarik setiap harinya</p>
                    <a href="#promo" class="btn-primary">Lihat Promo</a>
                </div>
            </div>
        </div>
        
        <div class="slider-controls">
            <button class="prev-slide"><i class="fas fa-chevron-left"></i></button>
            <button class="next-slide"><i class="fas fa-chevron-right"></i></button>
        </div>
        
        <div class="slider-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </section>

    <!-- Best Seller Section -->
    <section class="bestseller">
        <div class="container">
            <h2 class="section-title">Menu Best Seller</h2>
            <div class="menu-grid">
                <div class="menu-card">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-coffee" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <h3>Cappuccino</h3>
                        <p>Kopi espresso dengan susu steamed yang creamy dan foam yang lembut</p>
                        <div class="menu-price">Rp 25.000</div>
                    </div>
                </div>
                <div class="menu-card">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #654321 0%, #8B4513 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-coffee" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <h3>Espresso</h3>
                        <p>Kopi hitam murni dengan rasa yang kuat dan aroma yang menggugah selera</p>
                        <div class="menu-price">Rp 20.000</div>
                    </div>
                </div>
                <div class="menu-card">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #A0522D 0%, #CD853F 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-coffee" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <h3>Caffe Latte</h3>
                        <p>Perpaduan sempurna antara espresso dan susu yang menghasilkan rasa yang lembut</p>
                        <div class="menu-price">Rp 30.000</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Promo Section -->
    <section id="promo" class="promo">
        <div class="container">
            <h2 class="section-title">Promo Spesial</h2>
            <div class="promo-grid">
                <div class="promo-card">
                    <div class="promo-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-percentage" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="promo-content">
                        <h3>Diskon 20% Menu Coffee</h3>
                        <p>Nikmati diskon 20% untuk semua menu coffee setiap hari Senin - Jumat</p>
                        <div class="promo-period">
                            <strong>Berlaku:</strong><br>
                            Senin - Jumat, 08:00 - 17:00
                        </div>
                    </div>
                </div>
                <div class="promo-card">
                    <div class="promo-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-heart" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="promo-content">
                        <h3>Buy 2 Get 1 Free</h3>
                        <p>Beli 2 minuman apapun dan dapatkan 1 minuman gratis setiap weekend</p>
                        <div class="promo-period">
                            <strong>Berlaku:</strong><br>
                            Sabtu - Minggu, sepanjang hari
                        </div>
                    </div>
                </div>
                <div class="promo-card">
                    <div class="promo-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-gift" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="promo-content">
                        <h3>Happy Hour</h3>
                        <p>Dapatkan diskon 15% untuk semua menu makanan dan minuman</p>
                        <div class="promo-period">
                            <strong>Berlaku:</strong><br>
                            Setiap hari, 15:00 - 17:00
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="menu-section">
        <div class="container">
            <h2 class="section-title">Menu Lengkap</h2>
            <div class="menu-filter">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="coffee">Coffee</button>
                <button class="filter-btn" data-filter="non_coffee">Non Coffee</button>
                <button class="filter-btn" data-filter="food">Makanan</button>
                <button class="filter-btn" data-filter="snack">Snack</button>
            </div>
            <div class="menu-grid" id="menu-grid">
                <!-- Coffee Items -->
                <div class="menu-card" data-category="coffee">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #8B4513 0%, #D2691E 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-coffee" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Coffee</span>
                        <h3>Americano</h3>
                        <p>Kopi hitam dengan rasa yang kuat dan aroma yang menggugah selera</p>
                        <div class="menu-price">Rp 22.000</div>
                    </div>
                </div>
                <div class="menu-card" data-category="coffee">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #654321 0%, #8B4513 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-coffee" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Coffee</span>
                        <h3>Macchiato</h3>
                        <p>Espresso dengan sedikit susu steamed dan foam yang lembut</p>
                        <div class="menu-price">Rp 28.000</div>
                    </div>
                </div>
                <!-- Non Coffee Items -->
                <div class="menu-card" data-category="non_coffee">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-glass-water" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Non Coffee</span>
                        <h3>Chocolate</h3>
                        <p>Minuman coklat hangat yang creamy dan lezat</p>
                        <div class="menu-price">Rp 25.000</div>
                    </div>
                </div>
                <div class="menu-card" data-category="non_coffee">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #4ECDC4 0%, #44A08D 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-leaf" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Non Coffee</span>
                        <h3>Green Tea</h3>
                        <p>Teh hijau segar dengan antioksidan tinggi</p>
                        <div class="menu-price">Rp 18.000</div>
                    </div>
                </div>
                <!-- Food Items -->
                <div class="menu-card" data-category="food">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #FFB347 0%, #FFCC5C 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-bread-slice" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Food</span>
                        <h3>Roti Bakar</h3>
                        <p>Roti bakar dengan selai dan mentega yang lezat</p>
                        <div class="menu-price">Rp 15.000</div>
                    </div>
                </div>
                <div class="menu-card" data-category="food">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #FFA726 0%, #FF7043 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-utensils" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Food</span>
                        <h3>Nasi Goreng</h3>
                        <p>Nasi goreng spesial dengan telur dan sayuran</p>
                        <div class="menu-price">Rp 35.000</div>
                    </div>
                </div>
                <!-- Snack Items -->
                <div class="menu-card" data-category="snack">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #AB47BC 0%, #8E24AA 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-cookie-bite" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Snack</span>
                        <h3>Cookies</h3>
                        <p>Cookies coklat yang renyah dan manis</p>
                        <div class="menu-price">Rp 12.000</div>
                    </div>
                </div>
                <div class="menu-card" data-category="snack">
                    <div class="menu-image">
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #5C6BC0 0%, #3F51B5 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-pizza-slice" style="font-size: 3rem; color: white;"></i>
                        </div>
                    </div>
                    <div class="menu-info">
                        <span class="menu-category">Snack</span>
                        <h3>Pizza Mini</h3>
                        <p>Pizza mini dengan topping keju dan sayuran</p>
                        <div class="menu-price">Rp 20.000</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Tentang Warkop TVB</h2>
                    <p>Warkop TVB adalah tempat terbaik untuk menikmati kopi berkualitas tinggi dengan suasana yang nyaman dan pelayanan yang ramah. Kami menggunakan biji kopi pilihan yang dipanggang dengan sempurna untuk memberikan cita rasa yang tak terlupakan.</p>
                    <p>Dengan menu yang beragam mulai dari espresso, cappuccino, latte, hingga berbagai makanan ringan, kami berkomitmen memberikan pengalaman terbaik bagi setiap pelanggan yang datang ke Warkop TVB.</p>
                    <div class="about-features">
                        <div class="feature">
                            <i class="fas fa-coffee"></i>
                            <h4>Kopi Berkualitas</h4>
                            <p>Biji kopi pilihan terbaik</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-heart"></i>
                            <h4>Pelayanan Ramah</h4>
                            <p>Staff yang berpengalaman</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-home"></i>
                            <h4>Suasana Nyaman</h4>
                            <p>Tempat yang cozy dan asik</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <div style="width: 100%; height: 400px; background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                        <i class="fas fa-store" style="font-size: 5rem; color: white;"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Kontak Kami</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p>Jl.SM Raja No.42, Kel.Nangka<br>Binjai Utara</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Telepon</h4>
                            <p>+62 851 8274 8023</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>warkop_tvb22@coffeeshop.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Jam Buka</h4>
                            <p>Senin - Minggu<br>08:00 - 23:00</p>
                        </div>
                    </div>
                </div>
                <div class="contact-map">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.1627000137176!2d98.47314717593346!3d3.620221696382897!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031311e2db37b4b%3A0x8a5a6e4d81b5f2f4!2sJl.%20Sisingamangaraja%20No.42%2C%20Nangka%2C%20Kec.%20Binjai%20Utara%2C%20Kota%20Binjai%2C%20Sumatera%20Utara!5e0!3m2!1sen!2sid!4v1717054190000!5m2!1sen!2sid" 
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-coffee"></i> Warkop TVB</h3>
                    <p>Tempat terbaik untuk menikmati kopi berkualitas dengan suasana yang nyaman di Kota Binjai.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Menu Populer</h4>
                    <ul>
                        <li><a href="#menu">Cappuccino</a></li>
                        <li><a href="#menu">Espresso</a></li>
                        <li><a href="#menu">Latte</a></li>
                        <li><a href="#menu">Americano</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#contact">Kontak</a></li>
                        <li><a href="#promo">Promo</a></li>
                        <li><a href="#menu">Menu</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak Info</h4>
                    <p><i class="fas fa-phone"></i> +62 851 8274 8023</p>
                    <p><i class="fas fa-envelope"></i> warkop_tvb22@coffeeshop.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Jl.SM Raja No.42, Kel.Nangka, Binjai Utara</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Warkop TVB. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Navigation Toggle
        const navbarToggle = document.getElementById('navbar-toggle');
        const navbarMenu = document.getElementById('navbar-menu');

        navbarToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
        });

        // Close mobile menu when clicking on a link
        const navLinks = document.querySelectorAll('.navbar-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navbarMenu.classList.remove('active');
            });
        });

        // Slider functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            showSlide(currentSlide);
        }

        // Auto slide
        setInterval(nextSlide, 5000);

        // Button controls
        const nextBtn = document.querySelector('.next-slide');
        const prevBtn = document.querySelector('.prev-slide');
        
        if (nextBtn) nextBtn.addEventListener('click', nextSlide);
        if (prevBtn) prevBtn.addEventListener('click', prevSlide);

        // Dot controls
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });

        // Menu Filter
        const filterButtons = document.querySelectorAll('.filter-btn');
        const menuCards = document.querySelectorAll('.menu-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                const filter = button.getAttribute('data-filter');
                
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                // Filter menu cards
                menuCards.forEach(card => {
                    const category = card.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(44, 62, 80, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = '#2c3e50';
                navbar.style.backdropFilter = 'none';
            }
        });
    </script>
</body>
</html>