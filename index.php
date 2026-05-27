<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hema BeautySalon - Premium Beauty & Salon Services</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkCustom: '#d4a5c3',
                        purpleCustom: '#2a1f2e',
                        hotpinkCustom: '#ff6b8b',
                    }
                }
            }
        }
    </script>

    <style type="text/css">
        html {
    scroll-behavior: smooth;
}
        /* Custom Styles yang tidak bisa dicover utility Tailwind murni */
        .font-poppins { font-family: 'Poppins', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        
        .bg-hero-pattern {
            background: linear-gradient(135deg, rgba(212, 165, 195, 0.95), rgba(138, 79, 125, 0.95)), 
                        url('https://images.pexels.com/photos/3993449/pexels-photo-3993449.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .gradient-primary { background: linear-gradient(135deg, #d4a5c3, #8a4f7d); }
        .gradient-hot { background: linear-gradient(135deg, #ff6b8b, #8a4f7d); }
        
        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            color: #3a2d3e;
            font-weight: 500;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .nav-link-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #d4a5c3, #8a4f7d);
            transition: left 0.4s ease;
            z-index: -1;
        }

        .nav-link-custom:hover::before { left: 0; }
        .nav-link-custom:hover { color: white; transform: translateY(-3px); }

        .logo-icon-anim {
            animation: pulseCustom 2s infinite;
        }
        @keyframes pulseCustom {
            0%, 100% { transform: scale(1); text-shadow: 0 0 15px rgba(255, 107, 139, 0.5); }
            50% { transform: scale(1.1); text-shadow: 0 0 25px rgba(255, 107, 139, 0.8); }
        }

        /* Navbar Mobile */
        #navMenu.active { right: 0 !important; }
    </style>
</head>
<body class="font-poppins text-[#3a2d3e] bg-[#fff9fb] overflow-x-hidden">
    
    <header class="fixed top-0 w-full z-[1000] bg-white/95 backdrop-blur-md shadow-lg transition-all duration-300">
        <div class="w-full px-6 lg:px-12 py-3 flex justify-between items-center">
            <a href="index.php" class="flex items-center gap-3">
                <div class="logo-icon-anim text-4xl text-hotpinkCustom"><i class="fas fa-spa"></i></div>
                <div class="flex flex-col leading-tight font-bold">
                    <span class="text-hotpinkCustom text-lg">Hema</span>
                    <span class="text-pinkCustom text-2xl">Beauty</span>
                    <span class="text-purpleCustom text-sm">Salon</span>
                </div>
            </a>
            
            <nav class="flex items-center">
    <ul id="navMenu" class="fixed lg:static top-0 -right-full lg:right-0 w-72 lg:w-auto h-screen lg:h-auto bg-white lg:bg-transparent shadow-2xl lg:shadow-none flex flex-col lg:flex-row items-center gap-2 p-10 lg:p-0 transition-all duration-500 z-[999]">
        <li><a href="#" class="nav-link-custom"><i class="fas fa-home"></i>Home</a></li>
<li><a href="#about" class="nav-link-custom"><i class="fas fa-info-circle"></i>About</a></li> <li class="relative group">
    </li>
<li><a href="#contact" class="nav-link-custom"><i class="fas fa-envelope"></i>Contact</a></li>
       <li class="relative group">
    <a href="javascript:void(0);" class="nav-link-custom">
        <i class="fas fa-spa"></i>Our Services <i class="fas fa-chevron-down text-[0.7rem] ml-1"></i>
    </a>
    <div class="absolute top-full left-0 w-64 bg-white shadow-xl rounded-xl py-3 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-[1000] border border-gray-100">
        <?php
        // 1. Ambil data dari tabel SERVICES
        $query_nav = "SELECT * FROM services ORDER BY service_id ASC";
        $stid_nav = oci_parse($conn, $query_nav);
        oci_execute($stid_nav);

        // Mapping icon
        $cat_icons = [
            'Makeup' => 'fa-palette',
            'Traditional' => 'fa-solid fa-tshirt',
            'Private' => 'fa-user-gradient',
            'Decoration' => 'fa-holly-berry',
            'Wedding' => 'fa-heart'
        ];

        while ($row_nav = oci_fetch_array($stid_nav, OCI_ASSOC + OCI_RETURN_NULLS)) {
            // Ubah key ke lowercase agar aman (nama_layanan, category_id, dll)
            $row_nav = array_change_key_case($row_nav, CASE_LOWER);
            
            // 2. LOGIKA LINK PENTING: 
            // Kita ambil 'category_id' dari tabel service ini agar linknya mengarah ke 
            // halaman kategori yang benar di services.php
            $link = "services.php?id=" . $row_nav['category_id'];

            // Tentukan icon berdasarkan nama layanan
            $icon_class = 'fa-magic'; // default icon
            foreach ($cat_icons as $key => $icon) {
                if (isset($row_nav['nama_layanan']) && stripos($row_nav['nama_layanan'], $key) !== false) {
                    $icon_class = $icon;
                    break;
                }
            }
        ?>
            <a href="<?php echo $link; ?>" class="flex items-center gap-4 px-6 py-3 hover:bg-lightCustom text-gray-700 hover:text-hotpinkCustom transition-colors border-b border-gray-50">
                <i class=" <?php echo $icon_class; ?> w-6 text-center"></i>
                <span><?php echo htmlspecialchars($row_nav['nama_layanan']); ?></span>
            </a>
        <?php 
        } 
        oci_free_statement($stid_nav);
        ?>
    </div>
</li>

        <li><a href="gallery.php" class="nav-link-custom"><i class="fas fa-images"></i>Gallery</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
    <li class="relative group">
        <button class="nav-link-custom flex items-center gap-2 bg-pinkCustom/10 px-5 py-2 rounded-full font-semibold">
            <i class="fas fa-user-circle text-hotpinkCustom"></i>
            <span><?php echo $_SESSION['nama_user']; ?></span>
            <i class="fas fa-chevron-down text-[0.7rem]"></i>
        </button>

        <div class="absolute top-full right-0 w-52 bg-white shadow-xl rounded-2xl py-3 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-[1000] border border-gray-100">
            <a href="history.php" class="flex items-center gap-3 px-6 py-3 hover:bg-lightCustom text-gray-700 hover:text-hotpinkCustom transition-colors border-b border-gray-50">
                <i class="fas fa-history text-pinkCustom"></i>
                <span>Histori Booking</span>
            </a>
            
            <a href="logout.php" class="flex items-center gap-3 px-6 py-3 hover:bg-red-50 text-gray-700 hover:text-red-500 transition-colors">
                <i class="fas fa-sign-out-alt text-red-400"></i>
                <span>Logout</span>
            </a>
        </div>
    </li>
<?php else: ?>
    <li><button onclick="openLoginModal()" class="nav-link-custom"><i class="fas fa-sign-in-alt"></i>Login</button></li>
<?php endif; ?>
        <li>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="booking.php" class="gradient-hot text-white px-8 py-3 rounded-full font-bold shadow-lg hover:scale-105 transition-transform ml-0 lg:ml-4 flex items-center gap-2">
            <i class="fas fa-calendar-alt"></i>BOOKING
        </a>
    <?php else: ?>
        <button onclick="openLoginModal()" class="gradient-hot text-white px-8 py-3 rounded-full font-bold shadow-lg hover:scale-105 transition-transform ml-0 lg:ml-4 flex items-center gap-2 focus:outline-none">
            <i class="fas fa-calendar-alt"></i>BOOKING
        </button>
    <?php endif; ?>
</li>
    </ul>
    <button id="mobileToggle" class="lg:hidden text-2xl ml-4 focus:outline-none">
        <i class="fas fa-bars"></i>
    </button>
</nav>
        </div>
    </header>

    <section class="min-h-screen bg-hero-pattern flex items-center justify-center text-center text-white px-5">
        <div class="max-w-4xl" data-aos="fade-up">
            <h1 class="text-4xl md:text-7xl font-playfair font-bold mb-6 drop-shadow-2xl">Pancarkan Kecantikan Alami Anda</h1>
            <p class="text-lg md:text-xl mb-10 opacity-90">Pengalaman perawatan kecantikan premium dengan sentuhan personal.</p>
            <div class="flex flex-wrap gap-4 justify-center">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="booking.php" class="bg-white text-hotpinkCustom px-10 py-4 rounded-full font-bold shadow-xl hover:-translate-y-1 transition-all">Booking Sekarang</a>
    <?php else: ?>
        <button onclick="openLoginModal()" class="bg-white text-hotpinkCustom px-10 py-4 rounded-full font-bold shadow-xl hover:-translate-y-1 transition-all">Booking Sekarang</button>
    <?php endif; ?>
    
    <a href="#services" class="border-2 border-white px-10 py-4 rounded-full font-bold hover:bg-white hover:text-hotpinkCustom transition-all">Lihat Layanan</a>
</div>
        </div>
    </section>

    <section id="about" class="py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2 relative" data-aos="fade-right">
                <div class="relative z-10 rounded-[3rem] overflow-hidden shadow-2xl border-8 border-pinkCustom/10">
                    <img src="https://images.pexels.com/photos/3993444/pexels-photo-3993444.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" alt="Hema Salon Interior" class="w-full h-[500px] object-cover">
                </div>
                <div class="absolute -bottom-6 -right-6 w-64 h-64 gradient-primary rounded-full -z-0 opacity-20 blur-3xl"></div>
                <div class="absolute -top-6 -left-6 w-32 h-32 gradient-hot rounded-full -z-0 opacity-20 blur-2xl"></div>
            </div>
            
            <div class="lg:w-1/2" data-aos="fade-left">
                <span class="text-hotpinkCustom font-bold tracking-widest uppercase text-sm">Sejak 2020</span>
                <h2 class="text-4xl md:text-5xl font-playfair font-bold text-purpleCustom mt-4 mb-6 leading-tight">Menciptakan Keindahan yang Berkesan di Setiap Sentuhan</h2>
                <p class="text-gray-600 leading-relaxed mb-8">
                    Hema BeautySalon hadir sebagai destinasi perawatan kecantikan terlengkap di Porsea. Kami percaya bahwa setiap wanita memiliki kecantikan unik yang patut dirayakan. Dengan tenaga profesional berpengalaman dan produk berkualitas tinggi, kami berkomitmen memberikan transformasi yang memukau namun tetap terlihat alami.
                </p>
                <div class="grid grid-cols-2 gap-6 mb-10">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-pinkCustom/20 flex items-center justify-center text-hotpinkCustom shrink-0">
                            <i class="fas fa-award"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-purpleCustom">Kualitas Premium</h4>
                            <p class="text-xs text-gray-500">Produk berstandar internasional</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-pinkCustom/20 flex items-center justify-center text-hotpinkCustom shrink-0">
                            <i class="fas fa-user-sparkles"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-purpleCustom">Expert Stylist</h4>
                            <p class="text-xs text-gray-500">Tim berpengalaman di bidangnya</p>
                        </div>
                    </div>
                </div>
                <a href="#services" class="gradient-primary text-white px-10 py-4 rounded-full font-bold shadow-lg hover:shadow-pinkCustom/40 transition-all inline-block">Jelajahi Layanan</a>
            </div>
        </div>
    </div>
</section>

    <section class="services-section py-20" id="services">
    <div class="container mx-auto px-6">
        <div class="section-title text-center mb-12" data-aos="fade-up">
            <h2 class="text-4xl font-bold font-playfair text-purpleCustom">Layanan Premium Kami</h2>
            <p class="text-gray-500">Slide kesamping 👉</p>
        </div>

        <div class="swiper mySwiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                <?php
                // Mengambil dari tabel CATEGORIES
                $query_cat = "SELECT * FROM categories ORDER BY category_id ASC";
                $stid_cat = oci_parse($conn, $query_cat);
                oci_execute($stid_cat);

                while ($row_cat = oci_fetch_array($stid_cat, OCI_ASSOC + OCI_RETURN_NULLS)) {
                    $row_cat = array_change_key_case($row_cat, CASE_LOWER);
                ?>
                <div class="swiper-slide p-4">
                    <div class="service-card bg-white p-8 rounded-[2rem] shadow-lg border border-gray-100 text-center hover:border-hotpinkCustom transition-all duration-300">
                        <div class="w-16 h-16 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-magic text-hotpinkCustom text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold font-playfair mb-4"><?php echo htmlspecialchars($row_cat['nama_kategori']); ?></h3>
                        <p class="text-gray-500 text-sm mb-6"><?php echo htmlspecialchars($row_cat['deskripsi'] ?? 'Layanan profesional kami'); ?></p>
                        <a href="services.php?id=<?php echo $row_cat['category_id']; ?>" class="text-hotpinkCustom font-semibold hover:underline">Lihat Detail →</a>
                    </div>
                </div>
                <?php } oci_free_statement($stid_cat); ?>
            </div>
        </div>
    </div>
</section>

<script>
  // Inisialisasi Slider
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    pagination: { el: ".swiper-pagination", clickable: true },
    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }, // Maksimal 3 yang tampil di layar desktop
    },
  });
