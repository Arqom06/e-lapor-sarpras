<?php
$page = basename($_SERVER['PHP_SELF']);
$subtitles = [
    'index.php'          => '01 - Beranda Mahasiswa',
    'profil.php'         => '02 - Profil Mahasiswa',
    'buat_laporan.php'   => '03 - Buat Laporan',
    'konfirmasi.php'     => '04 - Laporan Terkirim',
    'diskusi.php'        => '05 - Ruang Diskusi',
    'riwayat.php'        => '08 - Riwayat Laporan',
    'detail_laporan.php' => '10 - Detail Laporan',
];
$subtitle = $subtitles[$page] ?? 'E-Lapor Sarpras';
?>

<!-- Navbar Desktop (Tampil di layar >= md) -->
<header class="hidden md:block bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="assets/logo.png" alt="Logo" class="w-11 h-11 object-contain" onerror="this.style.display='none'">
            <div>
                <div class="font-bold text-gray-900 leading-tight">E-Lapor Sarpras</div>
                <div class="text-xs text-gray-500"><?= $subtitle ?></div>
            </div>
        </div>

        <nav class="flex items-center gap-8 text-sm font-medium">
            <a href="index.php" class="py-1 <?= $page === 'index.php' ? 'text-gray-900 font-semibold border-b-2 border-gray-900' : 'text-gray-500 hover:text-gray-900' ?>">Beranda</a>
            <a href="buat_laporan.php" class="py-1 <?= $page === 'buat_laporan.php' ? 'text-gray-900 font-semibold border-b-2 border-gray-900' : 'text-gray-500 hover:text-gray-900' ?>">Buat Laporan</a>
            <a href="diskusi.php" class="py-1 <?= $page === 'diskusi.php' ? 'text-gray-900 font-semibold border-b-2 border-gray-900' : 'text-gray-500 hover:text-gray-900' ?>">Diskusi</a>
            <a href="riwayat.php" class="py-1 <?= $page === 'riwayat.php' ? 'text-gray-900 font-semibold border-b-2 border-gray-900' : 'text-gray-500 hover:text-gray-900' ?>">Riwayat</a>
        </nav>

        <a href="profil.php" title="Kelola Profil" class="w-10 h-10 rounded-full border border-gray-300 bg-gray-100 flex items-center justify-center text-sm font-bold text-[#0D6E64] overflow-hidden">
            <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 2)) ?>
        </a>
    </div>
</header>

<!-- Bottom Navigation Mobile (Tampil di layar < md) -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40">
    <div class="flex items-center justify-around h-16 text-xs font-medium">
        <a href="index.php" class="px-2 py-1 <?= $page === 'index.php' ? 'text-blue-700 font-semibold border-b-2 border-blue-700' : 'text-gray-600' ?>">Beranda</a>
        <a href="buat_laporan.php" class="px-2 py-1 <?= $page === 'buat_laporan.php' ? 'text-blue-700 font-semibold border-b-2 border-blue-700' : 'text-gray-600' ?>">Buat Laporan</a>
        <a href="diskusi.php" class="px-2 py-1 <?= $page === 'diskusi.php' ? 'text-blue-700 font-semibold border-b-2 border-blue-700' : 'text-gray-600' ?>">Diskusi</a>
        <a href="riwayat.php" class="px-2 py-1 <?= $page === 'riwayat.php' ? 'text-blue-700 font-semibold border-b-2 border-blue-700' : 'text-gray-600' ?>">Riwayat</a>
        <a href="profil.php" class="w-8 h-8 rounded-full border border-gray-300 bg-gray-100 flex items-center justify-center text-[11px] font-bold text-[#0D6E64]">
            <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 2)) ?>
        </a>
    </div>
</nav>