<?php
session_start();
include 'koneksi.php';

// Proteksi Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'petugas'; 
$username_session = $_SESSION['username'];

// Tentukan siapa saja yang boleh melihat menu-menu khusus
// Dalam hal ini: admin, petugas, dan owner
$allowed_roles = ['admin', 'petugas', 'owner'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        #mobile-menu { transition: all 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-slate-50">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <div class="bg-teal-600 text-white p-2 rounded-xl shadow-lg shadow-teal-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-lg font-bold text-slate-800 leading-none">Sistem Parkir</span>
                        <span class="text-[10px] font-bold text-teal-600 uppercase tracking-widest"><?= ucfirst($role) ?> Mode</span>
                    </div>
                </div>

                <button id="hamburger" class="lg:hidden p-2 rounded-xl bg-slate-100 text-slate-600 outline-none">
                    <svg id="icon-menu" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>

                <div class="hidden lg:flex items-center gap-1">
                    <a href="index.php" class="px-3 py-2 text-sm font-semibold hover:text-teal-600">Beranda</a>
                    
                    <?php if (in_array($role, $allowed_roles)): ?>
                        <a href="tambah_kendaraan.php" class="px-3 py-2 text-sm font-semibold hover:text-teal-600">Input Parkir</a>
                        <a href="tarif.php" class="px-3 py-2 text-sm font-semibold hover:text-teal-600">Tarif</a>
                        <a href="cetak_struk.php" class="px-3 py-2 text-sm font-semibold hover:text-teal-600">Cetak Struk</a>
                        
                        <a href="area_parkir.php" class="px-3 py-2 text-sm font-semibold hover:text-teal-600">Area</a>
                        <a href="transaksi.php" class="px-3 py-2 text-sm font-semibold hover:text-teal-600">Laporan</a>
                        
                        <?php if ($role == 'admin'): ?>
                            <a href="user.php" class="px-3 py-2 text-sm font-bold text-teal-600 bg-teal-50 rounded-lg">User</a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <a href="logout.php" class="ml-4 bg-rose-500 text-white px-5 py-2 rounded-xl text-xs font-bold shadow-lg shadow-rose-100 hover:bg-rose-600 transition">LOGOUT</a>
                </div>
            </div>

            <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 pb-6 pt-4 space-y-2">
                <a href="index.php" class="block px-4 py-3 rounded-xl text-sm font-bold bg-slate-50">Beranda</a>
                <?php if (in_array($role, $allowed_roles)): ?>
                    <a href="tambah_kendaraan.php" class="block px-4 py-3 rounded-xl text-sm font-semibold text-slate-600">Input Parkir</a>
                    <a href="tarif.php" class="block px-4 py-3 rounded-xl text-sm font-semibold text-slate-600">Tarif</a>
                    <a href="cetak_struk.php" class="block px-4 py-3 rounded-xl text-sm font-semibold text-slate-600">Cetak Struk</a>
                    <a href="area_parkir.php" class="block px-4 py-3 rounded-xl text-sm font-semibold text-slate-600">Area Parkir</a>
                <?php endif; ?>
                
                <hr class="border-slate-100 my-2">
                <div class="px-4 py-2">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Login Sebagai: <?= strtoupper($role) ?></p>
                    <a href="logout.php" class="block w-full text-center bg-rose-600 text-white py-3 rounded-2xl font-bold shadow-lg shadow-rose-100">LOGOUT</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h2 class="text-xl font-bold text-slate-800">Selamat Datang, <?= $username_session ?>!</h2>
            <p class="text-slate-500 text-sm">Gunakan menu di atas untuk mengelola data parkir.</p>
        </div>
    </main>

    <script>
        const btn = document.getElementById('hamburger');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
