<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = "";
$err = "";

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Update Kata Sandi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_password'])) {
    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];

    $q_u = mysqli_query($conn, "SELECT password FROM users WHERE id = '$user_id'");
    $u = mysqli_fetch_assoc($q_u);

    if (password_verify($lama, $u['password'])) {
        $hash = password_hash($baru, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password = '$hash' WHERE id = '$user_id'");
        $msg = "Kata sandi berhasil diperbarui.";
    } else {
        $err = "Kata sandi lama tidak sesuai.";
    }
}

$q_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($q_user);
$angkatan_only = explode('/', $user['angkatan_kelas'])[0] ?? $user['angkatan_kelas'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Profil - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-24 md:pb-12">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <?php if ($msg): ?>
            <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm"><?= $msg ?></div>
        <?php endif; ?>
        <?php if ($err): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm"><?= $err ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Kartu Kiri: Ringkasan Akun -->
            <div class="border border-gray-300 rounded-xl p-6 text-center">
                <div class="w-24 h-24 rounded-full border-2 border-gray-300 bg-gray-100 mx-auto flex items-center justify-center text-2xl font-bold text-[#0D6E64]">
                    <?= strtoupper(substr($user['nama_lengkap'], 0, 2)) ?>
                </div>
                <h1 class="text-lg font-bold text-gray-900 mt-4"><?= htmlspecialchars($user['nama_lengkap']) ?></h1>

                <div class="border-t border-gray-200 mt-5 pt-4 space-y-2.5 text-xs text-left">
                    <div class="flex justify-between"><span class="text-gray-500">Peran</span><span class="font-bold text-gray-900">Mahasiswa</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Angkatan</span><span class="font-bold text-gray-900"><?= htmlspecialchars(trim($angkatan_only)) ?></span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Program Studi</span><span class="font-bold text-gray-900"><?= htmlspecialchars($user['program_studi']) ?></span></div>
                    <div class="flex justify-between gap-2"><span class="text-gray-500">Email Kampus</span><span class="font-bold text-gray-900 truncate"><?= htmlspecialchars($user['email']) ?></span></div>
                </div>

                <a href="profil.php?logout=1" class="block mt-6 w-full border border-red-400 text-red-600 hover:bg-red-50 font-semibold py-2.5 rounded-lg text-sm transition">
                    Keluar
                </a>
            </div>

            <!-- Kolom Kanan: Data Pribadi + Kata Sandi + Notifikasi -->
            <div class="lg:col-span-2 space-y-5">
                <div class="border border-gray-300 rounded-xl p-6">
                    <h2 class="text-sm font-bold text-gray-900 mb-4">Data Pribadi</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Nama Lengkap</label>
                            <input type="text" readonly value="<?= htmlspecialchars($user['nama_lengkap']) ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Nomor Induk Mahasiswa (NIM)</label>
                            <input type="text" readonly value="<?= htmlspecialchars($user['nim']) ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Angkatan / Kelas</label>
                            <input type="text" readonly value="<?= htmlspecialchars($user['angkatan_kelas']) ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-white text-gray-800">
                        </div>
                    </div>
                </div>

                <div class="border border-gray-300 rounded-xl p-6">
                    <h2 class="text-sm font-bold text-gray-900 mb-4">Kata Sandi</h2>
                    <form method="POST" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Kata Sandi Lama</label>
                                <input type="password" name="password_lama" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Kata Sandi Baru</label>
                                <input type="password" name="password_baru" required minlength="6" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                            </div>
                        </div>
                        <button type="submit" name="ubah_password" class="bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                            Simpan Kata Sandi
                        </button>
                    </form>
                </div>

                <div class="border border-gray-300 rounded-xl p-6">
                    <h2 class="text-sm font-bold text-gray-900 mb-3">Notifikasi</h2>
                    <div class="space-y-2.5 text-xs text-gray-700">
                        <label class="flex items-center gap-2.5"><input type="checkbox" checked class="accent-[#0D6E64]"> Saat status laporan saya berubah</label>
                        <label class="flex items-center gap-2.5"><input type="checkbox" checked class="accent-[#0D6E64]"> Saat ada pesan baru di ruang diskusi</label>
                        <label class="flex items-center gap-2.5"><input type="checkbox" class="accent-[#0D6E64]"> Pengingat jadwal maintenance sarpras</label>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>