<?php
session_start();
include 'koneksi.php';

// --- 1. PROTEKSI HALAMAN ---
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}

// Ambil role dan username dari session
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'petugas'; 
$username_session = $_SESSION['username'];
$current_page = basename($_SERVER['PHP_SELF']);

// --- 2. LOGIKA TAMBAH USER (Hanya Admin) ---
if (isset($_POST['tambah_user']) && $role == 'admin') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_baru = $_POST['role_baru'];

    $query = "INSERT INTO tb_user (username, password, nama_lengkap, role) VALUES ('$username', '$password', '$nama_lengkap', '$role_baru')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('User berhasil ditambahkan!'); window.location='user.php';</script>";
    }
}

// --- 3. LOGIKA HAPUS USER (Hanya Admin) ---
if (isset($_GET['hapus']) && $role == 'admin') {
    $id = $_GET['hapus'];
    // Ambil data dulu untuk cek username
    $cek = mysqli_query($koneksi, "SELECT username FROM tb_user WHERE id_user = '$id'");
    $data_cek = mysqli_fetch_assoc($cek);

    if ($data_cek['username'] != $username_session) {
        mysqli_query($koneksi, "DELETE FROM tb_user WHERE id_user = '$id'");
        header("Location: user.php?pesan=hapus_sukses");
    } else {
        echo "<script>alert('Gak boleh hapus akun sendiri, Bub!'); window.location='user.php';</script>";
    }
    exit;
}

