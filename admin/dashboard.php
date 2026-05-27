<?php
session_start();
require_once '../config.php';

// 1. Proteksi Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// 2. Tangkap parameter halaman (defaultnya 'dashboard')
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Hema Salon</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans flex">

    <aside class="w-64 bg-slate-900 h-screen sticky top-0 text-white p-6 shadow-xl">
        <div class="flex items-center gap-3 mb-10">
            <i class="fas fa-spa text-pink-400 text-2xl"></i>
            <span class="text-xl font-bold tracking-wider">HEMA ADMIN</span>
        </div>
        <nav class="space-y-2">
            <a href="dashboard.php?page=dashboard" class="flex items-center gap-3 p-3 rounded-lg transition <?= $page == 'dashboard' ? 'bg-pink-500' : 'hover:bg-slate-800 text-gray-400' ?>">
                <i class="fas fa-home w-5"></i> Dashboard
            </a>
            <a href="dashboard.php?page=bookings" class="flex items-center gap-3 p-3 rounded-lg transition <?= $page == 'bookings' ? 'bg-pink-500' : 'hover:bg-slate-800 text-gray-400' ?>">
                <i class="fas fa-calendar-check w-5"></i> Kelola Booking
            </a>
            <a href="dashboard.php?page=services" class="flex items-center gap-3 p-3 rounded-lg transition <?= $page == 'services' ? 'bg-pink-500' : 'hover:bg-slate-800 text-gray-400' ?>">
                <i class="fas fa-cut w-5"></i> Kelola Layanan
            </a>
            <a href="dashboard.php?page=gallery" class="flex items-center gap-3 p-3 rounded-lg transition <?= $page == 'gallery' ? 'bg-pink-500' : 'hover:bg-slate-800 text-gray-400' ?>">
                <i class="fas fa-images w-5"></i> Galeri Foto
            </a>
            <div class="pt-10">
                <a href="../logout.php" class="flex items-center gap-3 p-3 hover:bg-red-900/30 text-red-400 rounded-lg transition">
                    <i class="fas fa-sign-out-alt w-5"></i> Logout
                </a>
            </div>
        </nav>
    </aside>

    <main class="flex-1 p-8 h-screen overflow-y-auto">
        
        <?php
        switch ($page) {
            case 'bookings':
                include 'pages/bookings.php';
                break;
            
            case 'services':
                include 'pages/services.php';
                break;

            case 'gallery':
                include 'pages/gallery.php';
                break;

            default: // Halaman Dashboard Utama
                include 'pages/main_stats.php';
                break;
        }
        ?>

    </main>

</body>
</html>