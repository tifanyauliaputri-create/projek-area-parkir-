<?php
// Koneksi ke Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "perparkiran";

$conn = mysqli_connect($host, $user, $pass, $db);

// Logika Simpan Data
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];

    mysqli_query($conn, "INSERT INTO kendaraan (nama_pemilik, plat_nomor, jenis_kendaraan) VALUES ('$nama', '$plat', '$jenis')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Parking Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #008080; } /* Warna Teal sesuai gambar */
        .card-header { background-color: #008080; color: white; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">🅿️ E-Parking</a>
        <div class="d-flex text-white">
            <span class="me-3">Home</span>
            <span>Daftar Kendaraan</span>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Nama Pemilik</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Plat Nomor</label>
                            <input type="text" name="plat" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Jenis Kendaraan</label>
                            <select name="jenis" class="form-select">
                                <option value="Mobil">Mobil</option>
                                <option value="Motor">Motor</option>
                            </select>
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header">Daftar Kendaraan</div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Plat Nomor</th>
                                <th>Nama Pemilik</th>
                                <th>Jenis</th>
                                <th>Jam Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $data = mysqli_query($conn, "SELECT * FROM kendaraan ORDER BY id DESC");
                            $no = 1;
                            while($row = mysqli_fetch_array($data)):
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['plat_nomor']; ?></td>
                                <td><?= $row['nama_pemilik']; ?></td>
                                <td><?= $row['jenis_kendaraan']; ?></td>
                                <td><?= $row['jam_masuk']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
