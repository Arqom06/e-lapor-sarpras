<?php
session_start();
require '../config/koneksi.php';

if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    if (!str_ends_with($email, '@sttcipasung.ac.id')) {
        $error = "Wajib menggunakan domain @sttcipasung.ac.id";
    } else {
        $q = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' AND role = 'admin'");
        $admin = mysqli_fetch_assoc($q);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['nama']    = $admin['nama_lengkap'];
            $_SESSION['role']    = 'admin';
            header("Location: index.php");
            exit;
        } else {
            $error = "Email admin atau kata sandi salah.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm">
        <div class="flex flex-col items-center text-center mb-6">
            <img src="../assets/logo.png" alt="Logo STT Cipasung" class="w-24 h-24 object-contain mb-3" onerror="this.style.display='none'">
            <h1 class="text-xl font-bold text-gray-900">E-Lapor Sarpras</h1>
            <p class="text-xs text-gray-500 mt-1">Masuk menggunakan akun kampus (@sttcipasung.ac.id)</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Email Kampus</label>
                <input type="email" name="email" required placeholder="admin@sttcipasung.ac.id"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D6E64]">
                <p class="text-[11px] text-gray-500 mt-1">Wajib menggunakan domain @sttcipasung.ac.id</p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required placeholder="Masukkan kata sandi"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D6E64]">
            </div>

            <button type="submit"
                class="w-full bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-2.5 rounded-lg text-sm transition mt-2">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>