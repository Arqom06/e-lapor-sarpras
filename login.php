<?php
session_start();
require 'config/koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE nim = '$nim' AND email = '$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "NIM, Email Kampus, atau Kata Sandi salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col items-center text-center mb-6">
            <img src="assets/logo.png" alt="Logo STT Cipasung" class="w-16 h-16 object-contain mb-3" onerror="this.style.display='none'">
            <h1 class="text-xl font-bold text-gray-900">E-Lapor Sarpras</h1>
            <p class="text-xs text-gray-500 mt-1">Masuk menggunakan akun kampus (@sttcipasung.ac.id)</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                <input type="text" name="nim" required placeholder="Masukkan NIM"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Kampus</label>
                <input type="email" name="email" required placeholder="nama@sttcipasung.ac.id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                <p class="text-[11px] text-gray-500 mt-1">Wajib menggunakan domain @sttcipasung.ac.id</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Masukkan kata sandi"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
            </div>

            <button type="submit"
                class="w-full bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-xs text-gray-600 mt-5">
            Belum punya akun? <a href="register.php" class="text-[#0D6E64] font-semibold hover:underline">Daftar Sekarang</a>
        </p>
    </div>
</body>
</html>