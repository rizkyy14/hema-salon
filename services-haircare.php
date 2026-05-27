    <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Hair Care - Hema BeautySalon</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --pink: #d4a5c3;
            --purple: #8a4f7d;
            --hotpink: #ff6b8b;
            --dark: #3a2d3e;
            --light: #f9f0f5;
            --gradient: linear-gradient(135deg, #d4a5c3, #8a4f7d);
            --gradient-hot: linear-gradient(135deg, #ff6b8b, #8a4f7d);
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-hover: 0 15px 40px rgba(138,79,125,0.2);
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark);
            line-height: 1.6;
            background: linear-gradient(135deg, #fff9fb, #fff);
            overflow-x: hidden;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .logo-icon {
            font-size: 2.5rem;
            color: var(--hotpink);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); text-shadow: 0 0 15px rgba(255,107,139,0.5); }
            50% { transform: scale(1.1); text-shadow: 0 0 25px rgba(255,107,139,0.8); }
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .logo-hema { color: var(--hotpink); font-size: 1.2em; }
        .logo-beauty { color: var(--pink); font-size: 1.4em; }
        .logo-salon { color: var(--purple); font-size: 1em; }

        /* Navigation */
        .main-nav {
            display: flex;
            align-items: center;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            white-space: nowrap;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            transition: left 0.4s ease;
            z-index: -1;
        }

        .nav-link:hover::before,
        .nav-item.active .nav-link::before {
            left: 0;
        }

        .nav-link:hover,
        .nav-item.active .nav-link {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(138, 79, 125, 0.3);
        }

        /* Dropdown */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 280px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 1000;
            padding: 15px 0;
        }

        .nav-item.dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: block;
            padding: 12px 25px;
            text-decoration: none;
            color: var(--dark);
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .dropdown-item:hover {
            background: var(--light);
            color: var(--hotpink);
            padding-left: 35px;
        }

        .dropdown-item i {
            margin-right: 12px;
            width: 20px;
            color: var(--pink);
        }

        .btn-book {
            background: var(--gradient-hot);
            color: white !important;
            padding: 12px 25px !important;
            margin-left: 10px;
            font-weight: 600;
        }

        .btn-book::before { display: none; }
        .btn-book:hover { transform: translateY(-3px) scale(1.05); box-shadow: 0 10px 25px rgba(255,107,139,0.4) !important; }

        .mobile-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            background: none;
            border: none;
            color: var(--dark);
        }

        /* Page Header */
        .page-header {
            margin-top: 100px;
            padding: 60px 0;
            background: linear-gradient(135deg, rgba(212,165,195,0.2), rgba(138,79,125,0.2));
            text-align: center;
            border-radius: 30px;
        }

        .page-header h1 {
            font-size: 3rem;
            font-family: 'Playfair Display', serif;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .page-header p {
            font-size: 1.2rem;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Services Detail */
        .services-detail {
            padding: 80px 0;
        }

        .service-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 80px;
            align-items: center;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .service-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .service-item.reverse {
            direction: rtl;
        }

        .service-item.reverse .service-content {
            direction: ltr;
        }

        .service-image {
            height: 100%;
            min-height: 400px;
            background-size: cover;
            background-position: center;
        }

        .service-content {
            padding: 40px;
        }

        .service-content h2 {
            font-size: 2rem;
            font-family: 'Playfair Display', serif;
            color: var(--purple);
            margin-bottom: 20px;
        }

        .service-content p {
            color: #666;
            margin-bottom: 20px;
        }

        .service-features {
            list-style: none;
            margin: 20px 0;
        }

        .service-features li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .service-features li i {
            color: var(--hotpink);
            font-size: 1.2rem;
        }

        .price {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--hotpink);
            margin: 20px 0;
        }

        .btn-service {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--gradient);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-service:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(138,79,125,0.3);
        }

        /* Price Table */
        .price-table-section {
            padding: 60px 0;
            background: var(--light);
            border-radius: 30px;
            margin-bottom: 80px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-family: 'Playfair Display', serif;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .price-table {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .price-row:hover {
            background: var(--light);
            transform: translateX(10px);
        }

        .price-row:last-child {
            border-bottom: none;
        }

        .service-name {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .service-price {
            color: var(--hotpink);
            font-weight: 700;
            font-size: 1.2rem;
        }

        /* Why Choose Us */
        .why-choose {
            padding: 60px 0;
            margin-bottom: 80px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--hotpink);
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        /* CTA */
        .cta-section {
            padding: 80px 0;
            background: var(--gradient);
            color: white;
            text-align: center;
            border-radius: 30px;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--hotpink);
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #3a2d3e, #2a1f2e);
            color: white;
            padding: 60px 0 20px;
            margin-top: 80px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-info h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .footer-info p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            color: white;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--hotpink);
            transform: translateY(-3px);
        }

        .footer-links h4 {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--hotpink);
            padding-left: 5px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .nav-menu {
                position: fixed;
                top: 80px;
                right: -100%;
                flex-direction: column;
                background: white;
                width: 320px;
                height: calc(100vh - 80px);
                box-shadow: -5px 0 20px rgba(0,0,0,0.1);
                transition: right 0.4s ease;
                padding: 20px 0;
                gap: 0;
                overflow-y: auto;
            }
            
            .nav-menu.active { right: 0; }
            .nav-item { width: 100%; }
            .nav-link { border-radius: 0; padding: 20px 30px; justify-content: space-between; }
            .dropdown-menu {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background: var(--light);
                display: none;
                width: 100%;
            }
            .nav-item.dropdown.active .dropdown-menu { display: block; }
            .mobile-toggle { display: block; }
            .btn-book { margin: 20px 30px; width: calc(100% - 60px); text-align: center; }
            
            .service-item {
                grid-template-columns: 1fr;
            }
            .service-image {
                min-height: 300px;
            }
            .page-header h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .section-title h2 {
                font-size: 1.8rem;
            }
            .service-content h2 {
                font-size: 1.5rem;
            }
            .price {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>
    <header id="header">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <div class="logo-icon"><i class="fas fa-spa"></i></div>
                <div class="logo-text">
                    <span class="logo-hema">Hema</span>
                    <span class="logo-beauty">Beauty</span>
                    <span class="logo-salon">Salon</span>
                </div>
            </a>
            
            <nav class="main-nav">
                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item"><a href="index.php" class="nav-link"><i class="fas fa-home"></i><span>Home</span></a></li>
                    <li class="nav-item"><a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i><span>About Us</span></a></li>
                    
                    <li class="nav-item dropdown active">
                        <a href="javascript:void(0);" class="nav-link"><i class="fas fa-spa"></i><span>Our Services</span><i class="fas fa-chevron-down" style="font-size:0.8rem; margin-left:5px;"></i></a>
                        <div class="dropdown-menu">
                            <a href="services-haircare.php" class="dropdown-item"><i class="fas fa-cut"></i> Hair Care</a>
                            <a href="services-henna.php" class="dropdown-item"><i class="fas fa-paint-brush"></i> Henna Designs</a>
                            <a href="services-makeup.php" class="dropdown-item"><i class="fas fa-palette"></i> Makeup Services</a>
                            <a href="services-nailcare.php" class="dropdown-item"><i class="fas fa-hand-sparkles"></i> Nail Care</a>
                            <a href="services-facial.php" class="dropdown-item"><i class="fas fa-spa"></i> Facial & Skin Care</a>
                            <a href="services-nailart.php" class="dropdown-item"><i class="fas fa-gem"></i> Nail Extensions & Art</a>
                            <a href="services-spa.php" class="dropdown-item"><i class="fas fa-spa"></i> Spa & Massage</a>
                            <a href="services-hairtreatment.php" class="dropdown-item"><i class="fas fa-air-freshener"></i> Hair Treatment</a>
                            <a href="services-waxing.php" class="dropdown-item"><i class="fas fa-hand-scissors"></i> Waxing Services</a>
                        </div>
                    </li>
                    
                    <li class="nav-item"><a href="gallery.php" class="nav-link"><i class="fas fa-images"></i><span>Gallery</span></a></li>
                    <li class="nav-item"><a href="contact.php" class="nav-link"><i class="fas fa-phone-alt"></i><span>Contact Us</span></a></li>
                    <li class="nav-item"><a href="booking.php" class="nav-link btn-book"><i class="fas fa-calendar-alt"></i><span>BOOKING</span></a></li>
                </ul>
                <button class="mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 data-aos="fade-up">Layanan Hair Care</h1>
            <p data-aos="fade-up" data-aos-delay="100">Perawatan rambut profesional untuk kesehatan dan kecantikan rambut Anda</p>
        </div>
    </section>

    <!-- Services Detail -->
    <section class="services-detail">
        <div class="container">
            <!-- Hair Cut & Styling -->
            <div class="service-item" data-aos="fade-right">
                <div class="service-image" style="background-image: url('https://images.pexels.com/photos/3993448/pexels-photo-3993448.jpeg?auto=compress&cs=tinysrgb&w=1200');"></div>
                <div class="service-content">
                    <h2>Hair Cut & Styling</h2>
                    <p>Potongan rambut profesional yang disesuaikan dengan bentuk wajah dan kepribadian Anda. Stylist berpengalaman kami akan memberikan rekomendasi gaya terbaik untuk Anda.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Konsultasi gaya rambut</li>
                        <li><i class="fas fa-check-circle"></i> Potongan rambut custom</li>
                        <li><i class="fas fa-check-circle"></i> Styling dengan produk premium</li>
                        <li><i class="fas fa-check-circle"></i> Finishing dengan hair spray & serum</li>
                    </ul>
                    <div class="price">Mulai Rp 150.000</div>
                    <a href="booking.php" class="btn-service"><i class="fas fa-calendar-alt"></i> Booking Sekarang</a>
                </div>
            </div>

            <!-- Hair Coloring -->
            <div class="service-item reverse" data-aos="fade-left">
                <div class="service-image" style="background-image: url('https://images.pexels.com/photos/3992652/pexels-photo-3992652.jpeg?auto=compress&cs=tinysrgb&w=1200');"></div>
                <div class="service-content">
                    <h2>Hair Coloring</h2>
                    <p>Warnai rambut Anda dengan warna-warna terkini dari merek ternama. Dari warna natural hingga bold, semua tersedia untuk Anda.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Warna rambut full color</li>
                        <li><i class="fas fa-check-circle"></i> Highlight / Lowlight</li>
                        <li><i class="fas fa-check-circle"></i> Ombre / Balayage</li>
                        <li><i class="fas fa-check-circle"></i> Root touch up</li>
                    </ul>
                    <div class="price">Mulai Rp 350.000</div>
                    <a href="booking.php" class="btn-service"><i class="fas fa-calendar-alt"></i> Booking Sekarang</a>
                </div>
            </div>

            <!-- Hair Treatment -->
            <div class="service-item" data-aos="fade-right">
                <div class="service-image" style="background-image: url('https://images.pexels.com/photos/3993449/pexels-photo-3993449.jpeg?auto=compress&cs=tinysrgb&w=1200');"></div>
                <div class="service-content">
                    <h2>Hair Treatment</h2>
                    <p>Perawatan rambut intensif untuk mengatasi berbagai masalah rambut seperti rambut kering, bercabang, dan rontok.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Hair Spa / Kreambath</li>
                        <li><i class="fas fa-check-circle"></i> Smoothing / Rebonding</li>
                        <li><i class="fas fa-check-circle"></i> Hair Mask / Vitamin Rambut</li>
                        <li><i class="fas fa-check-circle"></i> Scalp treatment</li>
                    </ul>
                    <div class="price">Mulai Rp 200.000</div>
                    <a href="booking.php" class="btn-service"><i class="fas fa-calendar-alt"></i> Booking Sekarang</a>
                </div>
            </div>

            <!-- Hair Extension -->
            <div class="service-item reverse" data-aos="fade-left">
                <div class="service-image" style="background-image: url('https://images.pexels.com/photos/3997798/pexels-photo-3997798.jpeg?auto=compress&cs=tinysrgb&w=1200');"></div>
                <div class="service-content">
                    <h2>Hair Extension</h2>
                    <p>Dapatkan rambut panjang dan tebal instan dengan hair extension berkualitas tinggi.</p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Tape hair extension</li>
                        <li><i class="fas fa-check-circle"></i> Keratin hair extension</li>
                        <li><i class="fas fa-check-circle"></i> Clip-in extension</li>
                        <li><i class="fas fa-check-circle"></i> Perawatan extension</li>
                    </ul>
                    <div class="price">Mulai Rp 500.000</div>
                    <a href="booking.php" class="btn-service"><i class="fas fa-calendar-alt"></i> Booking Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Price Table Section -->
    <section class="price-table-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Daftar Harga Lengkap</h2>
                <p>Transparansi harga untuk kenyamanan Anda</p>
            </div>
            <div class="price-table" data-aos="fade-up">
                <div class="price-row"><span class="service-name"><i class="fas fa-cut" style="color: var(--hotpink); margin-right: 10px;"></i> Hair Cut Wanita</span><span class="service-price">Rp 150.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-cut"></i> Hair Cut Pria</span><span class="service-price">Rp 100.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-child"></i> Hair Cut Anak</span><span class="service-price">Rp 75.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-tint"></i> Hair Coloring (Pendek)</span><span class="service-price">Rp 350.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-tint"></i> Hair Coloring (Panjang)</span><span class="service-price">Rp 500.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-spa"></i> Kreambath</span><span class="service-price">Rp 120.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-spa"></i> Hair Spa</span><span class="service-price">Rp 200.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-magic"></i> Smoothing (Pendek)</span><span class="service-price">Rp 400.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-magic"></i> Smoothing (Panjang)</span><span class="service-price">Rp 600.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-magic"></i> Rebonding</span><span class="service-price">Rp 800.000 - 1.500.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-plus-circle"></i> Hair Extension</span><span class="service-price">Rp 500.000 - 2.000.000</span></div>
                <div class="price-row"><span class="service-name"><i class="fas fa-leaf"></i> Hair Mask / Vitamin</span><span class="service-price">Rp 80.000</span></div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Mengapa Memilih Hair Care Kami?</h2>
                <p>Kualitas terbaik untuk rambut sehat dan berkilau</p>
            </div>
            <div class="features-grid">
                <div class="feature-card" data-aos="flip-left">
                    <div class="feature-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Stylist Profesional</h3>
                    <p>Tim stylist kami telah tersertifikasi dan berpengalaman di bidangnya</p>
                </div>
                <div class="feature-card" data-aos="flip-left" data-aos-delay="100">
                    <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                    <h3>Produk Premium</h3>
                    <p>Menggunakan produk dari merek ternama seperti L'Oreal, Wella, dan Schwarzkopf</p>
                </div>
                <div class="feature-card" data-aos="flip-left" data-aos-delay="200">
                    <div class="feature-icon"><i class="fas fa-hand-sparkles"></i></div>
                    <h3>Higienis & Nyaman</h3>
                    <p>Alat-alat yang digunakan selalu steril dan suasana salon yang nyaman</p>
                </div>
                <div class="feature-card" data-aos="flip-left" data-aos-delay="300">
                    <div class="feature-icon"><i class="fas fa-star"></i></div>
                    <h3>Garansi Kepuasan</h3>
                    <p>Kami memberikan garansi kepuasan untuk setiap layanan yang diberikan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2>Rambut Sehat & Cantik Impian Anda</h2>
            <p>Booking sekarang dan dapatkan diskon 10% untuk pertama kali treatment!</p>
            <a href="booking.php" class="btn-cta"><i class="fas fa-calendar-check"></i> Booking Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <h3>Hema BeautySalon</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Kecantikan No. 123, Jakarta Selatan</p>
                    <p><i class="fas fa-phone"></i> +62 812 3456 7890</p>
                    <p><i class="fas fa-envelope"></i> info@hemabeautysalon.com</p>
                    <div class="social-links">
                        <a href="https://www.instagram.com/hemabeautysalon?igsh=cGJ6aWVhbWlpcG53"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.facebook.com/share/1Gv4GUHFLu/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.tiktok.com/@hemabeautysalon?_r=1&_t=ZS-965wS9tuk7D"><i class="fab fa-tiktok"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="services-haircare.php">Our Services</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="booking.php">Online Booking</a></li>
                    </ul>
                </div>
                
                <div class="footer-links">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="services-haircare.php">Hair Care</a></li>
                        <li><a href="services-henna.php">Henna Designs</a></li>
                        <li><a href="services-makeup.php">Makeup Services</a></li>
                        <li><a href="services-nailcare.php">Nail Care</a></li>
                        <li><a href="services-facial.php">Facial & Skin Care</a></li>
                    </ul>
                </div>
                
                <div class="footer-links">
                    <h4>Working Hours</h4>
                    <ul>
                        <li>Senin - Jumat: 09:00 - 20:00</li>
                        <li>Sabtu: 09:00 - 18:00</li>
                        <li>Minggu: 10:00 - 16:00</li>
                        <li><br>✨ Open daily</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Hema BeautySalon. All rights reserved. | Designed with <i class="fas fa-heart" style="color: #ff6b8b;"></i> for beauty</p>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true, offset: 100 });
        
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const navMenu = document.getElementById('navMenu');
            mobileToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                this.innerHTML = navMenu.classList.contains('active') ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
            });
            
            const dropdownItems = document.querySelectorAll('.nav-item.dropdown');
            dropdownItems.forEach(item => {
                const link = item.querySelector('.nav-link');
                if (window.innerWidth <= 992) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        item.classList.toggle('active');
                    });
                }
            });
            
            const header = document.getElementById('header');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    header.style.boxShadow = '0 10px 30px rgba(0,0,0,0.15)';
                } else {
                    header.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
                }
            });
            
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 992) {
                    if (!e.target.closest('.nav-menu') && !e.target.closest('.mobile-toggle')) {
                        navMenu.classList.remove('active');
                        mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
                    }
                }
            });
        });
    </script>
</body>
</html>