<?php
// Ambil data galeri sesuai kolom di gambar: JUDUL, DESKRIPSI, IMAGE_URL, KATEGORI
$query_gal = "SELECT GALLERY_ID, JUDUL, DESKRIPSI, IMAGE_URL, KATEGORI FROM GALLERY ORDER BY CREATED_AT DESC";
$stid_gal = oci_parse($conn, $query_gal);
oci_execute($stid_gal);
?>

<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Kelola Galeri</h2>
        <p class="text-gray-500">Update portofolio Hema BeautySalon sesuai kategori.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-[2rem] shadow-sm sticky top-24 border border-gray-100">
            <h3 class="text-xl font-bold mb-6 flex items-center gap-2 text-purpleCustom">
                <i class="fas fa-plus-circle text-hotpinkCustom"></i> Tambah Foto
            </h3>
            <form action="../admin/proses_gallery.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="text-sm font-semibold ml-1">Pilih Gambar</label>
                    <input type="file" name="foto" required class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-pink-50 file:text-pink-700">
                </div>
                <div>
                    <label class="text-sm font-semibold ml-1">Judul</label>
                    <input type="text" name="judul" required placeholder="Contoh: Hair Styling" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-none outline-none focus:ring-2 focus:ring-hotpinkCustom mt-1">
                </div>
                <div>
    <label class="text-sm font-semibold ml-1">Kategori</label>
    <select name="kategori" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-none outline-none focus:ring-2 focus:ring-hotpinkCustom mt-1">
        <option value="">-- Pilih Layanan Salon --</option>
        <?php
        $query_svc = "SELECT CATEGORY_ID, NAMA_KATEGORI FROM CATEGORIES ORDER BY NAMA_KATEGORI ASC";
        $stid_svc = oci_parse($conn, $query_svc);
        oci_execute($stid_svc);
        while ($row_svc = oci_fetch_array($stid_svc, OCI_ASSOC)) {
            // PERBAIKAN: value diubah menjadi NAMA_KATEGORI agar teksnya yang terkirim ke proses_gallery.php
            echo "<option value='".htmlspecialchars($row_svc['NAMA_KATEGORI'])."'>".$row_svc['NAMA_KATEGORI']."</option>";
        }
        ?>
    </select>
</div>
                <div>
                    <label class="text-sm font-semibold ml-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="2" class="w-full px-4 py-3 rounded-xl bg-gray-50 border-none outline-none focus:ring-2 focus:ring-hotpinkCustom mt-1"></textarea>
                </div>
                <button type="submit" name="upload" class="w-full bg-blue-400 text-white font-bold py-4 rounded-2xl shadow-lg hover:bg-pink-600 transition-all">
                    SIMPAN KE GALERI
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <?php while ($row = oci_fetch_array($stid_gal, OCI_ASSOC)): ?>
            <div class="group relative bg-white p-3 rounded-2xl shadow-sm border border-gray-50">
                <img src="./uploads/gallery/<?= $row['IMAGE_URL'] ?>" class="w-full h-40 object-cover rounded-xl shadow-inner">
                <div class="mt-2">
                    <span class="text-[10px] font-bold text-hotpinkCustom uppercase"><?= $row['KATEGORI'] ?></span>
                    <p class="text-xs font-bold text-gray-800 truncate"><?= $row['JUDUL'] ?></p>
                </div>
                <a href="../admin/proses_gallery.php?hapus=<?= $row['GALLERY_ID'] ?>&file=<?= $row['IMAGE_URL'] ?>" 
                   onclick="return confirm('Hapus foto ini?')"
                   class="absolute top-4 right-4 bg-red-500 text-white w-8 h-8 flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 transition-opacity">
                    <i class="fas fa-trash text-xs"></i>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>