// --- 4. AMBIL SEMUA DATA USER ---
$users = mysqli_query($koneksi, "SELECT * FROM tb_user ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir Modern - Manajemen User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-nav { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900">

    <nav class="glass-nav sticky top-0 z-50 border-b border-slate-200/60">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                <a href="index.php" class="flex items-center gap-3 group">
                    <div class="bg-teal-600 text-white p-2.5 rounded-2xl shadow-lg shadow-teal-200 group-hover:rotate-12 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xl font-bold tracking-tight text-slate-800">Sistem Parkir</span>
                        <span class="block text-[10px] font-bold uppercase tracking-[0.2em] text-teal-600 leading-tight">Smart Dashboard</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-1 bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/50">
                    <a href="index.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Beranda</a>
                    
                    <?php if ($role == 'admin'): ?>
                        <a href="tarif.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Tarif</a>
                        <a href="area_parkir.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Area Parkir</a>
                        <a href="transaksi.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Tambah Kendaraan</a>
                        <a href="user.php" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-white text-teal-600 shadow-sm ring-1 ring-slate-200 transition">User</a>
                        <a href="log_aktivitas.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Log Aktivitas</a>
                    
                    <?php elseif ($role == 'petugas'): ?>
                        <a href="transaksi.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Transaksi</a>
                        <a href="tarif.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Tarif</a>
                        <a href="user.php" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-white text-teal-600 shadow-sm ring-1 ring-slate-200 transition">Cek User</a>

                    <?php elseif ($role == 'owner'): ?>
                        <a href="laporan.php" class="px-5 py-2.5 rounded-xl text-sm font-semibold hover:text-teal-600 transition">Laporan</a>
                        <a href="user.php" class="px-5 py-2.5 rounded-xl text-sm font-bold bg-white text-teal-600 shadow-sm ring-1 ring-slate-200 transition">User</a>
                    <?php endif; ?>
                </div>

                <div class="flex items-center gap-4 border-l border-slate-200 pl-4 ml-2">
                    <div class="hidden md:block text-right">
                        <p class="text-sm font-bold text-slate-800 leading-none mb-1"><?= $username_session ?></p>
                        <span class="inline-block px-2 py-0.5 bg-teal-50 text-teal-600 text-[10px] font-black uppercase rounded-md border border-teal-100"><?= $role ?></span>
                    </div>
                    <a href="logout.php" onclick="return confirm('Yakin ingin logout, Bub?')" class="bg-rose-50 text-rose-600 p-3 rounded-2xl hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <?php if ($role == 'admin'): ?>
            <div class="lg:col-span-4">
                <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-white">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-1.5 h-10 bg-teal-600 rounded-full"></div>
                        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Tambah User</h2>
                    </div>
                    
                    <form method="POST" class="space-y-6">
                        <div class="group">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Username</label>
                            <input type="text" name="username" required placeholder="Contoh: bub_parkir" 
                                   class="w-full bg-slate-50 border-none p-4 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-teal-500 outline-none transition-all">
                        </div>
                        <div class="group">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" required placeholder="Nama Lengkap User" 
                                   class="w-full bg-slate-50 border-none p-4 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-teal-500 outline-none transition-all">
                        </div>
                        <div class="group">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Akses Level</label>
                            <select name="role_baru" class="w-full bg-slate-50 border-none p-4 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-teal-500 outline-none transition-all cursor-pointer">
                                <option value="admin">Administrator</option>
                                <option value="petugas">Petugas Lapangan</option>
                                <option value="owner">Owner (Laporan Only)</option>
                            </select>
                        </div>
                        <div class="group">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1 mb-2 block">Password</label>
                            <input type="password" name="password" required placeholder="••••••••" 
                                   class="w-full bg-slate-50 border-none p-4 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-teal-500 outline-none transition-all">
                        </div>
                        <button type="submit" name="tambah_user" class="w-full bg-slate-900 text-white font-bold py-5 rounded-[1.5rem] hover:bg-teal-600 hover:shadow-xl hover:shadow-teal-100 transition-all duration-300 transform active:scale-95">
                            Daftarkan User Baru
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <div class="<?php echo ($role == 'admin') ? 'lg:col-span-8' : 'lg:col-span-12'; ?>">
                <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-white overflow-hidden">
                    <div class="p-10 border-b border-slate-50 flex justify-between items-center bg-white">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Manajemen Akun</h2>
                            <p class="text-sm text-slate-400 mt-1 font-medium italic">Daftar semua pengguna yang terdaftar di sistem Bub.</p>
                        </div>
                        <span class="bg-teal-50 text-teal-600 px-5 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest border border-teal-100">
                            Active: <?= $role ?> Mode
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-[11px] uppercase tracking-[0.15em] text-slate-400 border-b border-slate-50">
                                    <th class="px-10 py-6">Informasi Akun</th>
                                    <th class="px-10 py-6">Akses</th>
                                    <th class="px-10 py-6 text-center">Status / Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php while($row = mysqli_fetch_assoc($users)): ?>
                                <tr class="group hover:bg-slate-50/50 transition-all">
                                    <td class="px-10 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-lg ring-1 ring-teal-100 group-hover:scale-110 transition-transform">
                                                <?= strtoupper(substr($row['username'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-700">@<?= $row['username'] ?></p>
                                                <p class="text-xs text-slate-400 font-medium"><?= $row['nama_lengkap'] ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-10 py-6">
                                        <?php 
                                            $color = ($row['role'] == 'admin') ? 'indigo' : (($row['role'] == 'owner') ? 'orange' : 'teal');
                                        ?>
                                        <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter bg-<?= $color ?>-50 text-<?= $color ?>-600 border border-<?= $color ?>-100">
                                            <?= $row['role'] ?>
                                        </span>
                                    </td>
                                    <td class="px-10 py-6 text-center">
                                        <?php if($role == 'admin' && $row['username'] != $username_session): ?>
                                            <a href="user.php?hapus=<?= $row['id_user'] ?>" 
                                               onclick="return confirm('Hapus user @<?= $row['username'] ?>, Bub?')" 
                                               class="opacity-0 group-hover:opacity-100 bg-rose-50 text-rose-600 px-5 py-2.5 rounded-xl text-[10px] font-black hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                               HAPUS DATA
                                            </a>
                                        <?php elseif($row['username'] == $username_session): ?>
                                            <span class="inline-flex items-center gap-2 text-[10px] font-black text-teal-500 uppercase tracking-widest">
                                                <span class="flex h-2 w-2 relative">
                                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                                                </span>
                                                Akun Anda
                                            </span>
                                        <?php else: ?>
                                            <span class="text-slate-300 text-xs font-medium">Read Only</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>