</script>

   <section class="py-20 bg-[#fff9fb]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-4xl font-playfair font-bold text-purpleCustom mb-4">Galeri Karya Kami</h2>
            <p class="text-gray-600">Inspirasi kecantikan dari hasil karya terbaik tim profesional kami</p>
            <div class="w-24 h-1 gradient-primary mx-auto rounded-full mt-4"></div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            // 1. Ambil data dari tabel gallery
            $query_gal = "SELECT * FROM gallery ORDER BY gallery_id DESC FETCH FIRST 8 ROWS ONLY";
            $stid_gal = @oci_parse($conn, $query_gal);
            @oci_execute($stid_gal);

            $has_db_images = false;
            $count = 0;

            if ($stid_gal) {
                while ($row_gal = oci_fetch_array($stid_gal, OCI_ASSOC + OCI_RETURN_NULLS)) {
                    $has_db_images = true;
            ?>
                    <div class="group relative overflow-hidden rounded-2xl shadow-lg h-80" data-aos="zoom-in" data-aos-delay="<?php echo ($count * 100); ?>">
                        <img src="admin/uploads/gallery/<?php echo htmlspecialchars($row_gal['IMAGE_URL']); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="<?php echo htmlspecialchars($row_gal['JUDUL']); ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-purpleCustom/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <div>
                                <span class="text-hotpinkCustom text-xs font-bold uppercase"><?php echo htmlspecialchars($row_gal['KATEGORI']); ?></span>
                                <h3 class="text-white font-bold text-xl"><?php echo htmlspecialchars($row_gal['JUDUL']); ?></h3>
                            </div>
                        </div>
                    </div>
            <?php 
                    $count++;
                }
                oci_free_statement($stid_gal);
            }

            // 2. Fallback: Jika database kosong, tampilkan gambar statis bawaan kamu agar web tidak kosong
            if (!$has_db_images) {
                $fallbacks = [
                    ['img' => 'https://images.pexels.com/photos/3997798/pexels-photo-3997798.jpeg', 'title' => 'Hair Styling'],
                    ['img' => 'https://images.pexels.com/photos/4338950/pexels-photo-4338950.jpeg', 'title' => 'Henna Art'],
                    ['img' => 'https://images.pexels.com/photos/3993448/pexels-photo-3993448.jpeg', 'title' => 'Bridal Makeup'],
                    ['img' => 'https://images.pexels.com/photos/3997400/pexels-photo-3997400.jpeg', 'title' => 'Nail Art']
                ];
                foreach ($fallbacks as $i => $fb) {
            ?>
                    <div class="group relative overflow-hidden rounded-2xl shadow-lg h-80" data-aos="zoom-in" data-aos-delay="<?php echo ($i * 100); ?>">
                        <img src="<?php echo $fb['img']; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="<?php echo $fb['title']; ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-purpleCustom/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
                            <h3 class="text-white font-bold text-xl"><?php echo $fb['title']; ?></h3>
                        </div>
                    </div>
            <?php 
                }
            }
            ?>
        </div>
    </div>
