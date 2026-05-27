<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Di modal login, pastikan name input untuk username diganti atau dianggap sebagai email
    $email = $_POST['username']; 
    $password = $_POST['password'];

    // Query sesuai kolom di gambar: USER_ID, NAMA, EMAIL, PASSWORD
    $sql = "SELECT USER_ID, NAMA, EMAIL, PASSWORD, ROLE FROM USERS WHERE EMAIL = :email";
    $stid = oci_parse($conn, $sql);
    
    oci_bind_by_name($stid, ':email', $email);
    oci_execute($stid);

    $row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_NULLS);

    if ($row) {
        // Cek password (pastikan case-sensitive sesuai di DB)
        if ($password === $row['PASSWORD']) {
            // Login Berhasil
            $_SESSION['user_id']   = $row['USER_ID'];
            $_SESSION['nama_user'] = $row['NAMA']; // Menggunakan kolom NAMA
            $_SESSION['email']     = $row['EMAIL'];
            $_SESSION['role']      = $row['ROLE'];

            if (isset($row['ROLE']) && strtolower($row['ROLE']) == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php?status=login_success");
            }
            exit();
        } else {
        // Password Salah
        header("Location: index.php?status=login_error_pass");
        exit();
    }
} else {
    // Email tidak ditemukan
    header("Location: index.php?status=login_error_user");
    exit();
}

    oci_free_statement($stid);
}
?>