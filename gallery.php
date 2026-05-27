<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Hema BeautySalon</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">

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
    <style>
        .font-poppins { font-family: 'Poppins', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .filter-btn.active {
            background: linear-gradient(135deg, #ff6b8b, #8a4f7d);
            color: white;
            border-color: transparent;
        }
    </style>
</head>
<body class="font-poppins bg-[#fff9fb] text-purpleCustom">

    <nav class="fixed top-0 w-full z-[1000] bg-white/95 backdrop-blur-md shadow-sm py-4 px-6 lg:px-12 flex justify-between items-center">
        <a href="index.php" class="flex items-center gap-2">
            <i class="fas fa-spa text-hotpinkCustom text-2xl"></i>
            <span class="font-bold text-xl tracking-tight">Hema BeautySalon</span>
        </a>
        <a href="index.php" class="text-sm font-bold hover:text-hotpinkCustom transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> KEMBALI KE HOME
        </a>
    </nav>

    <section class="pt-32 pb-20 bg-gradient-to-b from-pinkCustom/20 to-transparent text-center px-6">
        <h1 class="text-5xl md:text-6xl font-playfair font-bold mb-4" data-aos="fade-up">Gallery Portfolio</h1>
        <p class="text-gray-500 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Kumpulan hasil karya terbaik kami untuk inspirasi kecantikan Anda.
        </p>
    </section>

    <section class="pb-24 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up">
                <button class="filter-btn active px-7 py-2.5 rounded-full border-2 border-pinkCustom font-bold transition-all" data-filter="all">
                    Semua
                </button>
                <?php
                // Ambil kategori unik dari database sesuai struktur tabel GALLERY
                $query_kat = "SELECT DISTINCT KATEGORI FROM GALLERY WHERE KATEGORI IS NOT NULL";
                $stid_kat = oci_parse($conn, $query_kat);
                oci_execute($stid_kat);
                while ($row_kat = oci_fetch_array($stid_kat, OCI_ASSOC)):
                    $kat = $row_kat['KATEGORI'];
                    // PERBAIKAN: Menghapus spasi agar aman digunakan sebagai data-filter (ex: private-makeup)
                    $filter_value = str_replace(' ', '-', strtolower($kat));
                ?>
                <button class="filter-btn px-7 py-2.5 rounded-full border-2 border-gray-200 text-gray-500 font-bold hover:border-hotpinkCustom hover:text-hotpinkCustom transition-all" 
                        data-filter="<?php echo $filter_value; ?>">
                    <?php echo $kat; ?>
                </button>
                <?php endwhile; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="gallery-grid">
                <?php
                // Ambil semua data gambar sesuai kolom JUDUL, DESKRIPSI, IMAGE_URL, KATEGORI
                $query_gal = "SELECT * FROM GALLERY ORDER BY CREATED_AT DESC";
                $stid_gal = oci_parse($conn, $query_gal);
                oci_execute($stid_gal);

                while ($row = oci_fetch_array($stid_gal, OCI_ASSOC)):
                    // Ambil isi deskripsi dengan aman jika tipe datanya CLOB/VARCHAR
                    $deskripsi_gal = "";
                    if (isset($row['DESKRIPSI'])) {
                        $deskripsi_gal = is_object($row['DESKRIPSI']) ? $row['DESKRIPSI']->load() : $row['DESKRIPSI'];
                    }

                    // PERBAIKAN: Mengganti spasi dengan strip untuk nama class agar dibaca sebagai satu kesatuan class (ex: private-makeup)
                    $kat_class = str_replace(' ', '-', strtolower($row['KATEGORI']));
                ?>
                <div class="gallery-card <?php echo $kat_class; ?> group relative bg-white rounded-[2rem] overflow-hidden shadow-md hover:shadow-xl transition-all duration-500" data-aos="zoom-in">
                    <a href="admin/uploads/gallery/<?php echo $row['IMAGE_URL']; ?>" data-lightbox="salon-gallery" data-title="<?php echo htmlspecialchars($row['JUDUL']); ?>">
                        <div class="h-72 overflow-hidden">
                            <img src="admin/uploads/gallery/<?php echo $row['IMAGE_URL']; ?>" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" 
                                 alt="<?php echo htmlspecialchars($row['JUDUL']); ?>">
                        </div>
                    </a>
                    
                    <div class="p-6">
                        <span class="text-[10px] font-bold text-hotpinkCustom uppercase tracking-widest bg-pink-50 px-3 py-1 rounded-full">
                            <?php echo htmlspecialchars($row['KATEGORI']); ?>
                        </span>
                        <h3 class="text-xl font-bold mt-3"><?php echo htmlspecialchars($row['JUDUL']); ?></h3>
                        <p class="text-gray-400 text-sm mt-1 line-clamp-2"><?php echo htmlspecialchars($deskripsi_gal); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <footer class="py-10 text-center border-t border-gray-100 text-gray-400 text-sm">
        &copy; 2024 Hema BeautySalon Portfolio
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // Logika Filter Gambar
        $(document).ready(function() {
            $('.filter-btn').click(function() {
                const value = $(this).attr('data-filter');
                
                // Toggle Active Class
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');

                if (value == 'all') {
                    $('.gallery-card').show('500');
                } else {
                    $('.gallery-card').not('.' + value).hide('300');
                    $('.gallery-card').filter('.' + value).show('300');
                }
            });
        });
    </script>
</body>
</html>