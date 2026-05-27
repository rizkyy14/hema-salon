<?php
// Query yang sudah diperbaiki (Menghapus U.WHATSAPP yang menyebabkan error)
$query_all_bookings = "SELECT b.BOOKING_ID, u.NAMA, u.EMAIL, s.NAMA_LAYANAN, s.HARGA, 
                       b.TANGGAL_BOOKING, b.JAM_BOOKING, b.STATUS, b.CATATAN
                       FROM BOOKINGS b 
                       JOIN USERS u ON b.USER_ID = u.USER_ID 
                       JOIN SERVICES s ON b.SERVICE_ID = s.SERVICE_ID 
                       ORDER BY b.CREATED_AT DESC";

$stid_bookings = oci_parse($conn, $query_all_bookings);
oci_execute($stid_bookings);
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Kelola Booking</h2>
        <p class="text-gray-500">Daftar seluruh janji temu pelanggan Hema BeautySalon.</p>
    </div>
    <button onclick="location.reload()" class="bg-white p-3 rounded-2xl shadow-sm text-gray-600 hover:text-pink-500 transition">
        <i class="fas fa-sync-alt"></i>
    </button>
</div>

<div class="bg-white rounded-[2rem] shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-gray-400 text-xs uppercase">
                <tr>
                    <th class="p-5">ID</th>
                    <th class="p-5">Pelanggan</th>
                    <th class="p-5">Layanan</th>
                    <th class="p-5">Jadwal</th>
                    <th class="p-5">Total Harga</th>
                    <th class="p-5 text-center">Status</th>
                    <th class="p-5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php while ($row = oci_fetch_array($stid_bookings, OCI_ASSOC)): 
                    $status_low = strtolower($row['STATUS']);
                ?>
                <tr class="hover:bg-pink-50/30 transition">
                    <td class="p-5 text-gray-400 text-xs">#<?= $row['BOOKING_ID'] ?></td>
                    <td class="p-5">
                        <div class="font-bold text-gray-800"><?= $row['NAMA'] ?></div>
                        <div class="text-xs text-green-600 font-medium italic">
                            <i class="fab fa-mail"></i> <?= $row['EMAIL'] ?>
                        </div>
                    </td>
                    <td class="p-5 text-gray-600"><?= $row['NAMA_LAYANAN'] ?></td>
                    <td class="p-5">
                        <div class="text-sm font-semibold"><?= date('d M Y', strtotime($row['TANGGAL_BOOKING'])) ?></div>
                        <div class="text-xs text-gray-400"><?= $row['JAM_BOOKING'] ?> WIB</div>
                    </td>
                    <td class="p-5 font-bold text-gray-700">Rp <?= number_format($row['HARGA'], 0, ',', '.') ?></td>
                    <td class="p-5 text-center">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase 
                            <?= $status_low == 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600' ?>">
                            <?= $row['STATUS'] ?>
                        </span>
                    </td>
                    <td class="p-5 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="print_invoice.php?id=<?= $row['BOOKING_ID'] ?>" target="_blank" 
                               class="w-8 h-8 flex items-center justify-center rounded-xl bg-gray-100 text-gray-500 hover:bg-gray-200 transition" 
                               title="Cetak Invoice">
                                <i class="fas fa-print text-sm"></i>
                            </a>

                            <?php if ($status_low == 'pending'): ?>
                            <button onclick="confirmPayment(<?= $row['BOOKING_ID'] ?>)" 
                                    class="w-8 h-8 flex items-center justify-center rounded-xl bg-green-100 text-green-600 hover:bg-green-200 transition"
                                    title="Tandai Sudah Bayar">
                                <i class="fas fa-check text-sm"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmPayment(id) {
    Swal.fire({
        title: 'Konfirmasi Pembayaran',
        text: "Apakah pelanggan ini sudah menyelesaikan pembayaran?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Sudah Bayar!',
        cancelButtonText: 'Batal',
        borderRadius: '1.5rem'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `../admin/update_status.php?id=${id}&status=paid&from=bookings`;
        }
    })
}
</script>