</section>

    <section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-4xl font-playfair font-bold text-purpleCustom mb-4">Apa Kata Mereka?</h2>
            <p class="text-gray-600">Bagikan pengalaman cantikmu di Hema BeautySalon</p>
            <div class="w-24 h-1 gradient-primary mx-auto rounded-full mt-4"></div>
        </div>

        <div id="disqus_thread" class="bg-[#fff9fb] p-8 rounded-3xl shadow-sm border border-gray-100" data-aos="fade-up"></div>

        <script>
            /**
            * RECOMMENDED CONFIGURATION VARIABLES: EDIT AND UNCOMMENT THE SECTION BELOW TO INSERT DYNAMIC VALUES FROM YOUR PLATFORM OR CMS.
            * LEARN WHY DEFINING THESE VARIABLES IS IMPORTANT: https://disqus.com/admin/universalcode/#configuration-variables    */
            
            var disqus_config = function () {
                this.page.url = "http://<?php echo $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>";  // URL halaman kamu
                this.page.identifier = "hema_beautysalon_home"; // ID unik untuk halaman testimoni ini
            };
            
            (function() { // DON'T EDIT BELOW THIS LINE
                var d = document, s = d.createElement('script');
                s.src = 'https://hema-salon-beauty.disqus.com/embed.js'; // GANTI 'hema-beautysalon' dengan shortname kamu
                s.setAttribute('data-timestamp', +new Date());
                (d.head || d.body).appendChild(s);
            })();
        </script>
        <noscript>Please enable JavaScript to view the <a href="https://disqus.com/?ref_noscript">comments powered by Disqus.</a></noscript>
    </div>
