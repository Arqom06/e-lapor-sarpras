<?php
$page = basename($_SERVER['PHP_SELF']);
$subtitles = [
    'index.php'      => '11 - Dashboard Admin',
    'verifikasi.php' => '12 - Verifikasi Laporan',
    'detail.php'     => '13 - Detail Verifikasi',
    'lokasi.php'     => '14 - Pengelolaan Lokasi',
    'kategori.php'   => '15 - Pengelolaan Kategori',
    'riwayat.php'    => '16 - Riwayat Laporan',
];
$subtitle = $subtitles[$page] ?? 'Panel Admin';
$inisial = strtoupper(substr($_SESSION['nama'] ?? 'AS', 0, 2));
?>
<header class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 md:px-8 h-20 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="../assets/logo.png" alt="Logo" class="w-10 h-10 object-contain" onerror="this.style.display='none'">
            <div>
                <div class="font-bold text-gray-900 leading-tight">E-Lapor Sarpras</div>
                <div class="text-xs text-gray-500"><?= $subtitle ?></div>
            </div>
        </div>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="index.php" class="py-1 <?= $page === 'index.php' ? 'text-gray-900 font-semibold border-b-2 border-[#0D6E64]' : 'text-gray-500 hover:text-gray-900' ?>">Dashboard</a>
            <a href="verifikasi.php" class="py-1 <?= in_array($page, ['verifikasi.php', 'detail.php']) ? 'text-gray-900 font-semibold border-b-2 border-[#0D6E64]' : 'text-gray-500 hover:text-gray-900' ?>">Verifikasi</a>
            <a href="lokasi.php" class="py-1 <?= $page === 'lokasi.php' ? 'text-gray-900 font-semibold border-b-2 border-[#0D6E64]' : 'text-gray-500 hover:text-gray-900' ?>">Lokasi</a>
            <a href="kategori.php" class="py-1 <?= $page === 'kategori.php' ? 'text-gray-900 font-semibold border-b-2 border-[#0D6E64]' : 'text-gray-500 hover:text-gray-900' ?>">Kategori</a>
            <a href="riwayat.php" class="py-1 <?= $page === 'riwayat.php' ? 'text-gray-900 font-semibold border-b-2 border-[#0D6E64]' : 'text-gray-500 hover:text-gray-900' ?>">Riwayat</a>
        </nav>

        <div class="flex items-center gap-3">
            <span title="<?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?>" class="w-9 h-9 rounded-full border border-gray-300 bg-gray-100 flex items-center justify-center text-xs font-bold text-[#0D6E64]">
                <?= $inisial ?>
            </span>
            <a href="../profil.php?logout=1" class="text-xs font-semibold text-red-600 hover:underline">Keluar</a>
        </div>
    </div>
</header>