<?php
// Pastikan koneksi $conn tersedia
// Query untuk mengambil semua statistik utama dalam satu blok
$query_stats = "SELECT 
    (SELECT COUNT(*) FROM BOOKINGS) as TOTAL_BOOKING,
    (SELECT COUNT(*) FROM BOOKINGS WHERE STATUS = 'pending') as PENDING_BOOKING,
    (SELECT COUNT(*) FROM BOOKINGS WHERE STATUS = 'paid') as SUCCESS_BOOKING,
    (SELECT COUNT(*) FROM USERS WHERE ROLE = 'member') as TOTAL_CUSTOMER,
    (SELECT COUNT(*) FROM SERVICES) as TOTAL_SERVICES,
    (SELECT COUNT(*) FROM GALLERY) as TOTAL_GALLERY,
    (SELECT SUM(s.HARGA) FROM BOOKINGS b JOIN SERVICES s ON b.SERVICE_ID = s.SERVICE_ID WHERE b.STATUS = 'paid') as TOTAL_REVENUE
    FROM DUAL";

$stid_stats = oci_parse($conn, $query_stats);
oci_execute($stid_stats);
$s = oci_fetch_array($stid_stats, OCI_ASSOC);

// Ambil 5 Booking Terbaru untuk ditampilkan di bawah statistik
$query_recent = "SELECT b.BOOKING_ID, u.NAMA, s.NAMA_LAYANAN, b.TANGGAL_BOOKING, b.STATUS 
                 FROM BOOKINGS b 
                 JOIN USERS u ON b.USER_ID = u.USER_ID 
                 JOIN SERVICES s ON b.SERVICE_ID = s.SERVICE_ID 
                 WHERE ROWNUM <= 5
                 ORDER BY b.CREATED_AT DESC";
$stid_recent = oci_parse($conn, $query_recent);
oci_execute($stid_recent);
?>

<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard Overview</h2>
    <p class="text-gray-500">Ringkasan aktivitas Hema BeautySalon hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-green-500 hover:shadow-md transition">
        <div class="flex justify-between items-center mb-4">
            <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 text-xl">
                <i class="fas fa-wallet"></i>
            </div>
            <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg">Pendapatan</span>
        </div>
        <p class="text-gray-400 text-sm">Total Omzet</p>
        <h3 class="text-2xl font-bold text-gray-800">Rp <?= number_format($s['TOTAL_REVENUE'] ?? 0, 0, ',', '.') ?></h3>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-pink-500 hover:shadow-md transition">
        <div class="flex justify-between items-center mb-4">
            <div class="w-12 h-12 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-600 text-xl">
                <i class="fas fa-calendar-check"></i>
            </div>
            <span class="text-xs font-bold text-pink-500 bg-pink-50 px-2 py-1 rounded-lg">Pesanan</span>
        </div>
        <p class="text-gray-400 text-sm">Total Booking</p>
        <h3 class="text-2xl font-bold text-gray-800"><?= $s['TOTAL_BOOKING'] ?> <span class="text-sm font-normal text-gray-400 text-[14px]">Janji</span></h3>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-yellow-500 hover:shadow-md transition">
        <div class="flex justify-between items-center mb-4">
            <div class="w-12 h-12 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 text-xl">
                <i class="fas fa-clock"></i>
            </div>
            <span class="text-xs font-bold text-yellow-500 bg-yellow-50 px-2 py-1 rounded-lg">Pending</span>
        </div>
        <p class="text-gray-400 text-sm">Butuh Konfirmasi</p>
        <h3 class="text-2xl font-bold text-gray-800"><?= $s['PENDING_BOOKING'] ?></h3>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border-l-4 border-blue-500 hover:shadow-md transition">
        <div class="flex justify-between items-center mb-4">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-xl">
                <i class="fas fa-users"></i>
            </div>
            <span class="text-xs font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-lg">Member</span>
        </div>
        <p class="text-gray-400 text-sm">Pelanggan Terdaftar</p>
        <h3 class="text-2xl font-bold text-gray-800"><?= $s['TOTAL_CUSTOMER'] ?></h3>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-gradient-to-r from-purple-600 to-indigo-700 p-6 rounded-3xl text-white shadow-lg">
        <div class="flex justify-between items-center">
            <div>
                <h4 class="text-lg font-semibold opacity-80">Layanan Aktif</h4>
                <p class="text-4xl font-bold mt-2"><?= $s['TOTAL_SERVICES'] ?></p>
                <p class="text-sm mt-4 italic opacity-70">* Admin dapat menambah/edit di menu Layanan</p>
            </div>
            <i class="fas fa-cut text-6xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-gradient-to-r from-pink-500 to-rose-600 p-6 rounded-3xl text-white shadow-lg">
        <div class="flex justify-between items-center">
            <div>
                <h4 class="text-lg font-semibold opacity-80">Koleksi Galeri</h4>
                <p class="text-4xl font-bold mt-2"><?= $s['TOTAL_GALLERY'] ?></p>
                <p class="text-sm mt-4 italic opacity-70">* Foto yang tampil di landing page</p>
            </div>
            <i class="fas fa-images text-6xl opacity-20"></i>
        </div>
    </div>
</div>

<div class="bg-white rounded-[2rem] shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
        <h3 class="font-bold text-gray-800">Aktivitas Booking Terkini</h3>
        <a href="admin_dashboard.php?page=bookings" class="text-pink-500 text-sm font-semibold hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase">
                <tr>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Layanan</th>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php while ($row = oci_fetch_array($stid_recent, OCI_ASSOC)): ?>
                <tr class="hover:bg-gray-50 transition text-sm">
                    <td class="p-4 font-bold text-gray-700"><?= $row['NAMA'] ?></td>
                    <td class="p-4"><?= $row['NAMA_LAYANAN'] ?></td>
                    <td class="p-4"><?= date('d/m/Y', strtotime($row['TANGGAL_BOOKING'])) ?></td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?= $row['STATUS'] == 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600' ?>">
                            <?= $row['STATUS'] ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>