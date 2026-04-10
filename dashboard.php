<?php
session_start();
include 'koneksi.php';

// --- PROTEKSI HALAMAN ---
// Jika belum login, tendang ke halaman login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

// --- LOGIKA HAPUS ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $stmt_hapus = mysqli_prepare($koneksi, "DELETE FROM tb_kendaraan WHERE id_kendaraan = ?");
    mysqli_stmt_bind_param($stmt_hapus, "i", $id_hapus);
    
    if (mysqli_stmt_execute($stmt_hapus)) {
        header("Location: index.php?pesan=hapus_sukses");
        exit;
    }
}

// --- LOGIKA MENAMBAH DATA ---
if (isset($_POST['submit'])) {
    $plat = strtoupper($_POST['plat_nomor']);
    $jenis = $_POST['jenis_kendaraan']; 
    $warna = $_POST['warna'];
    $pemilik = $_POST['pemilik'];
    $id_user = $_SESSION['id_user']; // AMBIL DARI SESSION LOGIN

    $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssi", $plat, $jenis, $warna, $pemilik, $id_user);
    
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=tambah_sukses");
        exit;
    }
}

$result = mysqli_query($koneksi, "SELECT * FROM tb_kendaraan ORDER BY id_kendaraan DESC");
$total_kendaraan = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir - Beranda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <nav class="bg-teal-600 text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                
                <div class="flex items-center space-x-3 cursor-pointer" onclick="window.location.href='index.php'">
                    <div class="bg-white p-1.5 rounded-lg shadow-inner text-xl">🅿️</div>
                    <span class="text-xl font-bold uppercase tracking-tighter">Sistem Parkir</span>
                </div>

                <div class="hidden md:flex items-center space-x-1">
                    <a href="index.php" class="px-4 py-2 rounded-lg bg-teal-700 font-semibold transition">Beranda</a>
                    <a href="laporan.php" class="px-4 py-2 rounded-lg hover:bg-teal-500 transition">Laporan</a>
                    
                    <div class="h-8 w-px bg-teal-400 mx-2"></div>
                    
                    <div class="flex items-center space-x-3 pl-2">
                        <span class="text-sm font-medium">Halo, <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)</span>
                        <a href="logout.php" onclick="return confirm('Keluar dari sistem?')" class="bg-red-500 hover:bg-red-600 px-3 py-1.5 rounded-lg text-xs font-bold transition">LOGOUT</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="bg-blue-100 p-2 rounded-lg mr-3">📝</span> Input Kendaraan Baru
                </h2>
                <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="flex flex-col">
                        <label class="text-sm font-semibold text-gray-600 mb-1 ml-1">Plat Nomor</label>
                        <input type="text" name="plat_nomor" required class="border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none uppercase font-bold tracking-widest">
                    </div>
                    <div class="flex flex-col">
                        <label class="text-sm font-semibold text-gray-600 mb-1 ml-1">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" required class="border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none">
                            <option value="mobil">🚗 Mobil</option>
                            <option value="motor">🏍️ Motor</option>
                        </select>
                    </div>
                    <div class="flex flex-col">
                        <label class="text-sm font-semibold text-gray-600 mb-1 ml-1">Warna</label>
                        <input type="text" name="warna" required class="border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none">
                    </div>
                    <div class="flex flex-col">
                        <label class="text-sm font-semibold text-gray-600 mb-1 ml-1">Nama Pemilik</label>
                        <input type="text" name="pemilik" required class="border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none">
                    </div>
                    <button type="submit" name="submit" class="md:col-span-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition transform active:scale-[0.98]">
                        Simpan Data Parkir
                    </button>
                </form>
            </div>

            <div class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-8 rounded-2xl shadow-xl flex flex-col items-center justify-center text-center">
                <p class="text-sm uppercase tracking-widest font-semibold opacity-80">Kendaraan Aktif</p>
                <h3 class="text-7xl font-black my-2"><?php echo $total_kendaraan; ?></h3>
            </div>
        </div>

        </main>
</body>
</html>
