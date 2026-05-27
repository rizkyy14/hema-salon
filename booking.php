<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Booking - Hema BeautySalon</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkCustom: '#d4a5c3',
                        purpleCustom: '#2a1f2e',
                        hotpinkCustom: '#ff6b8b',
                        lightCustom: '#f9f0f5',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'playfair': ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <style type="text/css">
        .gradient-primary { background: linear-gradient(135deg, #d4a5c3, #8a4f7d); }
        .gradient-hot { background: linear-gradient(135deg, #ff6b8b, #8a4f7d); }
        
        .logo-icon-anim { animation: pulseCustom 2s infinite; }
        @keyframes pulseCustom {
            0%, 100% { transform: scale(1); text-shadow: 0 0 15px rgba(255, 107, 139, 0.5); }
            50% { transform: scale(1.1); text-shadow: 0 0 25px rgba(255, 107, 139, 0.8); }
        }

        .nav-link-custom {
            display: flex; align-items: center; gap: 8px; padding: 10px 20px;
            color: #3a2d3e; font-weight: 500; border-radius: 50px;
            transition: all 0.3s ease; position: relative; overflow: hidden; z-index: 1;
        }
        .nav-link-custom::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(135deg, #d4a5c3, #8a4f7d);
            transition: left 0.4s ease; z-index: -1;
        }
        .nav-link-custom:hover::before, .nav-item-active::before { left: 0; }
        .nav-link-custom:hover, .nav-item-active { color: white !important; transform: translateY(-3px); }

        #navMenu.active { right: 0 !important; }
    </style>
</head>
<body class="font-poppins text-[#3a2d3e] bg-[#fff9fb] overflow-x-hidden">
    
    <header id="header" class="fixed top-0 w-full z-[1000] bg-white/95 backdrop-blur-md shadow-lg transition-all duration-300">
        <div class="w-full px-6 lg:px-12 py-3 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3">
                <div class="logo-icon-anim text-4xl text-hotpinkCustom"><i class="fas fa-spa"></i></div>
                <div class="flex flex-col leading-tight font-bold">
                    <span class="text-hotpinkCustom text-lg text-[1.2em]">Hema</span>
                    <span class="text-pinkCustom text-2xl text-[1.4em]">Beauty</span>
                    <span class="text-purpleCustom text-sm text-[1em]">Salon</span>
                </div>
            </a>
            
            <nav class="flex items-center">
                <ul id="navMenu" class="fixed lg:static top-0 -right-full lg:right-0 w-72 lg:w-auto h-screen lg:h-auto bg-white lg:bg-transparent shadow-2xl lg:shadow-none flex flex-col lg:flex-row items-center gap-2 p-10 lg:p-0 transition-all duration-500 z-[999]">
                    <li><a href="index.php" class="nav-link-custom"><i class="fas fa-home"></i>Home</a></li>
                    <li><a href="about.php" class="nav-link-custom"><i class="fas fa-info-circle"></i>About Us</a></li>
                    
                    <li class="relative group">
                        <a href="javascript:void(0);" class="nav-link-custom">
                            <i class="fas fa-spa"></i>Our Services <i class="fas fa-chevron-down text-[0.7rem] ml-1"></i>
                        </a>
                        <div class="absolute top-full left-0 w-64 bg-white shadow-xl rounded-xl py-3 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-[1000] border border-gray-100">
                            <a href="services-haircare.php" class="flex items-center gap-4 px-6 py-3 hover:bg-lightCustom text-gray-700 hover:text-hotpinkCustom transition-colors border-b border-gray-50">
                                <i class="fas fa-cut w-6 text-center text-pinkCustom"></i><span>Hair Care</span>
                            </a>
                            <a href="services-henna.php" class="flex items-center gap-4 px-6 py-3 hover:bg-lightCustom text-gray-700 hover:text-hotpinkCustom transition-colors border-b border-gray-50">
                                <i class="fas fa-paint-brush w-6 text-center text-pinkCustom"></i><span>Henna Designs</span>
                            </a>
                            <a href="services-makeup.php" class="flex items-center gap-4 px-6 py-3 hover:bg-lightCustom text-gray-700 hover:text-hotpinkCustom transition-colors border-b border-gray-50">
                                <i class="fas fa-palette w-6 text-center text-pinkCustom"></i><span>Makeup Services</span>
                            </a>
                            <a href="services-nailcare.php" class="flex items-center gap-4 px-6 py-3 hover:bg-lightCustom text-gray-700 hover:text-hotpinkCustom transition-colors">
                                <i class="fas fa-hand-sparkles w-6 text-center text-pinkCustom"></i><span>Nail Care</span>
                            </a>
                        </div>
                    </li>
                    
                    <li><a href="gallery.php" class="nav-link-custom"><i class="fas fa-images"></i>Gallery</a></li>
                    <li>
                        <a href="index.php" class="gradient-hot text-white px-8 py-3 rounded-full font-bold shadow-lg hover:scale-105 transition-transform ml-0 lg:ml-4 flex items-center gap-2">
                            <i class="fas fa-arrow-left"></i>Kembali
                        </a>
                    </li>
                </ul>
                <button id="mobileToggle" class="lg:hidden text-2xl ml-4 focus:outline-none text-purpleCustom">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>
        </div>
    </header>

    <section class="mt-24 py-16 bg-gradient-to-br from-pinkCustom/20 to-purpleCustom/20 text-center mx-6 lg:mx-12 rounded-[2rem]">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-playfair font-bold mb-4 bg-gradient-to-r from-pinkCustom to-purpleCustom bg-clip-text text-transparent" data-aos="fade-up">Online Booking</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">Pesan layanan favorit Anda dengan mudah dan cepat melalui form di bawah ini.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                
                <div class="lg:col-span-5 space-y-6" data-aos="fade-right">
                    <div class="bg-white p-8 rounded-[2rem] shadow-xl">
                        <h3 class="text-2xl font-playfair font-bold text-purpleCustom mb-6 flex items-center gap-3">
                            <i class="fas fa-info-circle text-hotpinkCustom"></i> Informasi Booking
                        </h3>
                        
                        <div class="space-y-6">
                            <div class="flex gap-5 p-4 bg-lightCustom rounded-2xl hover:translate-x-2 transition-transform">
                                <i class="fas fa-check-circle text-3xl text-hotpinkCustom"></i>
                                <div>
                                    <h4 class="font-bold">Konfirmasi Cepat</h4>
                                    <p class="text-sm text-gray-500">Booking Anda akan dikonfirmasi via WhatsApp dalam 1x24 jam.</p>
                                </div>
                            </div>
                            
                            <div class="flex gap-5 p-4 bg-lightCustom rounded-2xl hover:translate-x-2 transition-transform">
                                <i class="fas fa-credit-card text-3xl text-hotpinkCustom"></i>
                                <div>
                                    <h4 class="font-bold">Pembayaran</h4>
                                    <p class="text-sm text-gray-500">Pembayaran dapat dilakukan di tempat (cash/QRIS) atau transfer bank.</p>
                                </div>
                            </div>

                            <div class="flex gap-5 p-4 bg-lightCustom rounded-2xl hover:translate-x-2 transition-transform">
                                <i class="fas fa-map-marker-alt text-3xl text-hotpinkCustom"></i>
                                <div>
                                    <h4 class="font-bold">Lokasi Kami</h4>
                                    <p class="text-sm text-gray-500">Jl. Sisingamangaraja No.71, Porsea, Toba.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 p-6 gradient-primary rounded-2xl text-white shadow-lg">
                            <h4 class="font-bold mb-4 flex items-center gap-2"><i class="fas fa-clock"></i> Jam Operasional</h4>
                            <div class="text-sm space-y-2 opacity-90">
                                <p class="flex justify-between"><span>Senin - Jumat:</span> <span>09:00 - 17:30</span></p>
                                <p class="flex justify-between"><span>Sabtu:</span> <span>09:00 - 17:30</span></p>
                                <p class="flex justify-between font-bold text-hotpinkCustom"><span>Minggu:</span> <span>Tutup</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7" data-aos="fade-left">
                    <div class="bg-white p-8 md:p-10 rounded-[2rem] shadow-xl">
                        <h3 class="text-2xl font-playfair font-bold text-purpleCustom mb-8 text-center flex items-center justify-center gap-3">
                            <i class="fas fa-calendar-check text-hotpinkCustom"></i> Form Pemesanan
                        </h3>

                        <?php
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            $name = htmlspecialchars($_POST['name']);
                            echo '<div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3 animate-bounce">
                                <i class="fas fa-check-circle text-xl"></i>
                                <span><strong>Booking Berhasil!</strong> Halo '.$name.', tim kami akan segera menghubungi Anda.</span>
                            </div>';
                        }
                        ?>

                        <form method="POST" action="proses_booking.php" class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-sm font-semibold ml-2"><i class="fas fa-user text-hotpinkCustom mr-2"></i> Nama Lengkap</label>
                                <input type="text" name="name" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom focus:bg-white outline-none transition-all" placeholder="Masukkan nama anda">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold ml-2"><i class="fas fa-phone text-hotpinkCustom mr-2"></i> No. WhatsApp</label>
                                    <input type="tel" name="phone" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom outline-none transition-all" placeholder="08xxxxxxxxxx">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold ml-2"><i class="fas fa-envelope text-hotpinkCustom mr-2"></i> Email</label>
                                    <input type="email" name="email" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom outline-none transition-all" placeholder="email@contoh.com">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold ml-2"><i class="fas fa-spa text-hotpinkCustom mr-2"></i> Pilih Layanan</label>
                                <select name="service_id" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom outline-none transition-all appearance-none cursor-pointer">
    <option value="">-- Pilih Layanan Salon --</option>
    <?php
    $query_svc = "SELECT SERVICE_ID, NAMA_LAYANAN, HARGA FROM SERVICES ORDER BY NAMA_LAYANAN ASC";
    $stid_svc = oci_parse($conn, $query_svc);
    oci_execute($stid_svc);
    while ($row_svc = oci_fetch_array($stid_svc, OCI_ASSOC)) {
        echo "<option value='".$row_svc['SERVICE_ID']."'>".$row_svc['NAMA_LAYANAN']." (Mulai dari Rp ".number_format($row_svc['HARGA'], 0, ',', '.').")</option>";
    }
    ?>
</select>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold ml-2"><i class="fas fa-calendar text-hotpinkCustom mr-2"></i> Tanggal</label>
                                    <input type="text" id="datePicker" name="date" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom outline-none transition-all cursor-pointer" placeholder="Pilih Tanggal">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-semibold ml-2"><i class="fas fa-clock text-hotpinkCustom mr-2"></i> Jam</label>
                                    <input type="text" id="timePicker" name="time" required class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom outline-none transition-all cursor-pointer" placeholder="Pilih Jam">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-semibold ml-2"><i class="fas fa-comment text-hotpinkCustom mr-2"></i> Catatan Tambahan (Opsional)</label>
                                <textarea name="notes" rows="3" class="w-full px-6 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-hotpinkCustom outline-none transition-all" placeholder="Beritahu kami jika ada permintaan khusus..."></textarea>
                            </div>

                            <button type="submit" class="w-full gradient-hot text-white py-5 rounded-2xl font-bold shadow-xl hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3">
                                <i class="fas fa-paper-plane"></i> KIRIM PESANAN SEKARANG
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-purpleCustom text-white pt-20 pb-10 mt-10">
        <div class="max-w-7xl mx-auto px-6 text-center text-pink-100/70 text-sm">
            <p>&copy; 2024 Hema BeautySalon. All rights reserved. | Designed with <i class="fas fa-heart text-hotpinkCustom mx-1"></i> for beauty</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Flatpickr Config
        flatpickr("#datePicker", {
            minDate: "today",
            dateFormat: "Y-m-d",
        });
        flatpickr("#timePicker", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
            minTime: "09:00",
            maxTime: "17:00"
        });

        // Navbar Logic
        const mobileToggle = document.getElementById('mobileToggle');
        const navMenu = document.getElementById('navMenu');
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            mobileToggle.querySelector('i').classList.toggle('fa-bars');
            mobileToggle.querySelector('i').classList.toggle('fa-times');
        });
    </script>
</body>
</html>