</section>

    <section class="py-20 bg-hero-pattern bg-cover bg-center bg-fixed relative">
        <div class="absolute inset-0 bg-purpleCustom/40 backdrop-blur-[2px]"></div>
        <div class="relative max-w-4xl mx-auto px-6 text-center text-white" data-aos="zoom-in">
            <h2 class="text-4xl font-playfair font-bold mb-6">Siap Memanjakan Diri?</h2>
            <p class="text-xl mb-10 opacity-90">Booking sekarang dan dapatkan promo spesial untuk pelanggan baru!</p>
            <a href="booking.php" class="inline-block bg-white text-hotpinkCustom px-10 py-4 rounded-full font-bold shadow-2xl hover:scale-105 transition-transform">
                <i class="fas fa-calendar-check mr-2"></i> Booking Sekarang
            </a>
        </div>
    </section>

<section id="contact" class="py-24 bg-[#fff9fb]">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl font-playfair font-bold text-purpleCustom mb-4">Hubungi Kami</h2>
            <div class="w-24 h-1 gradient-primary mx-auto rounded-full"></div>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            <div class="lg:w-1/2 bg-white p-8 md:p-12 rounded-[3rem] shadow-xl border border-gray-50" data-aos="fade-up">
                <h3 class="text-2xl font-playfair font-bold text-purpleCustom mb-8 text-center">Kirim Pesan</h3>
                <form action="proses_kontak.php" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="text" placeholder="Nama Lengkap" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:border-hotpinkCustom outline-none transition-all">
                        <input type="email" placeholder="Email Aktif" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:border-hotpinkCustom outline-none transition-all">
                    </div>
                    <input type="text" placeholder="Subjek" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:border-hotpinkCustom outline-none transition-all">
                    <textarea rows="5" placeholder="Pesan Anda..." class="w-full px-6 py-4 rounded-2xl bg-gray-50 border border-gray-100 focus:border-hotpinkCustom outline-none transition-all"></textarea>
                    <button class="w-full gradient-hot text-white font-bold py-5 rounded-2xl shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                        <i class="fas fa-paper-plane mr-2"></i> KIRIM PESAN
                    </button>
                </form>
            </div>

            <div class="lg:w-1/2 flex flex-col gap-8" data-aos="fade-up">
                <div class="h-[400px] w-full rounded-[3rem] overflow-hidden shadow-xl border-4 border-white">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3986.518600742111!2d99.1461973!3d2.3304505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3031f796245c3619%3A0xe54d922880c54964!2sJl.%20Sisingamangaraja%20No.71%2C%20Ps.%20Porsea%2C%20Kec.%20Porsea%2C%20Toba%2C%20Sumatera%2 Utara%2022384!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-6 rounded-3xl shadow-sm flex items-center gap-5 hover:border-hotpinkCustom border border-transparent transition-all">
                        <div class="text-3xl text-hotpinkCustom"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <p class="text-xs text-gray-500 font-bold uppercase">WhatsApp</p>
                            <p class="font-bold text-purpleCustom">+62 821-6837-9594</p>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl shadow-sm flex items-center gap-5 hover:border-hotpinkCustom border border-transparent transition-all">
                        <div class="text-3xl text-pinkCustom"><i class="fas fa-clock"></i></div>
                        <div>
                            <p class="text-xs text-gray-500 font-bold uppercase">Buka</p>
                            <p class="font-bold text-purpleCustom">09:00 - 17:30</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <footer class="bg-purpleCustom text-white pt-20 pb-10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <div>
                <h3 class="text-2xl font-playfair font-bold mb-6 text-white">Hema BeautySalon</h3>
                <ul class="space-y-4 text-pink-100">
                    <li class="flex gap-3"><i class="fas fa-map-marker-alt mt-1 text-hotpinkCustom"></i> Jl. Sisingamangaraja No.71, Ps. Porsea, Kec. Porsea, Toba, Sumatera Utara 22384</li>
                    <li class="flex gap-3"><i class="fas fa-phone mt-1 text-hotpinkCustom"></i> +62 821-6837-9594</li>
                    <li class="flex gap-3"><i class="fas fa-envelope mt-1 text-hotpinkCustom"></i> info@hemabeautysalon.com</li>
                </ul>
                <div class="flex gap-4 mt-8">
                    <a href="https://www.instagram.com/hemabeautysalon" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center hover:bg-hotpinkCustom transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center hover:bg-hotpinkCustom transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center hover:bg-hotpinkCustom transition-colors"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-6">Quick Links</h4>
                <ul class="space-y-3 text-pink-100">
                    <li><a href="about.php" class="hover:translate-x-2 transition-transform inline-block">About Us</a></li>
                    <li><a href="gallery.php" class="hover:translate-x-2 transition-transform inline-block">Gallery</a></li>
                    <li><a href="booking.php" class="hover:translate-x-2 transition-transform inline-block">Online Booking</a></li>
                    <li><a href="contact.php" class="hover:translate-x-2 transition-transform inline-block">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-6">Our Services</h4>
                <ul class="space-y-3 text-pink-100">
                    <li><a href="services-haircare.php" class="hover:text-hotpinkCustom transition-colors">Hair Care</a></li>
                    <li><a href="services-henna.php" class="hover:text-hotpinkCustom transition-colors">Henna Designs</a></li>
                    <li><a href="services-makeup.php" class="hover:text-hotpinkCustom transition-colors">Makeup Services</a></li>
                    <li><a href="services-nailcare.php" class="hover:text-hotpinkCustom transition-colors">Nail Care</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xl font-bold mb-6">Working Hours</h4>
                <ul class="space-y-3 text-pink-100">
                    <li>Senin - Jumat: 09:00 - 17:30</li>
                    <li>Sabtu: 09:00 - 17:30</li>
                    <li class="font-bold text-hotpinkCustom bg-white/10 px-2 py-1 rounded inline-block">Minggu: Closed</li>
                    <li class="pt-4 italic">✨ By appointment</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/20 pt-8 text-center text-pink-100/70 text-sm">
            <p>&copy; 2024 Hema BeautySalon. All rights reserved. | Designed with <i class="fas fa-heart text-hotpinkCustom mx-1"></i> for beauty</p>
        </div>
    </div>
