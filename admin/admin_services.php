<?php
session_start();
require_once '../config.php';

// Proteksi Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: index.php"); exit();
}

// Ambil data layanan
$query = "SELECT * FROM SERVICES ORDER BY KATEGORI ASC, NAMA_LAYANAN ASC";
$stid = oci_parse($conn, $query);
oci_execute($stid);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Layanan - Admin Hema</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 font-sans flex">

    <aside class="w-64 bg-slate-900 h-screen sticky top-0 text-white p-6 shadow-xl">
        <div class="flex items-center gap-3 mb-10">
            <i class="fas fa-spa text-pink-400 text-2xl"></i>
            <span class="text-xl font-bold tracking-wider">HEMA ADMIN</span>
        </div>
        <nav class="space-y-4">
            <a href="admin_dashboard.php" class="flex items-center gap-3 p-3 hover:bg-slate-800 rounded-lg text-gray-400 transition"><i class="fas fa-home"></i> Dashboard</a>
            <a href="admin_services.php" class="flex items-center gap-3 p-3 bg-pink-500 rounded-lg transition"><i class="fas fa-cut"></i> Kelola Layanan</a>
            <a href="logout.php" class="flex items-center gap-3 p-3 hover:bg-red-900/30 text-red-400 rounded-lg transition mt-20"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="flex-1 p-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Manajemen Layanan</h2>
            <button onclick="openModal()" class="bg-pink-500 hover:bg-pink-600 text-white px-6 py-2 rounded-full font-bold shadow-lg transition flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Layanan
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-gray-400 text-xs uppercase">
                    <tr>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Nama Layanan</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php while ($row = oci_fetch_array($stid, OCI_ASSOC)): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4"><span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-[10px] font-bold uppercase"><?= $row['KATEGORI'] ?></span></td>
                        <td class="p-4 font-semibold text-gray-700"><?= $row['NAMA_LAYANAN'] ?></td>
                        <td class="p-4 text-pink-600 font-bold">Rp <?= number_format($row['HARGA'], 0, ',', '.') ?></td>
                        <td class="p-4 text-gray-400 text-sm italic"><?= substr($row['DESKRIPSI'], 0, 50) ?>...</td>
                        <td class="p-4 text-center">
                            <button class="text-blue-500 hover:text-blue-700 mx-2"><i class="fas fa-edit"></i></button>
                            <a href="hapus_layanan.php?id=<?= $row['SERVICE_ID'] ?>" onclick="return confirm('Hapus layanan ini?')" class="text-red-400 hover:text-red-600 mx-2">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="serviceModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-[2rem] w-full max-w-lg p-8 shadow-2xl relative">
            <button onclick="closeModal()" class="absolute top-6 right-6 text-gray-400 hover:text-red-500 text-2xl">&times;</button>
            <h3 class="text-2xl font-bold mb-6 text-gray-800">Tambah Layanan Baru</h3>
            
            <form action="proses_tambah_layanan.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">Nama Layanan</label>
                    <input type="text" name="nama" required class="w-full px-4 py-2 border rounded-xl outline-none focus:border-pink-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Kategori</label>
                    <select name="kategori" class="w-full px-4 py-2 border rounded-xl outline-none focus:border-pink-500">
                        <option value="Hair Care">Hair Care</option>
                        <option value="Makeup">Makeup</option>
                        <option value="Nail Care">Nail Care</option>
                        <option value="Henna Art">Henna Art</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Harga (Rupiah)</label>
                    <input type="number" name="harga" required class="w-full px-4 py-2 border rounded-xl outline-none focus:border-pink-500">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="3" class="w-full px-4 py-2 border rounded-xl outline-none focus:border-pink-500"></textarea>
                </div>
                <button type="submit" class="w-full bg-pink-500 text-white font-bold py-3 rounded-xl shadow-lg hover:bg-pink-600 transition">SIMPAN LAYANAN</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('serviceModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('serviceModal').classList.add('hidden'); }
    </script>
</body>
</html>