<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Proses konfirmasi laporan selesai oleh mahasiswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['konfirmasi_selesai'])) {
    mysqli_query($conn, "UPDATE laporan SET status = 'Selesai' WHERE id = '$id' AND user_id = '$user_id' AND status != 'Ditolak'");
    header("Location: detail_laporan.php?id=$id");
    exit;
}

$q = mysqli_query($conn, "SELECT * FROM laporan WHERE id = '$id' AND user_id = '$user_id'");
$laporan = mysqli_fetch_assoc($q);

if (!$laporan) {
    header("Location: riwayat.php");
    exit;
}

$status = $laporan['status'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-24 md:pb-12">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6">
        <a href="riwayat.php" class="text-xs font-semibold text-gray-700 hover:text-[#0D6E64]">‹ Kembali ke Riwayat</a>

        <div class="flex items-center justify-between mt-3 mb-5">
            <div class="flex items-center gap-3">
                <?php
                $badge = match ($status) {
                    'Menunggu Verifikasi' => 'bg-[#FEF3C7] text-[#78350F] border border-[#FDE68A]',
                    'Diproses'            => 'bg-[#DBEAFE] text-gray-900 border border-gray-800',
                    'Selesai'             => 'bg-[#0D6E64] text-white',
                    'Ditolak'             => 'bg-red-50 text-red-700 border border-red-300',
                    default               => 'bg-gray-100 text-gray-700',
                };
                ?>
                <span class="px-4 py-1 rounded-full text-xs font-semibold <?= $badge ?>"><?= htmlspecialchars($status) ?></span>
                <h1 class="text-xl font-bold text-gray-900"><?= htmlspecialchars($laporan['kode_laporan']) ?></h1>
            </div>
            <span class="text-xs text-gray-500"><?= date('d M Y', strtotime($laporan['created_at'])) ?></span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <!-- Kolom Kiri: Foto + Info Laporan -->
            <div class="space-y-4">
                <div class="border border-gray-300 rounded-xl overflow-hidden bg-gray-100">
                    <img src="uploads/<?= htmlspecialchars($laporan['foto_bukti']) ?>" alt="Foto Bukti" class="w-full h-64 md:h-72 object-cover">
                </div>

                <div class="border border-gray-300 rounded-xl p-5 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-xs text-gray-500">Aset</div>
                        <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['aset_nama']) ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Lokasi</div>
                        <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['ruangan']) ?>, <?= htmlspecialchars($laporan['gedung']) ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Kategori</div>
                        <div class="font-bold text-gray-900 mt-0.5"><?= htmlspecialchars($laporan['kategori']) ?></div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Dikirim</div>
                        <div class="font-bold text-gray-900 mt-0.5"><?= date('d M Y, H:i', strtotime($laporan['created_at'])) ?></div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Riwayat Status / Alasan Penolakan + Tombol Aksi -->
            <div class="space-y-4">
                <?php if ($status === 'Ditolak'): ?>
                    <div class="border border-red-300 bg-red-50/40 rounded-xl p-5">
                        <h2 class="text-sm font-bold text-gray-900 mb-2">Alasan Penolakan</h2>
                        <p class="text-sm text-gray-700 leading-relaxed">
                            "<?= htmlspecialchars($laporan['alasan_ditolak'] ?: 'Laporan serupa sudah tercatat pada tiket aktif atau bukti foto belum menunjukkan kerusakan aset secara jelas.') ?>"
                        </p>
                    </div>
                    <p class="text-xs text-gray-500">Laporan yang ditolak tidak bisa dikonfirmasi selesai. Jika merasa keliru, hubungi admin lewat Ruang Diskusi.</p>
                <?php else: ?>
                    <div class="border border-gray-300 rounded-xl p-5">
                        <h2 class="text-sm font-bold text-gray-900 mb-4">Riwayat Status</h2>
                        <div class="space-y-4 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="w-4 h-4 rounded-full bg-gray-900"></span>
                                <span class="font-medium text-gray-900">Menunggu Verifikasi</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-4 h-4 rounded-full <?= in_array($status, ['Diproses', 'Selesai']) ? 'bg-gray-900' : 'border-2 border-gray-300' ?>"></span>
                                <span class="<?= in_array($status, ['Diproses', 'Selesai']) ? 'font-medium text-gray-900' : 'text-gray-400' ?>">Diproses</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-4 h-4 rounded-full <?= $status === 'Selesai' ? 'bg-[#0D6E64]' : 'border-2 border-gray-300' ?>"></span>
                                <span class="<?= $status === 'Selesai' ? 'font-bold text-[#0D6E64]' : 'text-gray-600' ?>">
                                    <?= $status === 'Selesai' ? 'Selesai (Terkonfirmasi)' : 'Selesai (Menunggu Konfirmasi Anda)' ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <?php if ($status !== 'Selesai'): ?>
                        <button type="button" onclick="document.getElementById('modal-selesai').classList.remove('hidden')"
                                class="w-full bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-3 rounded-lg text-sm transition">
                            Konfirmasi Laporan Selesai
                        </button>
                    <?php endif; ?>
                <?php endif; ?>

                <a href="diskusi.php?id=<?= $laporan['id'] ?>"
                   class="block text-center w-full border border-gray-300 bg-white hover:bg-gray-50 text-gray-900 font-semibold py-2.5 rounded-lg text-sm transition">
                    Buka Ruang Diskusi
                </a>
            </div>
        </div>
    </main>

    <!-- Modal Konfirmasi Laporan Selesai -->
    <div id="modal-selesai" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-gray-200 max-w-sm w-full p-6 text-center shadow-lg">
            <h3 class="text-lg font-bold text-gray-900">Konfirmasi laporan selesai?</h3>
            <p class="text-xs text-gray-500 mt-2 mb-6">
                Pastikan kerusakan sudah benar-benar diperbaiki. Setelah dikonfirmasi, status laporan menjadi Selesai.
            </p>
            <form method="POST" class="space-y-2.5">
                <button type="submit" name="konfirmasi_selesai"
                        class="w-full bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Ya, Laporan Sudah Selesai
                </button>
                <button type="button" onclick="document.getElementById('modal-selesai').classList.add('hidden')"
                        class="w-full border border-gray-300 bg-white hover:bg-gray-50 text-gray-800 font-semibold py-2.5 rounded-lg text-sm transition">
                    Batal
                </button>
            </form>
        </div>
    </div>
</body>
</html>