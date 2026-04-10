<?php
include 'koneksi.php';

// Cek apakah tombol simpan sudah diklik
if (isset($_POST['simpan'])) {
    $plat    = $_POST['plat_nomor'];
    $jenis   = $_POST['jenis_kendaraan'];
    $warna   = $_POST['warna'];
    $pemilik = $_POST['pemilik'];
    $id_user = $_POST['id_user'];

    // PERBAIKAN: Nama tabel diganti menjadi tb_kendaraan agar sesuai database
    $query = "INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, warna, pemilik, id_user) 
              VALUES ('$plat', '$jenis', '$warna', '$pemilik', '$id_user')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kendaraan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; }
        h2 { margin-top: 0; color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-container { margin-top: 20px; display: flex; gap: 10px; }
        .btn { flex: 1; padding: 10px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; text-align: center; font-weight: bold; }
        .btn-submit { background-color: #28a745; color: white; }
        .btn-back { background-color: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

<div class="card">
    <h2>Tambah Kendaraan</h2>
    <form method="POST">
        <div class="form-group">
            <label>Plat Nomor</label>
            <input type="text" name="plat_nomor" placeholder="Contoh: D 1234 ABC" required>
        </div>
        
        <div class="form-group">
            <label>Jenis Kendaraan</label>
            <select name="jenis_kendaraan" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="mobil">Mobil</option>
                <option value="motor">Motor</option>
            </select>
        </div>

        <div class="form-group">
            <label>Warna</label>
            <input type="text" name="warna" placeholder="Contoh: Hitam" required>
        </div>

        <div class="form-group">
            <label>Nama Pemilik</label>
            <input type="text" name="pemilik" placeholder="Nama lengkap" required>
        </div>

        <div class="form-group">
            <label>ID User (Admin/Petugas)</label>
            <input type="number" name="id_user" value="8" required>
        </div>

        <div class="btn-container">
            <a href="index.php" class="btn btn-back">Batal</a>
            <button type="submit" name="simpan" class="btn btn-submit">Simpan Data</button>
        </div>
    </form>
</div>

</body>
</html>
