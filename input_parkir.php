
<?php
// 1. KONFIGURASI KONEKSI (Sudah dioptimasi untuk HP/Android)
$host = "127.0.0.1"; // Gunakan IP, bukan 'localhost' untuk menghindari socket error
$user = "root";
$pass = "root";      // Jika di XAMPP Windows ganti jadi ""
$db   = "parkir";
$port = 3306;        // Port standar MySQL

// Mencoba koneksi
$conn = mysqli_connect($host, $user, $pass, $db, $port);

// Jika masih gagal, coba tanpa password (antisipasi settingan default server)
if (!$conn) {
    $conn = mysqli_connect($host, $user, "", $db, $port);
}

// Cek final jika tetap gagal
if (!$conn) {
    die("Koneksi gagal. Pastikan MySQL di aplikasi server (AwebServer/KSWEB) sudah RUNNING. Error: " . mysqli_connect_error());
}

// 2. PROSES INPUT DATA
if (isset($_POST['submit_masuk'])) {
    $no_plat   = mysqli_real_escape_string($conn, strtoupper($_POST['no_plat']));
    $id_tarif  = $_POST['id_tarif'];
    $id_area   = $_POST['id_area'];
    $waktu_msk = date("Y-m-d H:i:s");

    // Query masuk
    $query = "INSERT INTO kendaraan_masuk (no_plat, id_tarif, id_area, waktu_masuk, status) 
              VALUES ('$no_plat', '$id_tarif', '$id_area', '$waktu_msk', 'parkir')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Berhasil! Kendaraan $no_plat telah terdaftar.'); window.location='input_parkir.php';</script>";
    } else {
        echo "<script>alert('Gagal: Pastikan tabel kendaraan_masuk sudah dibuat.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Parkir - Sistem Tosca</title>
    <style>
        :root {
            --tosca: #008080;
            --tosca-light: #20b2aa;
            --bg: #f0f7f7;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            width: 90%;
            max-width: 400px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,128,128,0.15);
            border-top: 8px solid var(--tosca);
        }

        h2 {
            text-align: center;
            color: var(--tosca);
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: var(--tosca-light);
        }

        .btn {
            width: 100%;
            padding: 15px;
            background: var(--tosca);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn:hover {
            background: var(--tosca-light);
            box-shadow: 0 5px 15px rgba(0,128,128,0.3);
        }

        .info {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🅿️ PARKIR MASUK</h2>
    
    <form method="POST">
        <div class="form-group">
            <label>NOMOR PLAT</label>
            <input type="text" name="no_plat" placeholder="Contoh: D 1234 ABC" required>
        </div>

        <div class="form-group">
            <label>JENIS KENDARAAN</label>
            <select name="id_tarif" required>
                <option value="">-- Pilih Jenis --</option>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM tarif");
                if ($res) {
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<option value='".$row['id_tarif']."'>".ucwords($row['jenis_kendaraan'])." - Rp ".$row['tarif_perjam']."</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>AREA PARKIR</label>
            <select name="id_area" required>
                <option value="">-- Pilih Area --</option>
                <?php
                $res_area = mysqli_query($conn, "SELECT * FROM area_parkir");
                if ($res_area) {
                    while($row = mysqli_fetch_assoc($res_area)) {
                        echo "<option value='".$row['id_area']."'>".$row['nama_area']."</option>";
                    }
                }
                ?>
            </select>
        </div>

        <button type="submit" name="submit_masuk" class="btn">KONFIRMASI MASUK</button>
    </form>

    <div class="info">
        Sistem Parkir Digital &copy; <?php echo date('Y'); ?>
    </div>
</div>

</body>
</html>
