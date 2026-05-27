<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kat  = $_POST['kategori'];
    $hrg  = $_POST['harga'];
    $desk = $_POST['deskripsi'];

    // Query Oracle
    $sql = "INSERT INTO SERVICES (NAMA_LAYANAN, KATEGORI, HARGA, DESKRIPSI) 
            VALUES (:nama, :kat, :hrg, :desk)";
    
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':nama', $nama);
    oci_bind_by_name($stid, ':kat', $kat);
    oci_bind_by_name($stid, ':hrg', $hrg);
    oci_bind_by_name($stid, ':desk', $desk);

    if (oci_execute($stid)) {
        header("Location: admin_services.php?status=add_success");
    } else {
        $e = oci_error($stid);
        echo "Error: " . $e['message'];
    }
    oci_free_statement($stid);
}
?>