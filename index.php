<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama_depan = explode(' ', $_SESSION['nama'])[0];

// Hitung statistik laporan milik mahasiswa ini
$q_aktif = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = '$user_id' AND status IN ('Menunggu Verifikasi', 'Diproses')");
$jml_aktif = mysqli_fetch_assoc($q_aktif)['total'] ?? 0;

$q_proses = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = '$user_id' AND status = 'Diproses'");
$jml_proses = mysqli_fetch_assoc($q_proses)['total'] ?? 0;

$bulan_ini = date('Y-m');
$q_selesai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan WHERE user_id = '$user_id' AND status = 'Selesai' AND DATE_FORMAT(updated_at, '%Y-%m') = '$bulan_ini'");
$jml_selesai = mysqli_fetch_assoc($q_selesai)['total'] ?? 0;

// Ambil 5 laporan terbaru
$q_laporan = mysqli_query($conn, "SELECT * FROM laporan WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT 5");

function badgeStatus($status) {
    return match ($status) {
        'Menunggu Verifikasi' => 'bg-[#FEF3C7] text-[#78350F] border border-[#FDE68A]',
        'Diproses'            => 'bg-[#DBEAFE] text-gray-900 border border-gray-800',
        'Selesai'             => 'bg-[#D1FAE5] text-[#065F46]',
        'Ditolak'             => 'bg-red-50 text-red-700 border border-red-300',
        default               => 'bg-gray-100 text-gray-700',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-24 md:pb-12">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <!-- Header Sapaan -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-7">
            <div>
                <h1 class="text-2xl md:text-[26px] font-bold text-gray-900">Halo, <?= htmlspecialchars($nama_depan) ?></h1>
                <p class="text-xs md:text-sm text-gray-500 mt-1">Laporkan kerusakan atau gangguan fasilitas kampus STT Cipasung dengan mudah.</p>
            </div>
            <a href="buat_laporan.php"
               class="inline-flex items-center justify-center bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold text-sm px-6 py-3 rounded-lg transition">
                + Buat Laporan Baru
            </a>
        </div>

        <!-- 3 Kartu Statistik -->
        <div class="grid grid-cols-3 gap-3 md:gap-6 mb-9">
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-6">
                <div class="text-[11px] md:text-xs text-gray-500">Laporan aktif</div>
                <div class="text-xl md:text-2xl font-bold text-gray-900 mt-2 md:mt-3"><?= $jml_aktif ?></div>
            </div>
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-6">
                <div class="text-[11px] md:text-xs text-gray-500">Sedang diproses</div>
                <div class="text-xl md:text-2xl font-bold text-gray-900 mt-2 md:mt-3"><?= $jml_proses ?></div>
            </div>
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-6">
                <div class="text-[11px] md:text-xs text-gray-500">Selesai bulan ini</div>
                <div class="text-xl md:text-2xl font-bold text-gray-900 mt-2 md:mt-3"><?= $jml_selesai ?></div>
            </div>
        </div>

        <!-- Judul Laporan Terbaru -->
        <h2 class="text-sm md:text-base font-bold text-gray-900 mb-3">Laporan terbaru</h2>

        <!-- Grid Tabel + Keterangan Status -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">
            <div class="lg:col-span-3">
                <?php if (mysqli_num_rows($q_laporan) === 0): ?>
                    <div class="bg-white border border-gray-300 rounded-xl p-8 text-center">
                        <p class="text-sm text-gray-500">Belum ada laporan yang kamu kirim.</p>
                    </div>
                <?php else: ?>
                    <!-- Tabel Desktop -->
                    <div class="hidden md:block bg-white border border-gray-300 rounded-xl overflow-hidden">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#EEEEEE] text-gray-900 text-xs font-bold">
                                <tr>
                                    <th class="px-5 py-3.5">ID</th>
                                    <th class="px-5 py-3.5">Aset</th>
                                    <th class="px-5 py-3.5">Kategori</th>
                                    <th class="px-5 py-3.5">Lokasi</th>
                                    <th class="px-5 py-3.5 text-center">Status</th>
                                    <th class="px-5 py-3.5">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-300 text-xs md:text-sm">
                                <?php while ($row = mysqli_fetch_assoc($q_laporan)): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-5 py-4 font-bold text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></td>
                                        <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['aset_nama']) ?></td>
                                        <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['kategori']) ?></td>
                                        <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['ruangan']) ?></td>
                                        <td class="px-5 py-4 text-center">
                                            <span class="inline-block w-40 py-1 rounded-full text-xs font-semibold <?= badgeStatus($row['status']) ?>">
                                                <?= htmlspecialchars($row['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <a href="detail_laporan.php?id=<?= $row['id'] ?>" class="font-bold text-gray-900 hover:text-[#0D6E64]">Detail</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Kartu Mobile -->
                    <div class="md:hidden space-y-3">
                        <?php mysqli_data_seek($q_laporan, 0); ?>
                        <?php while ($row = mysqli_fetch_assoc($q_laporan)): ?>
                            <a href="detail_laporan.php?id=<?= $row['id'] ?>" class="block bg-white border border-gray-300 rounded-xl p-4">
                                <div class="font-bold text-sm text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></div>
                                <div class="text-sm text-gray-800 mt-0.5"><?= htmlspecialchars($row['aset_nama']) ?></div>
                                <div class="text-xs text-gray-500 mt-0.5"><?= htmlspecialchars($row['kategori']) ?> - <?= htmlspecialchars($row['ruangan']) ?></div>
                                <span class="inline-block mt-2.5 px-4 py-0.5 rounded-full text-[11px] font-semibold <?= badgeStatus($row['status']) ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </a>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Kotak Keterangan Status -->
            <div class="bg-[#FAFAFA] border border-gray-300 rounded-xl p-5">
                <h3 class="text-xs font-bold text-gray-900 mb-3">Keterangan Status</h3>
                <div class="space-y-3 text-xs text-gray-600 leading-relaxed">
                    <div>
                        <div class="font-bold text-gray-900">Menunggu Verifikasi:</div>
                        Laporan baru masuk dan menunggu pengecekan Admin Sarpras.
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">Diproses:</div>
                        Sedang dalam antrean perbaikan teknisi.
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">Ditolak / Selesai:</div>
                        Klik Detail untuk melihat alasan atau melakukan konfirmasi selesai.
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>