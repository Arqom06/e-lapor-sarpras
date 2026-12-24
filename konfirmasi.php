<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];
$q = mysqli_query($conn, "SELECT * FROM laporan WHERE id = '$id' AND user_id = '$user_id'");
$laporan = mysqli_fetch_assoc($q);

if (!$laporan) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Terkirim - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen pb-24 md:pb-10">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-2xl mx-auto px-4 pt-8">
        <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-10 text-center shadow-sm">
            <div class="w-16 h-16 bg-[#0D6E64] text-white rounded-full flex items-center justify-center mx-auto mb-5 text-2xl font-bold">
                ✓
            </div>

            <h1 class="text-xl md:text-2xl font-bold text-gray-900">Laporan Berhasil Dikirim</h1>
            <p class="text-sm text-gray-500 mt-2">Nomor laporan Anda:</p>

            <div class="inline-block mt-2 mb-6 px-6 py-2 rounded-full bg-teal-50 border border-teal-200 text-[#0D6E64] font-bold text-lg tracking-wide">
                <?= htmlspecialchars($laporan['kode_laporan']) ?>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-left grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm mb-6">
                <div>
                    <div class="text-xs text-gray-500">Aset</div>
                    <div class="font-semibold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['aset_nama']) ?> - <?= htmlspecialchars($laporan['ruangan']) ?></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Foto Terlampir</div>
                    <div class="font-semibold text-gray-900 mt-0.5">1 Foto Terlampir</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Kategori</div>
                    <div class="font-semibold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['kategori']) ?></div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Waktu Kirim</div>
                    <div class="font-semibold text-gray-900 mt-0.5"><?= date('d M Y, H:i', strtotime($laporan['created_at'])) ?></div>
                </div>
            </div>

            <p class="text-xs font-semibold text-gray-800 mb-3">Apa yang terjadi selanjutnya?</p>
            <div class="grid grid-cols-3 gap-2 text-[11px] text-gray-600 mb-8">
                <div class="flex flex-col items-center">
                    <span class="w-7 h-7 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold mb-1">1</span>
                    <span>Admin meninjau laporan</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="w-7 h-7 rounded-full border border-gray-400 text-gray-800 flex items-center justify-center font-bold mb-1">2</span>
                    <span>Status diperbarui di sistem</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="w-7 h-7 rounded-full border border-gray-400 text-gray-800 flex items-center justify-center font-bold mb-1">3</span>
                    <span>Anda diberi notifikasi</span>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-center gap-3">
                <a href="index.php" class="px-6 py-2.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 text-gray-800 text-sm font-semibold transition">
                    Kembali ke Beranda
                </a>
                <a href="diskusi.php?id=<?= $laporan['id'] ?>" class="px-6 py-2.5 rounded-lg bg-[#0D6E64] hover:bg-[#09534B] text-white text-sm font-semibold transition">
                    Lihat Ruang Diskusi
                </a>
            </div>
        </div>
    </main>
</body>
</html>