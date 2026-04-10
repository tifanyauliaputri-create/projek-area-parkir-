
<?php
// 1. KONEKSI DATABASE
$host = "127.0.0.1";
$user = "root";
$pass = "root"; // Kosongkan jika pakai XAMPP standar ("")
$db   = "parkir";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

// 2. BUAT TABEL AREA OTOMATIS
$sql_table = "CREATE TABLE IF NOT EXISTS area_parkir (
    id_area INT PRIMARY KEY AUTO_INCREMENT,
    nama_area VARCHAR(50) NOT NULL,
    kapasitas INT NOT NULL,
    keterangan TEXT
)";
mysqli_query($conn, $sql_table);

// --- LOGIKA CRUD (HAPUS, SIMPAN, EDIT) ---
$id_area = $nama = $kapasitas = $ket = "";
$update = false;

// A. LOGIKA HAPUS (Tanpa butuh file terpisah)
if (isset($_GET['delete'])) {
    $id_del = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM area_parkir WHERE id_area=$id_del");
    header('location: area.php'); // Mengarahkan kembali ke file ini sendiri
    exit();
}

// B. LOGIKA SIMPAN & UPDATE
if (isset($_POST['save'])) {
    $nama      = $_POST['nama_area'];
    $kapasitas = $_POST['kapasitas'];
    $ket       = $_POST['keterangan'];

    if (!empty($_POST['id_area'])) {
        // PROSES UPDATE
        $id_upd = $_POST['id_area'];
        mysqli_query($conn, "UPDATE area_parkir SET nama_area='$nama', kapasitas='$kapasitas', keterangan='$ket' WHERE id_area=$id_upd");
    } else {
        // PROSES INSERT
        mysqli_query($conn, "INSERT INTO area_parkir (nama_area, kapasitas, keterangan) VALUES ('$nama', '$kapasitas', '$ket')");
    }
    header('location: area.php');
    exit();
}

// C. LOGIKA AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM area_parkir WHERE id_area=$id_edit");
    if ($res && mysqli_num_rows($res) > 0) {
        $update = true;
        $row = mysqli_fetch_array($res);
        $id_area   = $row['id_area'];
        $nama      = $row['nama_area'];
        $kapasitas = $row['kapasitas'];
        $ket       = $row['keterangan'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Parkir - Kelola Area</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #e9ecef; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-left: 5px solid #007bff; padding-left: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; color: white; }
        .btn-primary { background: #007bff; }
        .btn-danger { background: #dc3545; text-decoration: none; display: inline-block; font-size: 14px; padding: 10px 20px; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
        th { background: #f8f9fa; }
        .badge { background: #007bff; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px; }
    </style>
</head>
<body>

<div class="container">
    <h2>📍 Kelola Area Parkir</h2>
    <p>Gunakan form di bawah untuk menambah atau mengubah area.</p>
    <hr>

    <form method="POST" action="area.php">
        <input type="hidden" name="id_area" value="<?php echo $id_area; ?>">
        
        <div class="form-group">
            <label>Nama Area / Blok:</label>
            <input type="text" name="nama_area" value="<?php echo $nama; ?>" required>
        </div>

        <div class="form-group">
            <label>Kapasitas:</label>
            <input type="number" name="kapasitas" value="<?php echo $kapasitas; ?>" required>
        </div>

        <div class="form-group">
            <label>Keterangan:</label>
            <textarea name="keterangan" rows="2"><?php echo $ket; ?></textarea>
        </div>
        
        <button type="submit" name="save" class="btn btn-primary">
            <?php echo $update ? "💾 Perbarui Area" : "➕ Tambah Area"; ?>
        </button>
        
        <?php if($update): ?>
            <a href="area.php" class="btn btn-danger">Batal</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Area</th>
                <th>Kapasitas</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM area_parkir ORDER BY id_area DESC");
            while ($d = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><?php echo $d['id_area']; ?></td>
                    <td><strong><?php echo $d['nama_area']; ?></strong></td>
                    <td><span class="badge"><?php echo $d['kapasitas']; ?> Slot</span></td>
                    <td><?php echo $d['keterangan']; ?></td>
                    <td>
                        <a href="area.php?edit=<?php echo $d['id_area']; ?>" style="color: #007bff;">Edit</a> | 
                        <a href="area.php?delete=<?php echo $d['id_area']; ?>" style="color: #dc3545;" onclick="return confirm('Hapus area ini?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>

```
