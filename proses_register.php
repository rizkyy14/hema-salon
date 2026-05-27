<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $password = $_POST['password']; // Simpan plain text sesuai permintaan sebelumnya
    $role = 'member';

    $sql = "INSERT INTO USERS (NAMA, EMAIL, PASSWORD, TELEPON, ROLE) 
            VALUES (:nama, :email, :pass, :telp, :role)";
    
    $stid = oci_parse($conn, $sql);

    oci_bind_by_name($stid, ':nama', $nama);
    oci_bind_by_name($stid, ':email', $email);
    oci_bind_by_name($stid, ':pass', $password);
    oci_bind_by_name($stid, ':telp', $telepon);
    oci_bind_by_name($stid, ':role', $role);

    $result = oci_execute($stid);

    if ($result) {
    header("Location: index.php?status=reg_success");
    exit();
} else {
    header("Location: index.php?status=reg_error");
    exit();
}

    oci_free_statement($stid);
}
?>