</footer>

<div id="loginModal" class="fixed inset-0 z-[2000] hidden">
    <div class="absolute inset-0 bg-purpleCustom/60 backdrop-blur-sm" onclick="closeLoginModal()"></div>
    
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md p-4">
        <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden relative" data-aos="zoom-in">
            <button onclick="closeLoginModal()" class="absolute top-4 right-6 text-gray-400 hover:text-hotpinkCustom text-2xl">&times;</button>
            
            <div class="p-8 md:p-12">
                <div class="text-center mb-8">
                    <div class="text-4xl text-hotpinkCustom mb-2"><i class="fas fa-spa"></i></div>
                    <h2 class="text-2xl font-playfair font-bold text-purpleCustom">Welcome Back</h2>
                    <p class="text-gray-500 text-sm">Masuk untuk menikmati layanan premium kami</p>
                </div>

                <form action="proses_login.php" method="POST" class="space-y-5">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 ml-1">Email</label>
                        <input type="email" name="username" required class="w-full px-5 py-3 rounded-full border border-gray-200 focus:border-hotpinkCustom focus:ring-2 focus:ring-hotpinkCustom/20 outline-none transition-all bg-gray-50" placeholder="Masukkan username">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 ml-1">Password</label>
                        <input type="password" name="password" required class="w-full px-5 py-3 rounded-full border border-gray-200 focus:border-hotpinkCustom focus:ring-2 focus:ring-hotpinkCustom/20 outline-none transition-all bg-gray-50" placeholder="••••••••">
                    </div>
                    
                    <button type="submit" class="w-full gradient-hot text-white font-bold py-4 rounded-full shadow-lg hover:scale-[1.02] transition-transform mt-4">
                        SIGN IN
                    </button>
                </form>

                <p class="text-center mt-8 text-sm text-gray-600">
                    Belum punya akun? <a href="#" onclick="openRegisterModal()" class="text-hotpinkCustom font-bold hover:underline">Daftar Sekarang</a>
                </p>
            </div>
        </div>
    </div>
