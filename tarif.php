<?php
// 1. KONEKSI DATABASE
$host = "127.0.0.1";
$user = "root";
$pass = "root"; // Jika pakai XAMPP Windows biasanya kosong (""), jika Android/Mac biasanya "root"
$db   = "parkir";

// Koneksi awal
$conn = mysqli_connect($host, $user, $pass);

// Cek jika koneksi gagal
if (!$conn) {
    die("<div style='color:red;'>Koneksi Gagal: Silahkan cek username/password database kamu di baris 4-6 kode PHP.</div>");
}

// BUAT DATABASE & TABEL OTOMATIS (Supaya tidak error lagi)
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $db");
mysqli_select_db($conn, $db);

// Buat tabel tarif jika belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS tarif (
    id_tarif INT PRIMARY KEY AUTO_INCREMENT,
    jenis_kendaraan ENUM('motor', 'mobil', 'lainnya') NOT NULL,
    tarif_perjam INT NOT NULL
)");

// Buat tabel log jika belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS log_aktivitas (
    id_log INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT,
    aktivitas TEXT,
    waktu_aktivitas DATETIME
)");

// --- LOGIKA CRUD ---
$id_user_login = 1; 
$id_tarif = $jenis = $tarif = "";
$update = false;

// A. SIMPAN & UPDATE
if (isset($_POST['save'])) {
    $jenis = $_POST['jenis_kendaraan'];
    $tarif = $_POST['tarif_perjam'];

    if (!empty($_POST['id_tarif'])) {
        $id_update = $_POST['id_tarif'];
        mysqli_query($conn, "UPDATE tarif SET jenis_kendaraan='$jenis', tarif_perjam='$tarif' WHERE id_tarif=$id_update");
        $act = "Mengubah tarif ID $id_update ($jenis)";
    } else {
        mysqli_query($conn, "INSERT INTO tarif (jenis_kendaraan, tarif_perjam) VALUES ('$jenis', '$tarif')");
        $act = "Menambah tarif baru: $jenis";
    }
    
    mysqli_query($conn, "INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES ('$id_user_login', '$act', NOW())");
    header('location: tarif.php');
    exit();
}

// B. HAPUS
if (isset($_GET['delete'])) {
    $id_hapus = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tarif WHERE id_tarif=$id_hapus");
    mysqli_query($conn, "INSERT INTO log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES ('$id_user_login', 'Menghapus tarif ID $id_hapus', NOW())");
    header('location: tarif.php');
    exit();
}

// C. EDIT
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM tarif WHERE id_tarif=$id_edit");
    if ($res && mysqli_num_rows($res) > 0) {
        $update = true;
        $row = mysqli_fetch_array($res);
        $id_tarif = $row['id_tarif'];
        $jenis    = $row['jenis_kendaraan'];
        $tarif    = $row['tarif_perjam'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Parkir - Kelola Tarif</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #009688; padding-bottom: 10px; color: #333; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-save { background: #009688; color: white; width: 100%; }
        .btn-cancel { background: #f44336; color: white; text-decoration: none; display: inline-block; text-align: center; margin-top: 5px; width: 100%; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 12px; border: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .badge { background: #e0f2f1; color: #00796b; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>⚙️ Pengaturan Tarif Parkir</h2>
    
    <form method="POST">
        <input type="hidden" name="id_tarif" value="<?php echo $id_tarif; ?>">
        
        <label>Jenis Kendaraan:</label>
        <select name="jenis_kendaraan" required>
            <option value="motor" <?php if($jenis == 'motor') echo 'selected'; ?>>Motor</option>
            <option value="mobil" <?php if($jenis == 'mobil') echo 'selected'; ?>>Mobil</option>
            <option value="lainnya" <?php if($jenis == 'lainnya') echo 'selected'; ?>>Lainnya</option>
        </select>
        
        <label>Tarif per Jam (Rp):</label>
        <input type="number" name="tarif_perjam" value="<?php echo $tarif; ?>" placeholder="Masukkan angka, misal: 3000" required>
        
        <button type="submit" name="save" class="btn btn-save">
            <?php echo $update ? "Update Data" : "Simpan Data Baru"; ?>
        </button>
        
        <?php if($update): ?>
            <a href="tarif.php" class="btn btn-cancel">Batal / Reset</a>
        <?php endif; ?>
    </form>

    <hr>

    <table>
        <thead>
            <tr>
                <th>Jenis</th>
                <th>Tarif</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM tarif");
            while ($d = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><span class="badge"><?php echo ucfirst($d['jenis_kendaraan']); ?></span></td>
                    <td>Rp <?php echo number_format($d['tarif_perjam'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="tarif.php?edit=<?php echo $d['id_tarif']; ?>" style="color:blue;">Edit</a> | 
                        <a href="tarif.php?delete=<?php echo $d['id_tarif']; ?>" style="color:red;" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>>
