<?php
session_start();
require_once 'config.php';

// Proteksi: Wajib login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$u_id = $_SESSION['user_id'];

// Query mengambil data booking milik user tersebut
// Pastikan nama kolom sesuai dengan gambar tabel yang kamu kirim sebelumnya
$sql = "SELECT b.BOOKING_ID, s.NAMA_LAYANAN, s.HARGA, b.TANGGAL_BOOKING, b.JAM_BOOKING, b.STATUS, b.CATATAN 
        FROM BOOKINGS b 
        JOIN SERVICES s ON b.SERVICE_ID = s.SERVICE_ID 
        WHERE b.USER_ID = :b_uid 
        ORDER BY b.CREATED_AT DESC";

$stid = oci_parse($conn, $sql);

// Pastikan penulisan bind variable menggunakan tanda titik dua (:) di dalam string
// Gunakan nama variabel yang unik seperti :b_uid
oci_bind_by_name($stid, ':b_uid', $u_id);

$result = oci_execute($stid);

if (!$result) {
    $e = oci_error($stid);
    echo "Query Error: " . htmlentities($e['message']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Booking - Hema BeautySalon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pinkCustom: '#d4a5c3',
                        purpleCustom: '#2a1f2e',
                        hotpinkCustom: '#ff6b8b',
                    },
                    fontFamily: { 'poppins': ['Poppins'], 'playfair': ['Playfair Display'] }
                }
            }
        }
    </script>
</head>
<body class="bg-[#fff9fb] font-poppins text-purpleCustom">

    <nav class="bg-white shadow-md p-4 sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <a href="index.php" class="font-bold text-xl text-hotpinkCustom flex items-center gap-2">
                <i class="fas fa-arrow-left text-sm text-gray-400 hover:text-hotpinkCustom"></i> Kembali ke Home
            </a>
            <h1 class="font-playfair text-xl">Riwayat Cantikmu</h1>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-10">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl font-playfair font-bold mb-8 flex items-center gap-3">
                <i class="fas fa-history text-hotpinkCustom"></i> Histori Booking
            </h2>

            <?php 
            $count = 0;
            while ($row = oci_fetch_array($stid, OCI_ASSOC)): 
                $count++;
                $statusColor = ($row['STATUS'] == 'pending') ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700';
            ?>
                <div class="bg-white rounded-3xl p-6 shadow-sm mb-4 border border-pinkCustom/10 hover:shadow-md transition-shadow">
                    <div class="flex flex-wrap justify-between items-start gap-4">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-lightCustom rounded-2xl flex items-center justify-center text-hotpinkCustom text-xl">
                                <i class="fas fa-spa"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg"><?php echo $row['NAMA_LAYANAN']; ?></h4>
                                <p class="text-gray-500 text-sm"><i class="far fa-calendar-alt mr-1"></i> <?php echo date('d M Y', strtotime($row['TANGGAL_BOOKING'])); ?> | <i class="far fa-clock mr-1"></i> <?php echo $row['JAM_BOOKING']; ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider <?php echo $statusColor; ?>">
                                <?php echo $row['STATUS']; ?>
                            </span>
                            <p class="mt-2 font-bold text-hotpinkCustom">Rp <?php echo number_format($row['HARGA'], 0, ',', '.'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($count == 0): ?>
                <div class="text-center py-20">
                    <i class="fas fa-calendar-times text-6xl text-gray-200 mb-4"></i>
                    <p class="text-gray-500">Belum ada riwayat booking. Yuk, mulai treatment!</p>
                    <a href="booking.php" class="mt-4 inline-block text-hotpinkCustom font-bold underline">Booking Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>