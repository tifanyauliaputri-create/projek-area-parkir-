<?php
session_start();
include 'koneksi.php';

// Proteksi Login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit();
}

// Filter Tanggal
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : date('Y-m-01');
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : date('Y-m-d');

// --- PERBAIKAN QUERY SESUAI GAMBAR ---
// Kolom 'waktu_masuk' adalah DateTime, jadi kita pakai DATE() untuk filter tanggal
$query_str = "SELECT * FROM tb_transaksi 
              WHERE DATE(waktu_masuk) BETWEEN '$tgl_mulai' AND '$tgl_selesai' 
              ORDER BY id_parkir DESC";
$query = mysqli_query($koneksi, $query_str);

if (!$query) {
    die("Query Gagal: " . mysqli_error($koneksi));
}

// Hitung Total Pendapatan (Kolom biaya_total)
$total_query = mysqli_query($koneksi, "SELECT SUM(biaya_total) as total FROM tb_transaksi 
                                       WHERE DATE(waktu_masuk) BETWEEN '$tgl_mulai' AND '$tgl_selesai'");
$total_data = mysqli_fetch_assoc($total_query);
$pendapatan = $total_data['total'] ?? 0;
$jumlah_transaksi = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Transaksi - Sistem Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display: none; } }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <div class="w-64 bg-teal-800 text-white p-6 hidden md:block no-print">
            <h2 class="text-2xl font-bold mb-8">Sistem Parkir</h2>
            <nav class="space-y-4">
                <a href="menu.php" class="block py-2 px-4 hover:bg-teal-700 rounded transition">Dashboard</a>
                <a href="rekap_transaksi.php" class="block py-2 px-4 bg-teal-600 rounded transition">Rekap Transaksi</a>
                <a href="logout.php" class="block py-2 px-4 text-red-300 hover:text-red-100 mt-10">Keluar</a>
            </nav>
        </div>

        <div class="flex-1 p-8">
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Rekap Transaksi</h1>
                <div class="text-right no-print">
                    <p class="text-sm text-gray-500">Login: <span class="font-bold text-teal-600"><?php echo $_SESSION['nama']; ?></span></p>
                </div>
            </header>

            <div class="bg-white p-6 rounded-xl shadow-sm mb-8 border border-gray-200 no-print">
                <form method="GET" class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="tgl_mulai" value="<?php echo $tgl_mulai; ?>" class="p-2 border rounded-lg outline-none focus:ring-2 focus:ring-teal-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" name="tgl_selesai" value="<?php echo $tgl_selesai; ?>" class="p-2 border rounded-lg outline-none focus:ring-2 focus:ring-teal-500">
                    </div>
                    <button type="submit" class="bg-teal-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-teal-700 transition">Filter</button>
                    <a href="rekap_transaksi.php" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">Reset</a>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl border-l-4 border-teal-500 shadow-sm">
                    <p class="text-gray-500 text-xs font-bold uppercase">Total Pendapatan (Periode Ini)</p>
                    <p class="text-3xl font-black text-teal-900">Rp <?php echo number_format($pendapatan, 0, ',', '.'); ?></p>
                </div>
                <div class="bg-white p-6 rounded-xl border-l-4 border-blue-500 shadow-sm">
                    <p class="text-gray-500 text-xs font-bold uppercase">Jumlah Transaksi</p>
                    <p class="text-3xl font-black text-blue-900"><?php echo $jumlah_transaksi; ?> <span class="text-sm font-normal">Data</span></p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="p-4 font-semibold text-gray-700">ID Parkir</th>
                            <th class="p-4 font-semibold text-gray-700 text-center">ID Kendaraan</th>
                            <th class="p-4 font-semibold text-gray-700">Waktu Masuk</th>
                            <th class="p-4 font-semibold text-gray-700">Waktu Keluar</th>
                            <th class="p-4 font-semibold text-gray-700 text-center">Durasi (Jam)</th>
                            <th class="p-4 font-semibold text-gray-700 text-right">Biaya Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        if($jumlah_transaksi > 0) {
                            while($row = mysqli_fetch_assoc($query)) { 
                        ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 text-gray-600 font-mono">#<?php echo $row['id_parkir']; ?></td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs font-bold text-gray-800">
                                        ID: <?php echo $row['id_kendaraan']; ?>
                                    </span>
                                </td>
                                <td class="p-4 text-gray-600 text-sm"><?php echo $row['waktu_masuk']; ?></td>
                                <td class="p-4 text-gray-600 text-sm"><?php echo $row['waktu_keluar']; ?></td>
                                <td class="p-4 text-center text-gray-800"><?php echo $row['durasi_jam']; ?></td>
                                <td class="p-4 font-bold text-teal-600 text-right">
                                    Rp <?php echo number_format($row['biaya_total'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='6' class='p-10 text-center text-gray-400 italic'>Tidak ada data transaksi ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 no-print">
                <button onclick="window.print()" class="text-sm font-semibold text-teal-700 flex items-center gap-2 hover:underline">
                    <span>🖨️</span> Cetak Laporan
                </button>
            </div>
        </div>
    </div>
</body>
</html>
