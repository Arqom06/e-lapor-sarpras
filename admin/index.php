<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$hari_ini = date('Y-m-d');$bulan_ini = date('Y-m');

// 5 Kartu Statistik
$jml_hari_ini = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM laporan WHERE DATE(created_at) = '$hari_ini'"))['t'] ?? 0;
$jml_menunggu = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM laporan WHERE status = 'Menunggu Verifikasi'"))['t'] ?? 0;
$jml_diproses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM laporan WHERE status = 'Diproses'"))['t'] ?? 0;
$jml_selesai  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM laporan WHERE status = 'Selesai' AND DATE_FORMAT(updated_at, '%Y-%m') = '$bulan_ini'"))['t'] ?? 0;
$jml_ditolak  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM laporan WHERE status = 'Ditolak' AND DATE_FORMAT(updated_at, '%Y-%m') = '$bulan_ini'"))['t'] ?? 0;

// Laporan perlu tindakan (Menunggu Verifikasi & Diproses)
$q_tindakan = mysqli_query($conn, "SELECT * FROM laporan WHERE status IN ('Menunggu Verifikasi', 'Diproses') ORDER BY created_at DESC LIMIT 8");

// Data Beban per Kategori
$kategori_list = ['Ruang Kelas', 'Toilet', 'Kelistrikan', 'Lab Komputer', 'Sarana Lain'];
$beban = [];$max_beban = 1;
foreach ($kategori_list as$kat) {
    $jml = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS t FROM laporan WHERE kategori = '$kat'"))['t'] ?? 0;
    $beban[$kat] = (int)$jml;
    if ($jml >$max_beban) $max_beban = (int)$jml;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-12">
    <?php include 'navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
        <p class="text-sm text-gray-500 mt-1 mb-6">Ringkasan laporan kerusakan fasilitas kampus</p>

        <!-- 5 Kartu Statistik -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-3 md:gap-4 mb-9">
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-5">
                <div class="text-xs text-gray-500">Laporan masuk hari ini</div>
                <div class="text-2xl font-bold text-gray-900 mt-2"><?= $jml_hari_ini ?></div>
            </div>
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-5">
                <div class="text-xs text-gray-500">Menunggu verifikasi</div>
                <div class="text-2xl font-bold text-gray-900 mt-2"><?= $jml_menunggu ?></div>
            </div>
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-5">
                <div class="text-xs text-gray-500">Diproses</div>
                <div class="text-2xl font-bold text-gray-900 mt-2"><?= $jml_diproses ?></div>
            </div>
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-5">
                <div class="text-xs text-gray-500">Selesai bulan ini</div>
                <div class="text-2xl font-bold text-gray-900 mt-2"><?= $jml_selesai ?></div>
            </div>
            <div class="bg-white border border-gray-300 rounded-xl p-4 md:p-5 col-span-2 md:col-span-1">
                <div class="text-xs text-gray-500">Ditolak bulan ini</div>
                <div class="text-2xl font-bold text-gray-900 mt-2"><?= $jml_ditolak ?></div>
            </div>
        </div>

        <h2 class="text-base font-bold text-gray-900 mb-3">Laporan perlu tindakan</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Tabel Laporan Perlu Tindakan -->
            <div class="lg:col-span-2 bg-white border border-gray-300 rounded-xl overflow-x-auto">
                <table class="w-full text-sm text-left min-w-[560px]">
                    <thead class="bg-[#EEEEEE] text-gray-900 text-xs font-bold">
                        <tr>
                            <th class="px-5 py-3.5">ID</th>
                            <th class="px-5 py-3.5">Aset</th>
                            <th class="px-5 py-3.5">Lokasi</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-xs md:text-sm">
                        <?php if (mysqli_num_rows($q_tindakan) === 0): ?>
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-gray-500">Tidak ada laporan yang menunggu tindakan saat ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($q_tindakan)): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4 font-bold text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></td>
                                    <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['aset_nama']) ?></td>
                                    <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($row['ruangan']) ?></td>
                                    <td class="px-5 py-4 text-gray-700">
                                        <?= $row['status'] === 'Menunggu Verifikasi' ? 'Menunggu' : htmlspecialchars($row['status']) ?>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="detail.php?id=<?= $row['id'] ?>" class="font-bold text-[#0D6E64] hover:underline">
                                            <?= $row['status'] === 'Menunggu Verifikasi' ? 'Verifikasi' : 'Detail' ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Panel Beban per Kategori -->
            <div class="bg-[#FAFAFA] border border-gray-300 rounded-xl p-5">
                <h3 class="text-sm font-bold text-gray-900 mb-4">Beban per kategori</h3>
                <div class="space-y-4">
                    <?php foreach ($beban as $kat =>$jumlah):
                        $persen =$jumlah > 0 ? round(($jumlah / $max_beban) * 100) : 0;
                    ?>
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-24 text-gray-700 shrink-0"><?= htmlspecialchars($kat) ?></span>
                            <div class="flex-1 bg-gray-200 h-3 rounded-sm overflow-hidden">
                                <div class="bg-[#0D6E64] h-3 rounded-sm" style="width: <?= $persen ?>%"></div>
                            </div>
                            <span class="w-5 text-right font-semibold text-gray-800"><?= $jumlah ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>