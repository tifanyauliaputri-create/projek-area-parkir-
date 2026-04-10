<?php
// 1. KONFIGURASI KONEKSI
$host = "127.0.0.1";
$user = "root";
$pass = "root"; // Sesuaikan jika kosong "" atau "root"
$db   = "parkir";

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// Inisialisasi Database
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db");
mysqli_select_db($conn, $db);

// --- PEMBUATAN TABEL OTOMATIS (Sesuai Struktur Database Kamu) ---
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tb_tarif (
    id_tarif INT PRIMARY KEY AUTO_INCREMENT,
    jenis_kendaraan ENUM('motor', 'mobil', 'lainnya') NOT NULL,
    tarif_perjam INT NOT NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tb_transaksi (
    id_parkir INT PRIMARY KEY AUTO_INCREMENT,
    id_kendaraan INT,
    waktu_masuk DATETIME,
    waktu_keluar DATETIME,
    id_tarif INT,
    durasi_jam INT,
    biaya_total INT,
    status VARCHAR(20),
    id_user INT,
    id_area INT,
    FOREIGN KEY (id_tarif) REFERENCES tb_tarif(id_tarif) ON DELETE CASCADE
)");

// --- LOGIKA KELOLA TARIF (CRUD) ---
$id_tarif_edit = $jenis_edit = $tarif_edit = "";
$update_mode = false;

if (isset($_POST['save_tarif'])) {
    $jenis = $_POST['jenis_kendaraan'];
    $tarif = $_POST['tarif_perjam'];
    if (!empty($_POST['id_tarif'])) {
        $id_upd = $_POST['id_tarif'];
        mysqli_query($conn, "UPDATE tb_tarif SET jenis_kendaraan='$jenis', tarif_perjam='$tarif' WHERE id_tarif=$id_upd");
    } else {
        mysqli_query($conn, "INSERT INTO tb_tarif (jenis_kendaraan, tarif_perjam) VALUES ('$jenis', '$tarif')");
    }
    header('location: parkir_sistem.php'); exit();
}

if (isset($_GET['delete_tarif'])) {
    $id_hps = $_GET['delete_tarif'];
    mysqli_query($conn, "DELETE FROM tb_tarif WHERE id_tarif=$id_hps");
    header('location: parkir_sistem.php'); exit();
}

if (isset($_GET['edit_tarif'])) {
    $id_e = $_GET['edit_tarif'];
    $res = mysqli_query($conn, "SELECT * FROM tb_tarif WHERE id_tarif=$id_e");
    if ($res && mysqli_num_rows($res) > 0) {
        $update_mode = true;
        $row = mysqli_fetch_array($res);
        $id_tarif_edit = $row['id_tarif'];
        $jenis_edit    = $row['jenis_kendaraan'];
        $tarif_edit    = $row['tarif_perjam'];
    }
}

// --- LOGIKA SIMPAN TRANSAKSI ---
if (isset($_POST['submit_transaksi'])) {
    $id_kendaraan = $_POST['id_kendaraan'];
    $id_tarif     = (int)$_POST['id_tarif_pilih']; // Kirim Angka ID
    $id_area      = $_POST['id_area'];
    $durasi       = (int)$_POST['durasi_jam'];
    
    // Ambil nominal tarif dari tb_tarif
    $cek_tarif = mysqli_query($conn, "SELECT tarif_perjam FROM tb_tarif WHERE id_tarif = $id_tarif");
    
    if ($cek_tarif && mysqli_num_rows($cek_tarif) > 0) {
        $data_tarif = mysqli_fetch_assoc($cek_tarif);
        $biaya_total = $durasi * $data_tarif['tarif_perjam'];
        
        $waktu_msk = date("Y-m-d H:i:s");
        $waktu_klr = date("Y-m-d H:i:s", strtotime("+$durasi hours"));

        $sql_trans = "INSERT INTO tb_transaksi (id_kendaraan, waktu_masuk, waktu_keluar, id_tarif, durasi_jam, biaya_total, status, id_user, id_area) 
                      VALUES ('$id_kendaraan', '$waktu_msk', '$waktu_klr', $id_tarif, '$durasi', '$biaya_total', 'masuk', '8', '$id_area')";
        
        if (mysqli_query($conn, $sql_trans)) {
            echo "<script>alert('Transaksi Berhasil! Total: Rp " . number_format($biaya_total) . "'); window.location='parkir_sistem.php';</script>";
        } else {
            echo "<div style='color:red;'>Gagal Simpan Transaksi: " . mysqli_error($conn) . "</div>";
        }
    } else {
        echo "<script>alert('Pilih tarif yang valid!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Parkir Terpadu</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 450px; border-top: 6px solid #009688; }
        h2 { color: #333; font-size: 1.2rem; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        input, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 10px; }
        .btn-tarif { background: #009688; color: white; }
        .btn-transaksi { background: #2196F3; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { padding: 10px; border: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .badge { background: #e0f2f1; color: #00796b; padding: 3px 7px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>

<div class="card">
    <h2>⚙️ 1. Atur Tarif Terlebih Dahulu</h2>
    <form method="POST">
        <input type="hidden" name="id_tarif" value="<?php echo $id_tarif_edit; ?>">
        <label>Jenis Kendaraan:</label>
        <select name="jenis_kendaraan" required>
            <option value="motor" <?php if($jenis_edit == 'motor') echo 'selected'; ?>>Motor</option>
            <option value="mobil" <?php if($jenis_edit == 'mobil') echo 'selected'; ?>>Mobil</option>
            <option value="lainnya" <?php if($jenis_edit == 'lainnya') echo 'selected'; ?>>Lainnya</option>
        </select>
        <label>Harga per Jam:</label>
        <input type="number" name="tarif_perjam" value="<?php echo $tarif_edit; ?>" placeholder="Contoh: 3000" required>
        <button type="submit" name="save_tarif" class="btn btn-tarif"><?php echo $update_mode ? "Update Tarif" : "Simpan Tarif"; ?></button>
    </form>

    <table>
        <thead>
            <tr><th>Jenis</th><th>Tarif</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM tb_tarif");
            while ($d = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><span class="badge"><?php echo ucfirst($d['jenis_kendaraan']); ?></span></td>
                    <td>Rp <?php echo number_format($d['tarif_perjam']); ?></td>
                    <td><a href="?edit_tarif=<?php echo $d['id_tarif']; ?>">Edit</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="card" style="border-top-color: #2196F3;">
    <h2>💳 2. Input Transaksi Parkir</h2>
    <form method="POST">
        <label>ID Kendaraan (dari tabel kendaraan):</label>
        <input type="number" name="id_kendaraan" placeholder="Contoh: 1" required>

        <label>Pilih Jenis Tarif (Wajib isi tarif dulu di kiri):</label>
        <select name="id_tarif_pilih" required>
            <option value="">-- Pilih Jenis --</option>
            <?php
            $data_pilihan = mysqli_query($conn, "SELECT * FROM tb_tarif");
            while ($p = mysqli_fetch_array($data_pilihan)) {
                // VALUE adalah ID (ANGKA), bukan teks
                echo "<option value='".$p['id_tarif']."'>".ucfirst($p['jenis_kendaraan'])." (Rp ".number_format($p['tarif_perjam']).")</option>";
            }
            ?>
        </select>

        <label>Durasi (Jam):</label>
        <input type="number" name="durasi_jam" value="1" min="1" required>

        <label>Area Parkir:</label>
        <select name="id_area">
            <option value="1">Area A1</option>
            <option value="2">Area B2</option>
        </select>

        <button type="submit" name="submit_transaksi" class="btn btn-transaksi">Konfirmasi & Simpan</button>
    </form>
</div>

</body>
</html>
