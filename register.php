<?php
session_start();
require 'config/koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $nim = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $angkatan = mysqli_real_escape_string($conn, trim($_POST['angkatan_kelas']));
    $password = $_POST['password'];

    if (!str_ends_with($email, '@sttcipasung.ac.id')) {
        $error = "Harus menggunakan email @sttcipasung.ac.id";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE nim = '$nim' OR email = '$email'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "NIM atau Email Kampus sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = mysqli_query($conn, "INSERT INTO users (nama_lengkap, nim, email, angkatan_kelas, password) 
                                           VALUES ('$nama', '$nim', '$email', '$angkatan', '$hash')");
            if ($simpan) {
                $success = "Registrasi berhasil! Silakan masuk menggunakan akun Anda.";
            } else {
                $error = "Terjadi kesalahan: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-gray-300 rounded-xl p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col items-center text-center mb-6">
            <img src="assets/logo.png" alt="Logo STT Cipasung" class="w-16 h-16 object-contain mb-3" onerror="this.style.display='none'">
            <h1 class="text-xl font-bold text-gray-900">E-Lapor Sarpras</h1>
            <p class="text-xs text-gray-500 mt-1">Daftar dengan akun kampus mahasiswa</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                <?= $success ?> <a href="login.php" class="font-semibold underline">Masuk di sini</a>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required placeholder="Nama lengkap Anda"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                <input type="text" name="nim" required placeholder="Contoh: 24010012"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Kampus</label>
                <input type="email" name="email" required placeholder="nama@sttcipasung.ac.id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                <p class="text-[11px] text-gray-500 mt-1">Harus menggunakan email @sttcipasung.ac.id</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Angkatan / Kelas</label>
                <input type="text" name="angkatan_kelas" required placeholder="Contoh: 2024 / IF-A"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buat Kata Sandi</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
            </div>

            <button type="submit"
                class="w-full bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-xs text-gray-600 mt-5">
            Sudah punya akun? <a href="login.php" class="text-[#0D6E64] font-semibold hover:underline">Masuk</a>
        </p>
    </div>
</body>
</html>