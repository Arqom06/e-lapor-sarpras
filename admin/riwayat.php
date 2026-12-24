<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$filter = $_GET['status'] ?? 'semua';
$where = "WHERE l.status IN ('Selesai', 'Ditolak')";
if ($filter === 'selesai') $where = "WHERE l.status = 'Selesai'";
elseif ($filter === 'ditolak') $where = "WHERE l.status = 'Ditolak'";

$q_laporan = mysqli_query($conn, "SELECT l.*, u.nama_lengkap FROM laporan l JOIN users u ON l.user_id = u.id $where ORDER BY l.updated_at DESC");
$total = mysqli_num_rows($q_laporan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan Admin - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-12">
    <?php include 'navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <h1 class="text-2xl font-bold text-gray-900">Riwayat Laporan</h1>
        <p class="text-sm text-gray-500 mt-1 mb-5">Arsip laporan kerusakan yang sudah selesai atau ditolak</p>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6">
            <?php
            $tabs = ['semua' => 'Semua', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
            foreach ($tabs as $key => $label):
                $active = $filter === $key ? 'bg-[#0D6E64] text-white border-[#0D6E64]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50';
            ?>
                <a href="riwayat.php?status=<?= $key ?>" class="px-4 py-1.5 rounded-full text-xs font-semibold border transition <?= $active ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Tabel Riwayat -->
        <div class="bg-white border border-gray-300 rounded-xl overflow-x-auto">
            <table class="w-full text-sm text-left min-w-[780px]">
                <thead class="bg-[#EEEEEE] text-gray-900 text-xs font-bold">
                    <tr>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-5 py-3.5">Pelapor</th>
                        <th class="px-5 py-3.5">Aset</th>
                        <th class="px-5 py-3.5">Lokasi</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Tanggal Selesai</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-xs md:text-sm">
                    <?php if ($total === 0): ?>
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-gray-500">Belum ada riwayat laporan selesai atau ditolak.</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($q_laporan)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 font-bold text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></td>
                                <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['aset_nama']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($row['ruangan']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($row['kategori']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= date('j M Y', strtotime($row['updated_at'])) ?></td>
                                <td class="px-5 py-4 text-center">
                                    <?php if ($row['status'] === 'Selesai'): ?>
                                        <span class="inline-block px-4 py-1 rounded-full text-xs font-semibold bg-[#D1FAE5] text-[#065F46]">Selesai</span>
                                    <?php else: ?>
                                        <span class="inline-block px-4 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-300">Ditolak</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4">
                                    <a href="detail.php?id=<?= $row['id'] ?>" class="font-bold text-[#0D6E64] hover:underline">Detail</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-gray-500 mt-4">Menampilkan <?= $total ?> laporan</p>
    </main>
</body>
</html>