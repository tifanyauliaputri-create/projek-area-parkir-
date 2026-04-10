<?php 
session_start();
include 'koneksi.php';

// --- PERBAIKAN 1: Jika sudah login, langsung lempar ke menu.php ---
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    header("location:menu.php"); 
    exit();
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user = mysqli_real_escape_string($koneksi, $_POST['username']);
    $pass = $_POST['password'];
    $role = $_POST['role'];

    // Cari user berdasarkan username dan role
    $query = mysqli_query($koneksi, "SELECT * FROM tb_user WHERE username='$user' AND role='$role'");
    
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);

        // Cek password (menggunakan password_verify lebih disarankan)
        if($pass == $data['password'] || password_verify($pass, $data['password'])){ 
            $_SESSION['id_user']  = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama']     = $data['nama_lengkap'];
            $_SESSION['role']     = $data['role'];
            $_SESSION['status']   = "login";
            
            // --- PERBAIKAN 2: Setelah login berhasil, lempar ke menu.php ---
            header("location:menu.php"); 
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "User tidak ditemukan untuk role ini!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border-t-4 border-teal-600">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Sistem Parkir</h1>
            <p class="text-gray-500 text-sm">Silahkan masuk ke akun Anda</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center border border-red-400">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Login Sebagai:</label>
                <select name="role" required class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 outline-none">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Username</label>
                <input type="text" name="username" required placeholder="Masukkan username" class="w-full p-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full p-3 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-teal-500">
            </div>
            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 rounded-lg shadow-lg transition duration-200">
                LOG IN
            </button>
        </form>
    </div>
</body>
</html>
