<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Hema BeautySalon</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Copy semua style dari index.php */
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

        /* Header styles - copy dari index.php */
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
            text-shadow: 0 0 15px rgba(255, 107, 139, 0.5);
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                text-shadow: 0 0 15px rgba(255, 107, 139, 0.5);
            }
            50% {
                transform: scale(1.1);
                text-shadow: 0 0 25px rgba(255, 107, 139, 0.8);
            }
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .logo-hema {
            color: var(--hotpink);
            font-size: 1.2em;
        }

        .logo-beauty {
            color: var(--pink);
            font-size: 1.4em;
        }

        .logo-salon {
            color: var(--purple);
            font-size: 1em;
        }

        /* Navigation styles - copy dari index.php */
        .main-nav {
            display: flex;
            align-items: center;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
            margin: 0;
            padding: 0;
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

        /* Dropdown Menu */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 280px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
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
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: var(--light);
            color: var(--hotpink);
            padding-left: 35px;
        }

        .dropdown-item i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: var(--pink);
        }

        /* Button Book */
        .btn-book {
            background: var(--gradient-hot);
            color: white !important;
            padding: 12px 25px !important;
            margin-left: 10px;
            font-weight: 600;
        }

        .btn-book::before {
            display: none;
        }

        .btn-book:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(255, 107, 139, 0.4) !important;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark);
            padding: 10px;
            background: none;
            border: none;
        }

        /* Responsive Navigation */
        @media (max-width: 992px) {
            .nav-menu {
                position: fixed;
                top: 80px;
                right: -100%;
                flex-direction: column;
                background: white;
                width: 320px;
                height: calc(100vh - 80px);
                box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
                transition: right 0.4s ease;
                padding: 20px 0;
                gap: 0;
                overflow-y: auto;
            }
            
            .nav-menu.active {
                right: 0;
            }
            
            .nav-item {
                width: 100%;
            }
            
            .nav-link {
                border-radius: 0;
                padding: 20px 30px;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                justify-content: space-between;
            }
            
            .dropdown-menu {
                position: static;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                background: var(--light);
                border-radius: 0;
                padding: 0;
                display: none;
                width: 100%;
            }
            
            .nav-item.dropdown.active .dropdown-menu {
                display: block;
            }
            
            .dropdown-item {
                padding: 15px 30px 15px 45px;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .btn-book {
                margin: 20px 30px;
                width: calc(100% - 60px);
                text-align: center;
                border-radius: 50px;
            }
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

        /* About Content */
        .about-content {
            padding: 80px 0;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 80px;
        }

        .about-text h2 {
            font-size: 2rem;
            font-family: 'Playfair Display', serif;
            color: var(--purple);
            margin-bottom: 25px;
        }

        .about-text p {
            color: #666;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .about-image {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .about-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        /* Values Section */
        .values-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #fff, #fff5f8);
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

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .value-card {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .value-icon {
            font-size: 3rem;
            color: var(--hotpink);
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .value-card p {
            color: #666;
        }

        /* Team Section */
        .team-section {
            padding: 60px 0;
            margin-bottom: 80px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            text-align: center;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .team-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .team-info {
            padding: 25px;
        }

        .team-info h3 {
            font-size: 1.3rem;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .team-info .position {
            color: var(--hotpink);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .team-info p {
            color: #666;
            margin-bottom: 20px;
        }

        .team-social {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .team-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background: var(--light);
            border-radius: 50%;
            color: var(--purple);
            transition: all 0.3s ease;
        }

        .team-social a:hover {
            background: var(--gradient);
            color: white;
        }

        /* Achievements */
        .achievements {
            padding: 60px 0;
            background: var(--gradient);
            border-radius: 30px;
            color: white;
            margin-bottom: 80px;
        }

        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }

        .achievement-item {
            padding: 20px;
        }

        .achievement-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .achievement-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer - copy dari index.php */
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
        @media (max-width: 768px) {
            .about-grid {
                grid-template-columns: 1fr;
            }
            
            .page-header h1 {
                font-size: 2.5rem;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header id="header">
        <div class="container header-container">
            <a href="index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-spa"></i>
                </div>
                <div class="logo-text">
                    <span class="logo-hema">Hema</span>
                    <span class="logo-beauty">Beauty</span>
                    <span class="logo-salon">Salon</span>
                </div>
            </a>
            
            <nav class="main-nav">
                <ul class="nav-menu" id="navMenu">
                    <!-- Home -->
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    
                    <!-- About Us -->
                    <li class="nav-item active">
                        <a href="about.php" class="nav-link">
                            <i class="fas fa-info-circle"></i>
                            <span>About Us</span>
                        </a>
                    </li>
                    
                    <!-- Our Services Dropdown -->
                    <li class="nav-item dropdown">
                        <a href="javascript:void(0);" class="nav-link">
                            <i class="fas fa-spa"></i>
                            <span>Our Services</span>
                            <i class="fas fa-chevron-down" style="font-size: 0.8rem; margin-left: 5px;"></i>
                        </a>
                        <div class="dropdown-menu">
                            <a href="services-haircare.php" class="dropdown-item">
                                <i class="fas fa-cut"></i>
                                Hair Care
                            </a>
                            <a href="services-henna.php" class="dropdown-item">
                                <i class="fas fa-paint-brush"></i>
                                Henna Designs
                            </a>
                            <a href="services-makeup.php" class="dropdown-item">
                                <i class="fas fa-palette"></i>
                                Makeup Services
                            </a>
                            <a href="services-nailcare.php" class="dropdown-item">
                                <i class="fas fa-hand-sparkles"></i>
                                Nail Care
                            </a>
                            <a href="services-facial.php" class="dropdown-item">
                                <i class="fas fa-spa"></i>
                                Facial & Skin Care
                            </a>
                            <a href="services-nailart.php" class="dropdown-item">
                                <i class="fas fa-gem"></i>
                                Nail Extensions & Art
                            </a>
                            <a href="services-spa.php" class="dropdown-item">
                                <i class="fas fa-spa"></i>
                                Spa & Massage
                            </a>
                            <a href="services-hairtreatment.php" class="dropdown-item">
                                <i class="fas fa-air-freshener"></i>
                                Hair Treatment
                            </a>
                            <a href="services-waxing.php" class="dropdown-item">
                                <i class="fas fa-hand-scissors"></i>
                                Waxing Services
                            </a>
                        </div>
                    </li>
                    
                    <!-- Gallery -->
                    <li class="nav-item">
                        <a href="gallery.php" class="nav-link">
                            <i class="fas fa-images"></i>
                            <span>Gallery</span>
                        </a>
                    </li>
                    
                    <!-- Contact Us -->
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link">
                            <i class="fas fa-phone-alt"></i>
                            <span>Contact Us</span>
                        </a>
                    </li>
                    
                    <!-- Online Booking Button -->
                    <li class="nav-item">
                        <a href="booking.php" class="nav-link btn-book">
                            <i class="fas fa-calendar-alt"></i>
                            <span>BOOKING</span>
                        </a>
                    </li>
                </ul>
                
                <button class="mobile-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 data-aos="fade-up">Tentang Hema BeautySalon</h1>
            <p data-aos="fade-up" data-aos-delay="100">Lebih dari sekadar salon, kami adalah mitra kecantikan terpercaya Anda</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <div class="about-grid">
                <div class="about-text" data-aos="fade-right">
                    <h2>Cerita Kami</h2>
                    <p>Hema BeautySalon didirikan pada tahun 2015 dengan visi menjadi salon kecantikan terdepan yang mengutamakan kualitas, kenyamanan, dan kepuasan pelanggan. Berawal dari sebuah studio kecil di Jakarta Selatan, kini kami telah berkembang menjadi salah satu salon premium dengan ribuan pelanggan setia.</p>
                    <p>Nama "Hema" diambil dari bahasa Sanskerta yang berarti "emas" - melambangkan komitmen kami untuk memberikan layanan kecantikan dengan standar emas. Setiap perawatan yang kami tawarkan dirancang khusus untuk memenuhi kebutuhan kecantikan modern dengan sentuhan tradisional yang elegan.</p>
                    <p>Kami percaya bahwa setiap orang berhak tampil cantik dan percaya diri. Oleh karena itu, kami terus berinovasi dan mengembangkan layanan kami untuk memberikan pengalaman kecantikan terbaik bagi setiap pelanggan.</p>
                </div>
                <div class="about-image" data-aos="fade-left">
                    <img src="https://images.pexels.com/photos/3993457/pexels-photo-3993457.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="About Hema BeautySalon">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Nilai-Nilai Kami</h2>
                <p>Prinsip yang menjadi fondasi setiap layanan kami</p>
            </div>
            
            <div class="values-grid">
                <div class="value-card" data-aos="flip-left">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Kualitas Terbaik</h3>
                    <p>Kami hanya menggunakan produk premium dan teknik terkini untuk setiap perawatan</p>
                </div>
                
                <div class="value-card" data-aos="flip-left" data-aos-delay="100">
                    <div class="value-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Pelayanan Profesional</h3>
                    <p>Tim terapis kami telah tersertifikasi dan berpengalaman di bidangnya</p>
                </div>
                
                <div class="value-card" data-aos="flip-left" data-aos-delay="200">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Ramah Lingkungan</h3>
                    <p>Menggunakan produk ramah lingkungan dan mengurangi limbah plastik</p>
                </div>
                
                <div class="value-card" data-aos="flip-left" data-aos-delay="300">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Kepuasan Pelanggan</h3>
                    <p>Kepuasan Anda adalah prioritas utama kami dalam setiap layanan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Tim Profesional Kami</h2>
                <p>Berkenalan dengan para ahli kecantikan di balik setiap perawatan</p>
            </div>
            
            <div class="team-grid">
                <div class="team-card" data-aos="fade-up">
                    <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Therapist" class="team-image">
                    <div class="team-info">
                        <h3>Sarah Wijaya</h3>
                        <p class="position">Head Therapist</p>
                        <p>Spesialis facial treatment dan skincare dengan pengalaman 10+ tahun</p>
                        <div class="team-social">
                            <a href="https://www.instagram.com/hemabeautysalon?igsh=cGJ6aWVhbWlpcG53"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://images.pexels.com/photos/1036622/pexels-photo-1036622.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Therapist" class="team-image">
                    <div class="team-info">
                        <h3>Dewi Lestari</h3>
                        <p class="position">Makeup Artist</p>
                        <p>Spesialis makeup bridal dan editorial, certified by L'oreal</p>
                        <div class="team-social">
                            <a href="https://www.instagram.com/hemabeautysalon?igsh=cGJ6aWVhbWlpcG53"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-card" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://images.pexels.com/photos/3194523/pexels-photo-3194523.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Therapist" class="team-image">
                    <div class="team-info">
                        <h3>Rina Marlina</h3>
                        <p class="position">Henna Artist</p>
                        <p>Pemenang Indonesia Henna Competition 2023, spesialis desain modern</p>
                        <div class="team-social">
                            <a href="https://www.instagram.com/hemabeautysalon?igsh=cGJ6aWVhbWlpcG53"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.tiktok.com/@hemabeautysalon?_r=1&_t=ZS-965wS9tuk7D"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="team-card" data-aos="fade-up" data-aos-delay="300">
                    <img src="https://images.pexels.com/photos/5876695/pexels-photo-5876695.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Therapist" class="team-image">
                    <div class="team-info">
                        <h3>Maya Putri</h3>
                        <p class="position">Nail Artist</p>
                        <p>Spesialis nail extension dan nail art, pengalaman 8 tahun</p>
                        <div class="team-social">
                            <a href="https://www.instagram.com/hemabeautysalon?igsh=cGJ6aWVhbWlpcG53"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements -->
    <section class="achievements">
        <div class="container">
            <div class="achievements-grid">
                <div class="achievement-item" data-aos="zoom-in">
                    <div class="achievement-number">8+</div>
                    <div class="achievement-label">Tahun Pengalaman</div>
                </div>
                
                <div class="achievement-item" data-aos="zoom-in" data-aos-delay="100">
                    <div class="achievement-number">10K+</div>
                    <div class="achievement-label">Pelanggan Setia</div>
                </div>
                
                <div class="achievement-item" data-aos="zoom-in" data-aos-delay="200">
                    <div class="achievement-number">50+</div>
                    <div class="achievement-label">Terapis Profesional</div>
                </div>
                
                <div class="achievement-item" data-aos="zoom-in" data-aos-delay="300">
                    <div class="achievement-number">15+</div>
                    <div class="achievement-label">Penghargaan</div>
                </div>
            </div>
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
                        <li><a href="services.php">Our Services</a></li>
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

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Mobile Menu Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const navMenu = document.getElementById('navMenu');
            
            mobileToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                this.innerHTML = navMenu.classList.contains('active') 
                    ? '<i class="fas fa-times"></i>' 
                    : '<i class="fas fa-bars"></i>';
            });
            
            // Dropdown functionality for mobile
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
            
            // Header Scroll Effect
            const header = document.getElementById('header');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    header.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.15)';
                    header.style.background = 'rgba(255, 255, 255, 0.98)';
                } else {
                    header.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.1)';
                    header.style.background = 'rgba(255, 255, 255, 0.98)';
                }
            });
            
            // Close mobile menu when clicking outside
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