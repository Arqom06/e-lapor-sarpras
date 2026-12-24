<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$filter = $_GET['status'] ?? 'semua';

$where = "WHERE user_id = '$user_id'";
if ($filter === 'aktif') {
    $where .= " AND status IN ('Menunggu Verifikasi', 'Diproses')";
} elseif ($filter === 'selesai') {
    $where .= " AND status = 'Selesai'";
} elseif ($filter === 'ditolak') {
    $where .= " AND status = 'Ditolak'";
}

$q_laporan = mysqli_query($conn, "SELECT * FROM laporan $where ORDER BY created_at DESC");
$total = mysqli_num_rows($q_laporan);

function badgeRiwayat($status) {
    return match ($status) {
        'Menunggu Verifikasi' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'Diproses'            => 'bg-blue-50 text-blue-800 border border-blue-200',
        'Selesai'             => 'bg-[#0D6E64] text-white',
        'Ditolak'             => 'bg-red-50 text-red-700 border border-red-300',
        default               => 'bg-gray-50 text-gray-700 border border-gray-200',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen pb-24 md:pb-10">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-6 pt-6 md:pt-8">
        <a href="index.php" class="text-xs font-semibold text-gray-600 hover:text-gray-900">‹ Kembali ke Beranda</a>
        <h1 class="text-xl md:text-2xl font-bold text-gray-900 mt-2">Riwayat Laporan</h1>
        <p class="text-sm text-gray-500 mt-0.5 mb-5">Semua laporan kerusakan yang pernah Anda kirim</p>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6">
            <?php
            $tabs = ['semua' => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
            foreach ($tabs as $key => $label):
                $active = $filter === $key ? 'bg-[#0D6E64] text-white border-[#0D6E64]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50';
            ?>
                <a href="riwayat.php?status=<?= $key ?>" class="px-4 py-1.5 rounded-full text-xs md:text-sm font-semibold border transition <?= $active ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($total === 0): ?>
            <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-sm text-gray-500">
                Tidak ada laporan pada kategori ini.
            </div>
        <?php else: ?>
            <!-- Tabel Desktop -->
            <div class="hidden md:block bg-white border border-gray-200 rounded-xl overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase">
                        <tr>
                            <th class="px-5 py-3.5">ID</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Aset</th>
                            <th class="px-5 py-3.5">Lokasi</th>
                            <th class="px-5 py-3.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php while ($row = mysqli_fetch_assoc($q_laporan)): ?>
                            <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.location='detail_laporan.php?id=<?= $row['id'] ?>'">
                                <td class="px-5 py-4 font-bold text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td class="px-5 py-4 text-gray-800"><?= htmlspecialchars($row['aset_nama']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($row['ruangan']) ?></td>
                                <td class="px-5 py-4 text-center">
                                    <span class="inline-block px-4 py-1 rounded-full text-xs font-semibold <?= badgeRiwayat($row['status']) ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                    <?php if ($row['status'] === 'Ditolak'): ?>
                                        <div class="text-[11px] font-semibold text-gray-700 mt-1">Lihat alasan</div>
                                    <?php endif; ?>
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
                    <a href="detail_laporan.php?id=<?= $row['id'] ?>" class="block bg-white border border-gray-200 rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></span>
                            <span class="text-[11px] text-gray-500"><?= date('d M Y', strtotime($row['created_at'])) ?></span>
                        </div>
                        <div class="text-sm text-gray-800 mt-1"><?= htmlspecialchars($row['aset_nama']) ?></div>
                        <div class="text-xs text-gray-500"><?= htmlspecialchars($row['ruangan']) ?></div>
                        <span class="inline-block mt-2.5 px-3 py-0.5 rounded-full text-[11px] font-semibold <?= badgeRiwayat($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </a>
                <?php endwhile; ?>
            </div>

            <p class="text-xs text-gray-500 mt-4">Menampilkan <?= $total ?> laporan</p>
        <?php endif; ?>
    </main>
</body>
</html>