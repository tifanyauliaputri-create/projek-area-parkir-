<?php
// 1. KONEKSI DATABASE
$host = "127.0.0.1"; 
$user = "root";
$pass = "root";      
$db   = "parkir";
$port = 3306;        

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// 2. AMBIL ID DARI URL
$id_transaksi = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id_transaksi)) {
    die("Error: Tidak ada ID yang diterima.");
}

// 3. QUERY AMBIL DATA
// Sesuai database kamu: Tabel = tb_tansaksi, Kolom = id_transaksi
$sql = "SELECT * FROM tb_tansaksi WHERE id_transaksi = '$id_transaksi'";
$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal Query! Pesan Error: " . mysqli_error($conn));
}

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data tidak ditemukan di database untuk ID: " . $id_transaksi);
}

// 4. AMBIL NAMA JENIS KENDARAAN
$id_tarif = $data['id_tarif'];
$query_tarif = mysqli_query($conn, "SELECT jenis_kendaraan FROM tb_tarif WHERE id_tarif = '$id_tarif'");
$data_tarif = mysqli_fetch_assoc($query_tarif);
$jenis_nama = ($data_tarif) ? strtoupper($data_tarif['jenis_kendaraan']) : "KENDARAAN";

// 5. AMBIL NAMA AREA DARI DATABASE
$id_area_data = $data['id_area'];
$query_area = mysqli_query($conn, "SELECT nama_area FROM tb_area_parkir WHERE id_area = '$id_area_data'");
$data_area = mysqli_fetch_assoc($query_area);
$lokasi = ($data_area) ? $data_area['nama_area'] : "Area Umum";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk #<?php echo $id_transaksi; ?></title>
    <style>
        @page { size: auto; margin: 0mm; }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 70mm;
            margin: 0 auto;
            padding: 10px;
            font-size: 12px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        .footer { margin-top: 15px; font-size: 10px; }
        @media print { .no-print { display: none; } }
        .btn-kembali {
            display: block; width: 100%; padding: 10px;
            background: #008080; color: white; text-align: center;
            text-decoration: none; margin-top: 20px; border-radius: 5px;
        }
    </style>
</head>

<body onload="window.print();">

    <div class="text-center">
        <strong>PARKIR DIGITAL</strong><br>
        MALL BANDUNG RAYA
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td>Nota: #<?php echo $data['id_transaksi']; ?></td>
            <td class="text-right"><?php echo date('d/m/Y', strtotime($data['waktu_masuk'])); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td>Masuk</td>
            <td class="text-right"><?php echo date('H:i', strtotime($data['waktu_masuk'])); ?></td>
        </tr>
        <tr>
            <td>Jenis</td>
            <td class="text-right"><?php echo $jenis_nama; ?></td>
        </tr>
        <tr>
            <td>Lokasi</td>
            <td class="text-right"><?php echo $lokasi; ?></td>
        </tr>
        <tr>
            <td>Durasi</td>
            <td class="text-right"><?php echo $data['durasi_jam']; ?> Jam</td>
        </tr>
    </table>

    <div class="line"></div>

    <table style="font-weight: bold; font-size: 14px;">
        <tr>
            <td>TOTAL</td>
            <td class="text-right">Rp <?php echo number_format($data['biaya_total'], 0, ',', '.'); ?></td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center footer">
        Terima Kasih Atas Kunjungan Anda
    </div>

    <div class="no-print">
        <a href="index.php" class="btn-kembali">Kembali ke Transaksi</a>
    </div>

</body>
</html>
