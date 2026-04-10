<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM tb_transaksi WHERE id_transaksi = '$id'");
$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $plat = $_POST['plat_nomor'];
    $jenis = $_POST['jenis_kendaraan'];
    
    $query_upd = "UPDATE tb_transaksi SET plat_nomor='$plat', jenis_kendaraan='$jenis' WHERE id_transaksi='$id'";
    if (mysqli_query($koneksi, $query_upd)) {
        header("Location: data_kendaraan.php?pesan=update_berhasil");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">✏️ Edit Data</h2>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-sm font-bold text-gray-600 mb-2">Plat Nomor</label>
                <input type="text" name="plat_nomor" value="<?= $d['plat_nomor']; ?>" class="w-full p-3 border rounded-xl outline-none focus:ring-2 focus:ring-teal-500 uppercase font-bold">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-600 mb-2">Jenis Kendaraan</label>
                <select name="jenis_kendaraan" class="w-full p-3 border rounded-xl outline-none">
                    <option value="Mobil" <?= $d['jenis_kendaraan'] == 'Mobil' ? 'selected' : ''; ?>>Mobil</option>
                    <option value="Motor" <?= $d['jenis_kendaraan'] == 'Motor' ? 'selected' : ''; ?>>Motor</option>
                </select>
            </div>
            <div class="flex space-x-3">
                <a href="index.php" class="w-1/2 text-center bg-gray-200 py-3 rounded-xl font-bold">Batal</a>
                <button type="submit" name="update" class="w-1/2 bg-teal-600 text-white py-3 rounded-xl font-bold shadow-lg">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