</div>

<div id="registerModal" class="fixed inset-0 z-[2000] hidden">
    <div class="absolute inset-0 bg-purpleCustom/60 backdrop-blur-sm" onclick="closeRegisterModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-md p-4">
        <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden relative">
            <button onclick="closeRegisterModal()" class="absolute top-4 right-6 text-gray-400 hover:text-hotpinkCustom text-2xl">&times;</button>
            
            <div class="p-8 md:p-10">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-playfair font-bold text-purpleCustom">Daftar Akun</h2>
                    <p class="text-gray-500 text-sm">Bergabunglah untuk layanan kecantikan terbaik</p>
                </div>

                <form action="proses_register.php" method="POST" class="space-y-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 ml-1">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full px-5 py-3 rounded-full border border-gray-200 focus:border-hotpinkCustom outline-none bg-gray-50" placeholder="Nama Anda">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 ml-1">Email</label>
                        <input type="email" name="email" required class="w-full px-5 py-3 rounded-full border border-gray-200 focus:border-hotpinkCustom outline-none bg-gray-50" placeholder="email@contoh.com">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 ml-1">Nomor Telepon</label>
                        <input type="text" name="telepon" required class="w-full px-5 py-3 rounded-full border border-gray-200 focus:border-hotpinkCustom outline-none bg-gray-50" placeholder="08xxxx">
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 ml-1">Password</label>
                        <input type="password" name="password" required class="w-full px-5 py-3 rounded-full border border-gray-200 focus:border-hotpinkCustom outline-none bg-gray-50" placeholder="••••••••">
                    </div>
                    
                    <button type="submit" class="w-full gradient-hot text-white font-bold py-4 rounded-full shadow-lg hover:scale-[1.02] transition-transform mt-2">
                        DAFTAR SEKARANG
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
    AOS.init({ duration: 1000, once: true });

    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');
    const toggleIcon = mobileToggle.querySelector('i');

    // 1. Fungsi Utama Buka/Tutup
    function openMenu() {
        navMenu.classList.add('active');
        toggleIcon.classList.replace('fa-bars', 'fa-times');
    }

    function closeMenu() {
        navMenu.classList.remove('active');
        toggleIcon.classList.replace('fa-times', 'fa-bars');
    }

    // Toggle klik tombol hamburger
    mobileToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        if (navMenu.classList.contains('active')) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    // 2. Perbaikan Klik Link
    const allLinks = document.querySelectorAll('#navMenu a');
    
    allLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Cek apakah link ini adalah link dropdown (Our Services)
            const isDropdown = link.parentElement.classList.contains('group');

            if (isDropdown && window.innerWidth <= 1024) {
                // JANGAN tutup menu utama dulu agar user bisa lihat isi dropdown-nya
                // Tapi halaman akan tetap scroll ke #services karena href="#services"
                console.log("Membuka dropdown di mobile...");
            } else {
                // Jika klik Home, Gallery, Contact, atau ISI dari dropdown (Makeup, Hair, dll)
                // Maka tutup menu mobile-nya
                closeMenu();
            }
        });
    });

    // 3. Klik di luar untuk menutup
    document.addEventListener('click', (e) => {
        if (navMenu.classList.contains('active') && !navMenu.contains(e.target) && e.target !== mobileToggle) {
            closeMenu();
        }
    });

    // Fungsi untuk Modal Login
