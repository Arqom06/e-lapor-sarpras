<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$admin_id = $_SESSION['user_id'];
$notif = "";

// Tindakan 1: Masukkan ke Antrean Perbaikan (Diproses)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proses_laporan'])) {
    mysqli_query($conn, "UPDATE laporan SET status = 'Diproses', alasan_ditolak = NULL WHERE id = '$id'");
    $notif = "Laporan berhasil dimasukkan ke antrean perbaikan (Diproses).";
}

// Tindakan 2: Tolak Laporan Tidak Valid
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tolak_laporan'])) {
    $alasan = mysqli_real_escape_string($conn, trim($_POST['alasan_ditolak'] ?? ''));
    if ($alasan === '') {
        $alasan = 'Laporan belum memenuhi kriteria verifikasi.';
    }
    mysqli_query($conn, "UPDATE laporan SET status = 'Ditolak', alasan_ditolak = '$alasan' WHERE id = '$id'");
    $notif = "Laporan telah ditolak beserta alasannya.";
}

// Tindakan 3: Kirim Balasan Diskusi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pesan'])) {
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan']));
    if ($pesan !== '') {
        mysqli_query($conn, "INSERT INTO diskusi (laporan_id, user_id, pesan) VALUES ('$id', '$admin_id', '$pesan')");
        header("Location: detail.php?id=$id#diskusi");
        exit;
    }
}

$q = mysqli_query($conn, "SELECT l.*, u.nama_lengkap, u.nim FROM laporan l JOIN users u ON l.user_id = u.id WHERE l.id = '$id'");
$laporan = mysqli_fetch_assoc($q);

if (!$laporan) {
    header("Location: verifikasi.php");
    exit;
}

