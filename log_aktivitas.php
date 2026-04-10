
<?php
// 1. KONFIGURASI KONEKSI
$host = "127.0.0.1"; 
$user = "root";
$pass = "root"; // Kosongkan ("") jika di XAMPP Windows
$db   = "parkir";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal. Pastikan MySQL sudah RUNNING.");
}

// 2. LOGIKA HAPUS SEMUA LOG (Opsional)
if (isset($_GET['clear'])) {
    mysqli_query($conn, "DELETE FROM log_aktivitas");
    header("Location: log_aktivitas.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - Sistem Parkir</title>
    <style>
        :root {
            --tosca-dark: #006666;
            --tosca-main: #008080;
            --tosca-light: #4db2b2;
            --bg: #f0fafa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 128, 128, 0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid var(--tosca-light);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            color: var(--tosca-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-clear {
            background-color: #ff4d4d;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-clear:hover {
            background-color: #cc0000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: var(--tosca-main);
            color: white;
            padding: 15px;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f9ffff;
        }

        .badge-user {
            background: var(--tosca-light);
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 12px;
        }

        .time {
            color: #888;
            font-style: italic;
            font-size: 12px;
        }

        .activity-text {
            font-weight: 500;
            color: #444;
        }

        /* Responsive */
        @media (max-width: 600px) {
            th:nth-child(1), td:nth-child(1) { display: none; }
            .container { padding: 15px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📜 Log Aktivitas Sistem</h2>
        <a href="log_aktivitas.php?clear=true" class="btn-clear" onclick="return confirm('Hapus semua riwayat aktivitas?')">Bersihkan Log</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query mengambil data log, diurutkan dari yang terbaru (DESC)
            $query = "SELECT * FROM log_aktivitas ORDER BY id_log DESC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['id_log'] . "</td>";
                    echo "<td><span class='badge-user'>Admin #" . $row['id_user'] . "</span></td>";
                    echo "<td class='activity-text'>" . $row['aktivitas'] . "</td>";
                    echo "<td class='time'>" . date('d M Y, H:i', strtotime($row['waktu_aktivitas'])) . " WIB</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center; padding:30px; color:#aaa;'>Belum ada rekaman aktivitas.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
