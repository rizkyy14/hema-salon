<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $u_id   = $_SESSION['user_id'];
    $s_id   = $_POST['service_id'];
    $tgl    = $_POST['date']; // YYYY-MM-DD
    $jam    = $_POST['time']; // HH:mm
    $note   = $_POST['notes'];
    $st_val = 'pending';

    // Gunakan nama bind variable yang lebih unik (misal ditambah awalan 'b_')
    // untuk menghindari bentrok dengan reserved keywords Oracle
    $sql = "INSERT INTO BOOKINGS (USER_ID, SERVICE_ID, TANGGAL_BOOKING, JAM_BOOKING, STATUS, CATATAN) 
            VALUES (:b_uid, :b_sid, TO_DATE(:b_tgl, 'YYYY-MM-DD'), :b_jam, :b_status, :b_note)";
    
    $stid = oci_parse($conn, $sql);

    // Binding dengan nama yang baru
    oci_bind_by_name($stid, ':b_uid', $u_id);
    oci_bind_by_name($stid, ':b_sid', $s_id);
    oci_bind_by_name($stid, ':b_tgl', $tgl);
    oci_bind_by_name($stid, ':b_jam', $jam);
    oci_bind_by_name($stid, ':b_status', $st_val);
    oci_bind_by_name($stid, ':b_note', $note);

    $result = oci_execute($stid);

    if ($result) {
    // Arahkan kembali ke index dengan parameter status=success
    header("Location: index.php?status=booking_success");
    exit();
} else {
    $e = oci_error($stid);
    header("Location: index.php?status=booking_error");
    exit();
}

    oci_free_statement($stid);
    oci_close($conn);
}
?>