<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$filter = $_GET['status'] ?? 'semua';
$where = "";
if ($filter === 'menunggu') $where = "WHERE l.status = 'Menunggu Verifikasi'";
elseif ($filter === 'diproses') $where = "WHERE l.status = 'Diproses'";
elseif ($filter === 'ditolak') $where = "WHERE l.status = 'Ditolak'";
elseif ($filter === 'selesai') $where = "WHERE l.status = 'Selesai'";

$q_laporan = mysqli_query($conn, "SELECT l.*, u.nama_lengkap FROM laporan l JOIN users u ON l.user_id = u.id $where ORDER BY l.created_at DESC");
$total = mysqli_num_rows($q_laporan);

function badgeVerifikasi($status) {
    return match ($status) {
        'Menunggu Verifikasi' => 'bg-white text-gray-900 border border-gray-400',
        'Diproses'            => 'bg-[#E5E7EB] text-gray-900',
        'Ditolak'             => 'bg-red-50 text-red-700 border border-red-300',
        'Selesai'             => 'bg-[#D1FAE5] text-[#065F46]',
        default               => 'bg-gray-100 text-gray-700',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-12">
    <?php include 'navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <h1 class="text-2xl font-bold text-gray-900">Verifikasi Laporan</h1>
        <p class="text-sm text-gray-500 mt-1 mb-5">Periksa laporan masuk, lalu masukkan ke antrean atau tolak</p>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap gap-2 mb-6">
            <?php
            $tabs = [
                'semua'    => 'Semua',
                'menunggu' => 'Menunggu Verifikasi',
                'diproses' => 'Diproses',
                'ditolak'  => 'Ditolak',
                'selesai'  => 'Selesai',
            ];
            foreach ($tabs as $key => $label):
                $active = $filter === $key ? 'bg-[#0D6E64] text-white border-[#0D6E64]' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50';
            ?>
                <a href="verifikasi.php?status=<?= $key ?>" class="px-4 py-1.5 rounded-full text-xs font-semibold border transition <?= $active ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Tabel Laporan -->
        <div class="bg-white border border-gray-300 rounded-xl overflow-x-auto">
            <table class="w-full text-sm text-left min-w-[780px]">
                <thead class="bg-[#EEEEEE] text-gray-900 text-xs font-bold">
                    <tr>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-5 py-3.5">Pelapor</th>
                        <th class="px-5 py-3.5">Aset</th>
                        <th class="px-5 py-3.5">Lokasi</th>
                        <th class="px-5 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-xs md:text-sm">
                    <?php if ($total === 0): ?>
                        <tr>
                            <td colspan="8" class="px-5 py-8 text-center text-gray-500">Tidak ada laporan pada filter ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($q_laporan)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 font-bold text-gray-900"><?= htmlspecialchars($row['kode_laporan']) ?></td>
                                <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['aset_nama']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($row['ruangan']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($row['kategori']) ?></td>
                                <td class="px-5 py-4 text-gray-600"><?= date('j M Y', strtotime($row['created_at'])) ?></td>
                                <td class="px-5 py-4 text-center">
                                    <span class="inline-block px-4 py-1 rounded-full text-xs font-semibold <?= badgeVerifikasi($row['status']) ?>">
                                        <?= $row['status'] === 'Menunggu Verifikasi' ? 'Menunggu' : htmlspecialchars($row['status']) ?>
                                    </span>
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

        <p class="text-xs text-gray-500 mt-4">Menampilkan <?= $total ?> laporan</p>
    </main>
</body>
</html>