$q_pesan = mysqli_query($conn, "SELECT d.*, u.nama_lengkap, u.role FROM diskusi d JOIN users u ON d.user_id = u.id WHERE d.laporan_id = '$id' ORDER BY d.created_at ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Verifikasi - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-12">
    <?php include 'navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6">
        <a href="verifikasi.php" class="text-xs font-semibold text-gray-700 hover:text-[#0D6E64]">‹ Kembali ke Verifikasi</a>

        <div class="flex items-center justify-between mt-3 mb-5">
            <div class="flex items-center gap-3">
                <span class="px-4 py-1 rounded-full text-xs font-semibold border border-gray-400 bg-white text-gray-900">
                    <?= htmlspecialchars($laporan['status']) ?>
                </span>
                <h1 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($laporan['kode_laporan']) ?></h1>
            </div>
            <span class="text-xs text-gray-500"><?= date('j M Y, H:i', strtotime($laporan['created_at'])) ?></span>
        </div>

        <?php if ($notif): ?>
            <div class="mb-5 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium"><?= $notif ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <!-- Kiri: Foto Bukti & Info -->
            <div class="space-y-4">
                <div class="border border-gray-300 rounded-xl overflow-hidden bg-gray-100">
                    <img src="../uploads/<?= htmlspecialchars($laporan['foto_bukti']) ?>" alt="Foto Bukti" class="w-full h-64 md:h-72 object-cover">
                </div>

                <div class="border border-gray-300 rounded-xl p-5 space-y-4 text-sm">
                    <div class="grid grid-cols-2 gap-4 pb-3 border-b border-gray-200">
                        <div>
                            <div class="text-xs text-gray-500">Pelapor</div>
                            <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['nama_lengkap']) ?> (NIM <?= htmlspecialchars($laporan['nim']) ?>)</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Aset</div>
                            <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['aset_nama']) ?></div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 pb-3 border-b border-gray-200">
                        <div>
                            <div class="text-xs text-gray-500">Lokasi</div>
                            <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['gedung']) ?>, <?= htmlspecialchars($laporan['ruangan']) ?></div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Kategori</div>
                            <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['kategori']) ?></div>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Deskripsi kerusakan</div>
                        <p class="text-gray-800 text-xs leading-relaxed"><?= nl2br(htmlspecialchars($laporan['deskripsi'])) ?></p>
                    </div>
                </div>
            </div>

            <!-- Kanan: Tindakan Admin -->
            <div class="border border-gray-300 rounded-xl p-5 md:p-6 space-y-5">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Tindakan Admin</h2>
                    <p class="text-xs text-gray-500 mt-1 mb-4">Pastikan foto dan keterangan sudah sesuai sebelum laporan diproses.</p>

                    <form method="POST">
                        <button type="submit" name="proses_laporan"
                                class="w-full bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-3 rounded-lg text-sm transition">
                            Masukkan ke Antrean Perbaikan
                        </button>
                    </form>
                </div>

                <div class="border-t border-gray-200 pt-5">
                    <h3 class="text-sm font-bold text-gray-900 mb-2">Tolak Laporan Tidak Valid</h3>
                    <form method="POST" class="space-y-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Alasan penolakan</label>
                            <textarea name="alasan_ditolak" rows="4" required placeholder="Tuliskan alasan penolakan..."
                                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"><?= htmlspecialchars($laporan['alasan_ditolak'] ?? '') ?></textarea>
                            <p class="text-[11px] text-gray-500 mt-1">Alasan ini akan terlihat oleh mahasiswa di halaman detail laporan.</p>
                        </div>
                        <button type="submit" name="tolak_laporan"
                                class="w-full border border-gray-800 bg-white hover:bg-gray-50 text-gray-900 font-semibold py-2.5 rounded-lg text-sm transition">
                            Tolak Laporan
                        </button>
                    </form>
                </div>

                <div class="border-t border-gray-200 pt-4 text-xs text-gray-600 space-y-1">
                    <div class="font-semibold text-gray-900 mb-1">Riwayat tindakan</div>
                    <div><?= date('j M Y, H:i', strtotime($laporan['created_at'])) ?> · Laporan dikirim oleh mahasiswa</div>
                    <?php if ($laporan['updated_at'] !== $laporan['created_at']): ?>
                        <div><?= date('j M Y, H:i', strtotime($laporan['updated_at'])) ?> · Status terakhir: <?= htmlspecialchars($laporan['status']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Ruang Diskusi -->
        <div id="diskusi" class="mt-8 border border-gray-300 rounded-xl flex flex-col">
            <div class="px-5 py-3.5 border-b border-gray-300 font-bold text-sm text-gray-900">
                Ruang Diskusi dengan Mahasiswa
            </div>
            <div class="p-5 space-y-3 max-h-80 overflow-y-auto">
                <?php if (mysqli_num_rows($q_pesan) === 0): ?>
                    <p class="text-xs text-gray-400 text-center py-6">Belum ada pesan diskusi pada laporan ini.</p>
                <?php endif; ?>
                <?php while ($msg = mysqli_fetch_assoc($q_pesan)): ?>
                    <?php $is_admin = $msg['role'] === 'admin'; ?>
                    <div class="flex <?= $is_admin ? 'justify-end' : 'justify-start' ?>">
                        <div class="max-w-[80%] rounded-xl px-4 py-2.5 text-xs <?= $is_admin ? 'bg-[#0D6E64] text-white' : 'bg-gray-100 border border-gray-300 text-gray-800' ?>">
                            <div class="text-[10px] opacity-80 mb-0.5">
                                <?= $is_admin ? 'Admin Sarpras' : htmlspecialchars($msg['nama_lengkap']) ?> · <?= date('d M, H:i', strtotime($msg['created_at'])) ?>
                            </div>
                            <?= nl2br(htmlspecialchars($msg['pesan'])) ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <form method="POST" class="p-4 border-t border-gray-300 flex gap-2.5">
                <input type="text" name="pesan" required placeholder="Tulis balasan untuk mahasiswa..."
                       class="flex-1 border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D6E64]">
                <button type="submit" class="bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                    Kirim
                </button>
            </form>
        </div>
    </main>
</body>
</html>