<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Manajemen Layanan</h2>
    <button onclick="Swal.fire('Fitur Tambah', 'Buka modal di sini', 'info')" class="bg-pink-500 text-white px-4 py-2 rounded-lg">
        + Tambah Layanan
    </button>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50">
            <tr>
                <th class="p-4">Nama Layanan</th>
                <th class="p-4">Harga</th>
                <th class="p-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stid = oci_parse($conn, "SELECT * FROM SERVICES");
            oci_execute($stid);
            while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
            <tr class="border-t border-gray-100">
                <td class="p-4"><?= $row['NAMA_LAYANAN'] ?></td>
                <td class="p-4 text-pink-600 font-bold">Rp <?= number_format($row['HARGA']) ?></td>
                <td class="p-4">
                    <button class="text-blue-500 mr-2"><i class="fas fa-edit"></i></button>
                    <button class="text-red-500"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>