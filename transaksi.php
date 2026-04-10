<?php
// 1. KONFIGURASI KONEKSI
$host = "127.0.0.1"; 
$user = "root";
$pass = "root";      
$db   = "parkir";
$port = 3306;        

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// 2. PROSES SIMPAN TRANSAKSI
if (isset($_POST['bayar_parkir'])) {
    $id_kendaraan = $_POST['id_kendaraan'];
    $id_tarif     = (int)$_POST['id_tarif']; 
    $id_area      = $_POST['id_area']; // ID dari tabel tb_area_parkir
    $durasi       = (int)$_POST['durasi_jam'];
    
    // Ambil harga per jam
    $query_harga = mysqli_query($conn, "SELECT tarif_per_jam FROM tb_tarif WHERE id_tarif = $id_tarif");
    
    if ($query_harga && mysqli_num_rows($query_harga) > 0) {
        $data_harga   = mysqli_fetch_assoc($query_harga);
        $tarif_satuan = $data_harga['tarif_per_jam']; 
        
        $biaya_total   = $durasi * $tarif_satuan;
        $waktu_masuk   = date("Y-m-d H:i:s");
        $waktu_keluar  = date("Y-m-d H:i:s", strtotime("+$durasi hours"));
        $status        = "masuk";
        $id_user       = 8; 

        // PERBAIKAN: Nama tabel 'tb_tansaksi' dan id_area mengisi id_parkir
        $query = "INSERT INTO tb_tansaksi (id_transaksi, id_parkir, id_kendaraan, waktu_masuk, waktu_keluar, id_tarif, durasi_jam, biaya_total, status, id_user, id_area) 
                  VALUES (NULL, '$id_area', '$id_kendaraan', '$waktu_masuk', '$waktu_keluar', $id_tarif, '$durasi', '$biaya_total', '$status', '$id_user', '$id_area')";

        if (mysqli_query($conn, $query)) {
            $last_id = mysqli_insert_id($conn);
            echo "<script>
                alert('Transaksi Berhasil!'); 
                window.location='cetak.php?id=$last_id';
            </script>";
        } else {
            echo "<div style='color:red; background:white; padding:10px;'>Gagal Simpan: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<script>alert('Gagal: Tarif tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Transaksi Parkir</title>
    <style>
        body { font-family: sans-serif; background: #f0f4f4; display: flex; justify-content: center; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        .btn { width: 100%; padding: 10px; background: #008080; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="card">
    <h2 style="text-align:center; color:#008080;">Transaksi Parkir</h2>
    <form method="POST">
        <div class="form-group">
            <label>ID KENDARAAN</label>
            <input type="number" name="id_kendaraan" required>
        </div>

        <div class="form-group">
            <label>JENIS KENDARAAN</label>
            <select name="id_tarif" required>
                <option value="">-- Pilih Jenis --</option>
                <?php
                $res_tarif = mysqli_query($conn, "SELECT * FROM tb_tarif");
                while($row = mysqli_fetch_assoc($res_tarif)) {
                    echo "<option value='".$row['id_tarif']."'>".ucwords($row['jenis_kendaraan'])."</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>DURASI (JAM)</label>
            <input type="number" name="durasi_jam" value="1" min="1" required>
        </div>

        <div class="form-group">
            <label>AREA LOKASI</label>
            <select name="id_area" required>
                <option value="">-- Pilih Area --</option>
                <?php
                // Ambil data dari tb_area_parkir
                $res_area = mysqli_query($conn, "SELECT * FROM tb_area_parkir");
                while($area = mysqli_fetch_assoc($res_area)) {
                    echo "<option value='".$area['id_area']."'>".$area['nama_area']."</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="bayar_parkir" class="btn">SIMPAN & CETAK</button>
    </form>
</div>

</body>
</html>
