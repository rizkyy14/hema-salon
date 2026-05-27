<?php
session_start();
require_once '../config.php';

if ($_SESSION['role'] !== 'admin') exit;

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $from = isset($_GET['from']) ? $_GET['from'] : 'dashboard';

    $sql = "UPDATE BOOKINGS SET STATUS = :status WHERE BOOKING_ID = :id";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':status', $status);
    oci_bind_by_name($stid, ':id', $id);
    
    if (oci_execute($stid)) {
        // Kembali ke halaman admin dengan parameter page yang sesuai
        header("Location: dashboard.php?page=$from&status=updated");
    } else {
        echo "Gagal update status.";
    }
}
?>