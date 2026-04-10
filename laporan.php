<?php
include 'koneksi.php';

// Ambil data untuk ringkasan
$query_total = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_kendaraan");
$data_total = mysqli_fetch_assoc($query_total);

$query_mobil = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_kendaraan WHERE jenis_kendaraan = 'mobil'");
$data_mobil = mysqli_fetch_assoc($query_mobil);

$query_motor = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_kendaraan WHERE jenis_kendaraan = 'motor'");
$data_motor = mysqli_fetch_assoc($query_motor);

// Ambil semua data untuk tabel
$result = mysqli_query($koneksi, "SELECT * FROM tb_kendaraan ORDER BY id_kendaraan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Parkir Area</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-teal-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">📊 LAPORAN KENDARAAN</h1>
            <a href="index.php" class="bg-teal-700 px-4 py-2 rounded hover:bg-teal-800 transition text-sm"> Kembali ke Dashboard</a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-500">
                <p class="text-gray-500 text-sm">Total Kendaraan</p>
                <h2 class="text-3xl font-bold"><?php echo $data_total['total']; ?></h2>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-purple-500">
                <p class="text-gray-500 text-sm">Total Mobil</p>
                <h2 class="text-3xl font-bold"><?php echo $data_mobil['total']; ?></h2>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-orange-500">
                <p class="text-gray-500 text-sm">Total Motor</p>
                <h2 class="text-3xl font-bold"><?php echo $data_motor['total']; ?></h2>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-4 border-b bg-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-700">Rincian Data Terdaftar</h3>
                <button onclick="window.print()" class="bg-gray-800 text-white px-3 py-1 rounded text-sm hover:bg-black">Cetak Laporan</button>
            </div>
            <table class="w-full text-left">
                <thead class="bg-gray-100 text-gray-600 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Plat Nomor</th>
                        <th class="px-6 py-3">Jenis</th>
                        <th class="px-6 py-3">Pemilik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">#<?php echo $row['id_kendaraan']; ?></td>
                        <td class="px-6 py-4 font-mono font-bold"><?php echo $row['plat_nomor']; ?></td>
                        <td class="px-6 py-4 uppercase text-xs"><?php echo $row['jenis_kendaraan']; ?></td>
                        <td class="px-6 py-4"><?php echo $row['pemilik']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
