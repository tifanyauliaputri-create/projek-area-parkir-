<?php
session_start();

// Simulasi login untuk testing
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = 'admin'; 
    $_SESSION['nama'] = 'User Demo';
}

// Logika Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php"); // Pastikan file ini namanya index.php
    exit();
}

// Fungsi ganti role (Hanya untuk keperluan demo/testing)
if (isset($_GET['switch'])) {
    $_SESSION['role'] = $_GET['switch'];
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Parking System - Toska Theme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --toska-primary: #008b8b;
            --toska-secondary: #20c997;
            --toska-bg: #e0f2f1;
        }

        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-toska {
            background-color: var(--toska-primary);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-toska .navbar-brand, 
        .navbar-toska .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar-toska .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            border-radius: 4px;
        }

        .btn-logout {
            background-color: #e63946;
            color: white !important;
            border-radius: 5px;
            padding: 5px 15px !important;
        }

        .btn-logout:hover {
            background-color: #c1121f !important;
        }

        .page-header {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid var(--toska-primary);
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .badge-role {
            background-color: var(--toska-secondary);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-toska mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <span class="me-2">🅿️</span> E-PARKING
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                
                <?php if ($_SESSION['role'] == 'admin') : ?>
                    <li class="nav-item"><a class="nav-link" href="user.php">CRUD User</a></li>
                    <li class="nav-item"><a class="nav-link" href="tarif.php">CRUD Tarif</a></li>
                    <li class="nav-item"><a class="nav-link" href="area_parkir.php">CRUD Area</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">CRUD Kendaraan</a></li>
                    <li class="nav-item"><a class="nav-link" href="log_aktivitas.php">Log Aktivitas</a></li>

                <?php elseif ($_SESSION['role'] == 'owner') : ?>
                    <li class="nav-item"><a class="nav-link" href="rekap_transaksi.php">Rekap Transaksi</a></li>

                <?php elseif ($_SESSION['role'] == 'petugas') : ?>
                    <li class="nav-item"><a class="nav-link" href="transaksi.php">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="cetak_struk.php">Cetak Struk Parkir</a></li>
                <?php endif; ?>

            </ul>

            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3 text-white d-none d-lg-block">
                    <small>Login as: <strong><?= ucfirst($_SESSION['role']); ?></strong></small>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn-logout" href="?action=logout" onclick="return confirm('Keluar dari sistem?')">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h3 class="mb-1">Panel Kendali <span class="badge badge-role text-white"><?= strtoupper($_SESSION['role']); ?></span></h3>
        <p class="text-muted mb-0">Selamat datang kembali di sistem manajemen parkir nusantara.</p>
    </div>

    <div class="alert alert-info border-0 shadow-sm">
        <h5>💡 Demo Switcher (Ganti Role):</h5>
        <div class="btn-group mt-2">
            <a href="?switch=admin" class="btn btn-sm btn-outline-dark <?= $_SESSION['role'] == 'admin' ? 'active' : '' ?>">Sebagai Admin</a>
            <a href="?switch=owner" class="btn btn-sm btn-outline-dark <?= $_SESSION['role'] == 'owner' ? 'active' : '' ?>">Sebagai Owner</a>
            <a href="?switch=petugas" class="btn btn-sm btn-outline-dark <?= $_SESSION['role'] == 'petugas' ? 'active' : '' ?>">Sebagai Petugas</a>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5 text-center">
                    <h5 class="text-muted">Konten halaman untuk <strong><?= ucfirst($_SESSION['role']); ?></strong> akan muncul di sini.</h5>
                    <p>Klik menu di navigasi atas untuk berpindah halaman.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
