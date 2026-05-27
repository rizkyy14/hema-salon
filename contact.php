<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Hema BeautySalon</title>
    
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

        /* Contact Section */
        .contact-section {
            padding: 60px 0;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 50px;
        }

        /* Contact Info Cards */
        .contact-info {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--shadow);
        }

        .contact-info h3 {
            font-size: 1.5rem;
            color: var(--purple);
            margin-bottom: 30px;
            font-family: 'Playfair Display', serif;
        }

        .info-card {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding: 15px;
            background: var(--light);
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateX(10px);
            background: #ffe8f0;
        }

        .info-icon {
            width: 55px;
            height: 55px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .info-details h4 {
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .info-details p, .info-details a {
            color: #666;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-details a:hover {
            color: var(--hotpink);
        }

        /* Social Media */
        .social-media {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .social-media h4 {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            width: 45px;
            height: 45px;
            background: var(--light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--purple);
            font-size: 1.3rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-icon:hover {
            background: var(--gradient);
            color: white;
            transform: translateY(-5px);
        }

        /* Working Hours */
        .working-hours-card {
            background: linear-gradient(135deg, #d4a5c3, #8a4f7d);
            border-radius: 15px;
            padding: 20px;
            color: white;
            margin-top: 20px;
        }

        .working-hours-card h4 {
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .working-hours-card p {
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
        }

        /* Contact Form */
        .contact-form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: var(--shadow);
        }

        .contact-form-container h3 {
            font-size: 1.5rem;
            color: var(--purple);
            margin-bottom: 30px;
            font-family: 'Playfair Display', serif;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-group label i {
            margin-right: 8px;
            color: var(--hotpink);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--hotpink);
            box-shadow: 0 0 0 3px rgba(255,107,139,0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--gradient-hot);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255,107,139,0.4);
        }

        /* Map Section */
        .map-section {
            padding: 60px 0;
        }

        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
        }

        /* Alert Message */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* FAQ Section */
        .faq-section {
            padding: 60px 0;
            background: var(--light);
            border-radius: 30px;
            margin-top: 40px;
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

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .faq-item {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .faq-question {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--purple);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .faq-question i {
            color: var(--hotpink);
        }

        .faq-answer {
            color: #666;
            font-size: 0.95rem;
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
            
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .page-header h1 {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .contact-info, .contact-form-container {
                padding: 25px;
            }
            .section-title h2 {
                font-size: 1.8rem;
            }
            .faq-grid {
                grid-template-columns: 1fr;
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
                    
                    <li class="nav-item dropdown">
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
                    <li class="nav-item active"><a href="contact.php" class="nav-link"><i class="fas fa-phone-alt"></i><span>Contact Us</span></a></li>
                    <li class="nav-item"><a href="booking.php" class="nav-link btn-book"><i class="fas fa-calendar-alt"></i><span>BOOKING</span></a></li>
                </ul>
                <button class="mobile-toggle" id="mobileToggle"><i class="fas fa-bars"></i></button>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 data-aos="fade-up">Hubungi Kami</h1>
            <p data-aos="fade-up" data-aos-delay="100">Kami siap membantu Anda. Isi form atau hubungi langsung kontak di bawah ini</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Left Side - Contact Info -->
                <div class="contact-info" data-aos="fade-right">
                    <h3><i class="fas fa-address-card"></i> Informasi Kontak</h3>
                    
                    <div class="info-card">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-details">
                            <h4>Alamat</h4>
                            <p>Jl. Kecantikan No. 123, Kelurahan Harmoni, Kecamatan Damai<br>Jakarta Selatan 12345</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div class="info-details">
                            <h4>Telepon</h4>
                            <p><a href="tel:+6281234567890">+62 812 3456 7890</a> (Customer Service)</p>
                            <p><a href="tel:+6281234567891">+62 812 3456 7891</a> (Booking & Reservation)</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="info-details">
                            <h4>Email</h4>
                            <p><a href="mailto:info@hemabeautysalon.com">info@hemabeautysalon.com</a> (Umum)</p>
                            <p><a href="mailto:booking@hemabeautysalon.com">booking@hemabeautysalon.com</a> (Reservasi)</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
                        <div class="info-details">
                            <h4>WhatsApp</h4>
                            <p><a href="https://wa.me/6281234567890" target="_blank">+62 812 3456 7890</a> (Fast Response)</p>
                            <p>Klik untuk chat langsung dengan CS kami</p>
                        </div>
                    </div>
                    
                    <div class="social-media">
                        <h4>Follow Us</h4>
                        <div class="social-icons">
                            <a href="https://www.instagram.com/hemabeautysalon?igsh=cGJ6aWVhbWlpcG53" class="social-icon"><i class="fab fa-instagram"></i></a>
                            <a href="https://www.facebook.com/share/1Gv4GUHFLu/" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.tiktok.com/@hemabeautysalon?_r=1&_t=ZS-965wS9tuk7D" class="social-icon"><i class="fab fa-tiktok"></i></a>
                            
                        </div>
                    </div>
                    
                    <div class="working-hours-card">
                        <h4><i class="fas fa-clock"></i> Jam Operasional</h4>
                        <p><span>Senin - Jumat</span> <span>09:00 - 20:00</span></p>
                        <p><span>Sabtu</span> <span>09:00 - 18:00</span></p>
                        <p><span>Minggu</span> <span>10:00 - 16:00</span></p>
                        <p><span style="margin-top: 10px;">✨ Last booking</span> <span>1 jam sebelum tutup</span></p>
                    </div>
                </div>
                
                <!-- Right Side - Contact Form -->
                <div class="contact-form-container" data-aos="fade-left">
                    <h3><i class="fas fa-paper-plane"></i> Kirim Pesan</h3>
                    
                    <?php
                    // Simple PHP handling for form submission
                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
                        $name = htmlspecialchars($_POST['name']);
                        $email = htmlspecialchars($_POST['email']);
                        $phone = htmlspecialchars($_POST['phone']);
                        $subject = htmlspecialchars($_POST['subject']);
                        $message = htmlspecialchars($_POST['message']);
                        
                        // Here you would typically send email or save to database
                        // For demo, we'll just show a success message
                        echo '<div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Pesan Terkirim!</strong> Terima kasih ' . $name . ', pesan Anda akan kami balas dalam 1x24 jam.
                        </div>';
                    }
                    ?>
                    
                    <form method="POST" action="" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Nama Lengkap</label>
                                <input type="text" name="name" placeholder="Masukkan nama Anda" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" name="email" placeholder="email@example.com" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-phone"></i> No. WhatsApp</label>
                                <input type="tel" name="phone" placeholder="081234567890">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-tag"></i> Subjek</label>
                                <select name="subject" required>
                                    <option value="">-- Pilih Subjek --</option>
                                    <option value="booking">Booking / Reservasi</option>
                                    <option value="info">Informasi Layanan</option>
                                    <option value="price">Info Harga & Promo</option>
                                    <option value="complaint">Komplain / Saran</option>
                                    <option value="kerjasama">Kerjasama</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-comment"></i> Pesan</label>
                            <textarea name="message" rows="5" placeholder="Tulis pesan Anda di sini..." required></textarea>
                        </div>
                        
                        <button type="submit" name="send_message" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                    
                    <p style="text-align: center; margin-top: 20px; font-size: 0.85rem; color: #888;">
                        <i class="fas fa-lock"></i> Data Anda aman dan tidak akan disalahgunakan
                    </p>
                </div>
            </div>
        </div>
    </section>

<!-- Map Section -->
<section class="map-section">
    <div class="container">
        <div class="map-container" data-aos="fade-up">
            <!-- Google Maps Embed untuk Hema Beauty Salon di Porsea, Toba -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15921.462014208402!2d99.15553!3d2.44482!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031ffc8bef63679%3A0x3268b8ee9acbccd9!2sHema%20Beauty%20Salon!5e0!3m2!1sid!2sid!4v1746445015870!5m2!1sid!2sid" 
                width="100%" 
                height="400" 
                style="border:0; border-radius: 20px;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Pertanyaan Umum (FAQ)</h2>
                <p>Informasi yang sering ditanyakan seputar Hema BeautySalon</p>
            </div>
            
            <div class="faq-grid">
                <div class="faq-item" data-aos="fade-up">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <span>Apakah perlu reservasi terlebih dahulu?</span>
                    </div>
                    <div class="faq-answer">
                        Sangat disarankan untuk reservasi terlebih dahulu agar kami dapat menyiapkan jadwal terbaik untuk Anda. Anda bisa booking melalui website atau WhatsApp.
                    </div>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <span>Metode pembayaran apa saja?</span>
                    </div>
                    <div class="faq-answer">
                        Kami menerima pembayaran tunai, QRIS (OVO, Dana, GoPay, LinkAja), transfer bank (BCA, Mandiri, BRI), dan kartu kredit/debit.
                    </div>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <span>Apakah tersedia layanan home service?</span>
                    </div>
                    <div class="faq-answer">
                        Saat ini kami hanya melayani di salon. Namun untuk acara spesial seperti bridal makeup, tersedia layanan on-site dengan biaya tambahan.
                    </div>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <span>Bagaimana jika ingin reschedule atau cancel booking?</span>
                    </div>
                    <div class="faq-answer">
                        Reschedule gratis maksimal H-1. Cancel dikenakan biaya 50% jika H-1, dan 100% jika tidak hadir tanpa pemberitahuan.
                    </div>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <span>Apakah ada promo atau diskon?</span>
                    </div>
                    <div class="faq-answer">
                        Ikuti Instagram kami untuk info promo terbaru. Juga ada diskon 10% untuk first time customer dan diskon spesial di bulan ulang tahun Anda!
                    </div>
                </div>
                
                <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                    <div class="faq-question">
                        <i class="fas fa-question-circle"></i>
                        <span>Produk apa yang digunakan?</span>
                    </div>
                    <div class="faq-answer">
                        Kami menggunakan produk premium seperti L'Oreal, Wella, Schwarzkopf, Sothys, dan produk lokal berkualitas lainnya yang aman dan teruji.
                    </div>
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
        
        // Mobile Menu Toggle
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