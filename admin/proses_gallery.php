<?php
session_start();
require_once '../config.php';

if ($_SESSION['role'] !== 'admin') exit;

if (isset($_POST['upload'])) {
    $judul     = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $kategori  = $_POST['kategori'];
    $filename  = $_FILES['foto']['name'];
    $tempname  = $_FILES['foto']['tmp_name'];
    
    $newfilename = time() . "_" . str_replace(' ', '_', $filename);
    $folder = "uploads/gallery/";

    if (!is_dir($folder)) { mkdir($folder, 0777, true); }

    if (move_uploaded_file($tempname, $folder . $newfilename)) {
        // Query sesuai gambar: JUDUL, DESKRIPSI, IMAGE_URL, KATEGORI
        $sql = "INSERT INTO GALLERY (JUDUL, DESKRIPSI, IMAGE_URL, KATEGORI) 
                VALUES (:judul, :desk, :url, :kat)";
        
        $stid = oci_parse($conn, $sql);
        oci_bind_by_name($stid, ':judul', $judul);
        oci_bind_by_name($stid, ':desk', $deskripsi);
        oci_bind_by_name($stid, ':url', $newfilename);
        oci_bind_by_name($stid, ':kat', $kategori);
        
        if (oci_execute($stid)) {
            header("Location: dashboard.php?page=gallery&status=upload_success");
        } else {
            $e = oci_error($stid);
            echo "Gagal Simpan: " . $e['message'];
        }
    }
}

// LOGIKA HAPUS (Tetap sama, pastikan kolom ID benar)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $file = $_GET['file'];

    $sql = "DELETE FROM GALLERY WHERE GALLERY_ID = :id";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':id', $id);
    
    if (oci_execute($stid)) {
        if (file_exists("uploads/gallery/" . $file)) {
            unlink("uploads/gallery/" . $file);
        }
        header("Location: dashboard.php?page=gallery&status=delete_success");
    }
}
?>