function openLoginModal() {
    const modal = document.getElementById('loginModal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Matikan scroll saat modal buka
}

function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto'; // Aktifkan scroll kembali
}

// Tutup modal jika user menekan tombol ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLoginModal();
});

function openRegisterModal() {
    closeLoginModal(); // Tutup login dulu jika sedang terbuka
    document.getElementById('registerModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeRegisterModal() {
    document.getElementById('registerModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}
// Mengambil parameter status dari URL
const urlParams = new URLSearchParams(window.location.search);
const status = urlParams.get('status');

if (status) {
    let swalConfig = {};

    // Logika Berdasarkan Status
    switch (status) {
        // --- NOTIFIKASI BOOKING ---
        case 'booking_success':
            swalConfig = {
                title: '<span class="font-playfair text-purpleCustom">Booking Berhasil!</span>',
                html: 'Terima kasih telah mempercayai <b>Hema BeautySalon</b>.<br>Tim kami akan segera menghubungi Anda melalui WhatsApp.',
                icon: 'success',
                iconColor: '#ff6b8b',
                confirmButtonText: 'Siap, Saya Tunggu!',
                confirmButtonColor: '#ff6b8b'
            };
            break;
        case 'booking_error':
            swalConfig = {
                title: 'Oops!',
                text: 'Terjadi kesalahan saat mengirim booking. Silakan coba lagi.',
                icon: 'error',
                confirmButtonColor: '#2a1f2e'
            };
            break;

        // --- NOTIFIKASI LOGIN ---
        case 'login_success':
            swalConfig = {
                title: 'Selamat Datang!',
                text: 'Senang melihat Anda kembali di Hema BeautySalon.',
                icon: 'success',
                iconColor: '#ff6b8b',
                timer: 2500,
                showConfirmButton: false
            };
            break;
        case 'login_error_pass':
            swalConfig = {
                title: 'Login Gagal',
                text: 'Password yang Anda masukkan salah.',
                icon: 'error',
                confirmButtonColor: '#2a1f2e'
            };
            break;
        case 'login_error_user':
            swalConfig = {
                title: 'Akun Tidak Ditemukan',
                text: 'Email tersebut tidak terdaftar di sistem kami.',
                icon: 'warning',
                confirmButtonColor: '#ff6b8b'
            };
            break;

        // --- NOTIFIKASI REGISTER ---
        case 'reg_success':
            swalConfig = {
                title: 'Registrasi Berhasil!',
                text: 'Akun Anda sudah siap. Silakan login untuk mulai booking.',
                icon: 'success',
                iconColor: '#ff6b8b',
                confirmButtonColor: '#ff6b8b'
            };
            break;
        case 'reg_error':
            swalConfig = {
                title: 'Registrasi Gagal',
                text: 'Terjadi kesalahan sistem saat mendaftar. Silakan coba lagi.',
                icon: 'error',
                confirmButtonColor: '#2a1f2e'
            };
            break;
    }

    // Eksekusi SweetAlert jika config ditemukan
    if (Object.keys(swalConfig).length > 0) {
        Swal.fire({
            ...swalConfig,
            background: '#fff9fb',
            borderRadius: '2rem',
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            },
            customClass: {
                title: 'font-playfair text-purpleCustom',
                popup: 'rounded-[2rem] shadow-2xl'
            }
        }).then(() => {
            // Bersihkan URL agar popup tidak muncul lagi saat halaman di-refresh
            window.history.replaceState({}, document.title, window.location.pathname);
        });
    }
}

</script>
</body>
</html>