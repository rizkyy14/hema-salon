<?php
require_once '../config.php';
$id = $_GET['id'];

$sql = "SELECT b.*, u.NAMA, s.NAMA_LAYANAN, s.HARGA 
        FROM BOOKINGS b 
        JOIN USERS u ON b.USER_ID = u.USER_ID 
        JOIN SERVICES s ON b.SERVICE_ID = s.SERVICE_ID 
        WHERE b.BOOKING_ID = :id";
$stid = oci_parse($conn, $sql);
oci_bind_by_name($stid, ':id', $id);
oci_execute($stid);
$data = oci_fetch_array($stid, OCI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $id ?></title>
    <style>
        body { font-family: sans-serif; padding: 30px; }
        .line { border-bottom: 2px dashed #eee; margin: 20px 0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <h2 style="color: #ff6b8b">HEMA BEAUTY SALON</h2>
    <p>Jl. Sisingamangaraja No.71, Porsea</p>
    <div class="line"></div>
    <p><strong>Invoice:</strong> #<?= $id ?></p>
    <p><strong>Pelanggan:</strong> <?= $data['NAMA'] ?></p>
    <p><strong>Tanggal:</strong> <?= date('d M Y', strtotime($data['TANGGAL_BOOKING'])) ?></p>
    <div class="line"></div>
    <table width="100%">
        <tr>
            <td><?= $data['NAMA_LAYANAN'] ?></td>
            <td align="right">Rp <?= number_format($data['HARGA'], 0, ',', '.') ?></td>
        </tr>
    </table>
    <div class="line"></div>
    <h3 align="right">Total: Rp <?= number_format($data['HARGA'], 0, ',', '.') ?></h3>
    <p align="center"><em>Terima kasih telah melakukan perawatan!</em></p>
    <button class="no-print" onclick="window.print()">Cetak Ulang</button>
</body>
</html>