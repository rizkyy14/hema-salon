<?php
session_start();
require_once 'config.php';

// --- LOGIKA ASLI (TIDAK DIUBAH) ---
$category_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$category_id) {
    header("Location: index.php");
    exit;
}

$query_cat = "SELECT nama_kategori FROM categories WHERE category_id = :id";
$stid_cat = oci_parse($conn, $query_cat);
oci_bind_by_name($stid_cat, ":id", $category_id);
oci_execute($stid_cat);
$row_cat = oci_fetch_array($stid_cat, OCI_ASSOC);

$nama_halaman = ($row_cat) ? $row_cat['NAMA_KATEGORI'] : "Layanan Kami";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nama_halaman; ?> - Hema BeautySalon</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --pink: #d4a5c3;
            --purple: #8a4f7d;
            --hotpink: #ff6b8b;
            --light-pink: #fff0f5;
            --dark-purple: #2a1f2e;
            --white: #ffffff;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff9fb;
            color: var(--dark-purple);
            overflow-x: hidden;
        }

        /* Navbar Style dari Haircare */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 1.5rem 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; }
        .nav-container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-family: 'Playfair Display', serif; font-size: 1.8rem; font-weight: 700; color: var(--dark-purple); text-decoration: none; }
        .logo span { color: var(--hotpink); }

        /* Hero Style */
        .hero {
            padding: 12rem 0 6rem;
            background: linear-gradient(135deg, #fff0f5 0%, #fff9fb 100%);
            text-align: center;
        }
        .hero h1 { font-family: 'Playfair Display', serif; font-size: 4rem; color: var(--dark-purple); margin-bottom: 1.5rem; }

        /* Grid & Card Style dari Haircare */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
            padding: 5rem 0;
        }

        .service-card {
            background: var(--white);
            border-radius: 2rem;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(212, 165, 195, 0.2);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(212, 165, 195, 0.3);
            border-color: var(--hotpink);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 5px;
            background: linear-gradient(to right, var(--pink), var(--hotpink));
            opacity: 0; transition: var(--transition);
        }

        .service-card:hover::before { opacity: 1; }

        .service-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--dark-purple);
        }

        .service-card p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--hotpink);
            margin-bottom: 1.5rem;
            display: block;
        }

        .book-btn {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: var(--dark-purple);
            color: var(--white);
            text-decoration: none;
            border-radius: 3rem;
            font-weight: 600;
            transition: var(--transition);
            text-align: center;
        }

        .book-btn:hover {
            background: var(--hotpink);
            box-shadow: 0 10px 20px rgba(255, 107, 139, 0.3);
        }

        footer {
            background: var(--dark-purple);
            color: var(--white);
            padding: 4rem 0;
            text-align: center;
        }
    </style>
</head>
<body>

    <header id="header">
        <div class="container">
            <div class="nav-container">
                <a href="index.php" class="logo">Hema<span>Beauty</span></a>
                <a href="index.php" style="text-decoration:none; color: var(--hotpink); font-weight:600;">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container" data-aos="fade-up">
            <h1><?php echo htmlspecialchars($nama_halaman); ?></h1>
            <p>Sentuhan profesional untuk kecantikan abadi Anda</p>
        </div>
    </section>

    <section class="services-list">
        <div class="container">
            <div class="services-grid">
                <?php
                // --- LOGIKA ASLI (TIDAK DIUBAH) ---
                $query_service = "SELECT * FROM services WHERE category_id = :id ORDER BY service_id ASC";
                $stid_service = oci_parse($conn, $query_service);
                oci_bind_by_name($stid_service, ":id", $category_id);
                oci_execute($stid_service);

                $found = false;
                while ($row = oci_fetch_array($stid_service, OCI_ASSOC + OCI_RETURN_NULLS)) {
                    $found = true;
                    $desc = $row['DESKRIPSI'];
                    if (is_object($desc)) { $desc = $desc->load(); }
                ?>
                    <div class="service-card" data-aos="fade-up">
                        <div>
                            <h3><?php echo htmlspecialchars($row['NAMA_LAYANAN']); ?></h3>
                            <p><?php echo htmlspecialchars($desc); ?></p>
                        </div>
                        <div>
                            <span class="price-tag">Rp <?php echo number_format($row['HARGA'], 0, ',', '.'); ?></span>
                            <a href="booking.php?service_id=<?php echo $row['SERVICE_ID']; ?>" class="book-btn">Book Now</a>
                        </div>
                    </div>
                <?php 
                } 

                if (!$found) {
                    echo '<div style="grid-column: 1/-1; text-align: center; padding: 5rem 0; color: #999;">Belum ada layanan tersedia untuk kategori ini.</div>';
                }
                oci_free_statement($stid_service);
                ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Hema BeautySalon. Crafted with Love.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
    </script>
</body>
</html>