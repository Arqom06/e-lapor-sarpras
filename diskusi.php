<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

// Jika dibuka dari menu Diskusi tanpa ?id=, ambil laporan terbaru milik user
if ($id === 0) {
    $q_first = mysqli_query($conn, "SELECT id FROM laporan WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT 1");
    $row_first = mysqli_fetch_assoc($q_first);
    $id = $row_first['id'] ?? 0;
}

$laporan = null;
if ($id > 0) {
    $q_lap = mysqli_query($conn, "SELECT * FROM laporan WHERE id = '$id' AND user_id = '$user_id'");
    $laporan = mysqli_fetch_assoc($q_lap);
}

// Kirim pesan diskusi baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $laporan && isset($_POST['pesan'])) {
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan']));
    if ($pesan !== '') {
        mysqli_query($conn, "INSERT INTO diskusi (laporan_id, user_id, pesan) VALUES ('$id', '$user_id', '$pesan')");
        header("Location: diskusi.php?id=$id");
        exit;
    }
}

$q_pesan = $laporan ? mysqli_query($conn, "SELECT d.*, u.nama_lengkap, u.role FROM diskusi d JOIN users u ON d.user_id = u.id WHERE d.laporan_id = '$id' ORDER BY d.created_at ASC") : false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang Diskusi - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-24 md:pb-10">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6">
        <?php if (!$laporan): ?>
            <div class="border border-gray-300 rounded-xl p-10 text-center">
                <p class="text-sm text-gray-500">Belum ada laporan untuk didiskusikan.</p>
                <a href="buat_laporan.php" class="inline-block mt-3 text-sm font-semibold text-[#0D6E64] hover:underline">+ Buat Laporan Baru</a>
            </div>
        <?php else: ?>
            <div class="mb-5">
                <span class="inline-block bg-[#0D6E64] text-white text-xs font-bold px-4 py-1.5 rounded-full">
                    <?= htmlspecialchars($laporan['kode_laporan']) ?>
                </span>
                <p class="text-sm text-gray-700 mt-2 font-medium"><?= htmlspecialchars($laporan['aset_nama']) ?> - <?= htmlspecialchars($laporan['kategori']) ?></p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- Kolom Kiri: Data Aset & Status -->
                <div class="space-y-4">
                    <div class="bg-blue-50/50 border border-blue-100 rounded-xl p-5 text-xs space-y-2">
                        <h2 class="text-sm font-bold text-gray-900 mb-2">Data Aset</h2>
                        <div>Kode aset: <span class="font-bold text-gray-900"><?= htmlspecialchars($laporan['aset_kode'] ?: '-') ?></span></div>
                        <div>Lokasi: <span class="font-bold text-gray-900"><?= htmlspecialchars($laporan['ruangan']) ?>, <?= htmlspecialchars($laporan['gedung']) ?></span></div>
                        <div>Kategori: <span class="font-bold text-gray-900"><?= htmlspecialchars($laporan['kategori']) ?></span></div>
                    </div>

                    <div class="border border-gray-300 rounded-xl p-5">
                        <h2 class="text-sm font-bold text-gray-900 mb-3">Status Laporan</h2>
                        <div class="space-y-2.5 text-xs">
                            <?php foreach (['Menunggu Verifikasi', 'Diproses', 'Ditolak', 'Selesai'] as $st): ?>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-3 h-3 rounded-full <?= $laporan['status'] === $st ? 'bg-[#0D6E64]' : 'bg-gray-300' ?>"></span>
                                    <span class="<?= $laporan['status'] === $st ? 'font-bold text-[#0D6E64]' : 'text-gray-500' ?>"><?= $st ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="detail_laporan.php?id=<?= $laporan['id'] ?>" class="block text-center mt-5 bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-2.5 rounded-lg text-xs transition">
                            Lihat Detail Laporan
                        </a>
                    </div>
                </div>

                <!-- Kolom Kanan: Ruang Chat Diskusi -->
                <div class="lg:col-span-2 border border-gray-300 rounded-xl flex flex-col min-h-[420px]">
                    <div class="px-5 py-3.5 border-b border-gray-300 font-bold text-sm text-gray-900">
                        Diskusi Laporan
                    </div>

                    <div class="flex-1 p-5 space-y-4 overflow-y-auto max-h-[420px]">
                        <?php if (mysqli_num_rows($q_pesan) === 0): ?>
                            <p class="text-xs text-gray-400 text-center py-8">Belum ada pesan. Tulis pesan pertama kamu di bawah.</p>
                        <?php endif; ?>

                        <?php while ($msg = mysqli_fetch_assoc($q_pesan)): ?>
                            <?php $is_me = $msg['user_id'] == $user_id; ?>
                            <div class="flex <?= $is_me ? 'justify-end' : 'justify-start' ?>">
                                <div class="max-w-[80%] rounded-xl px-4 py-3 text-xs leading-relaxed <?= $is_me ? 'bg-blue-800 text-white' : 'bg-gray-100 border border-gray-300 text-gray-800' ?>">
                                    <div class="text-[10px] opacity-80 mb-1">
                                        <?= $is_me ? 'Mahasiswa (Anda)' : 'Admin Sarpras' ?> · <?= date('d M, H:i', strtotime($msg['created_at'])) ?>
                                    </div>
                                    <?= nl2br(htmlspecialchars($msg['pesan'])) ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <form method="POST" class="p-4 border-t border-gray-300 flex gap-2.5">
                        <input type="text" name="pesan" required placeholder="Tulis pesan untuk Admin Sarpras..."
                               class="flex-1 border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                        <button type="submit" class="bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                            Kirim
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>