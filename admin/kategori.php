<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit;
}

$notif = "";
$error = "";

// Tambah Kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kategori'])) {
    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama_kategori']));$status = mysqli_real_escape_string($conn,$_POST['status']);

    $q_last = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM kategori");
    $next_id = (mysqli_fetch_assoc($q_last)['max_id'] ?? 0) + 1;
    $kode = 'KAT-' . str_pad($next_id, 3, '0', STR_PAD_LEFT);

    if (mysqli_query($conn, "INSERT INTO kategori (kode, nama_kategori, status) VALUES ('$kode', '$nama', '$status')")) {
        $notif = "Kategori baru ($kode) berhasil ditambahkan.";
    } else {
        $error = "Gagal menambahkan kategori: " . mysqli_error($conn);
    }
}

// Ubah Kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_kategori'])) {
    $id     = intval($_POST['id']);
    $nama   = mysqli_real_escape_string($conn, trim($_POST['nama_kategori']));$status = mysqli_real_escape_string($conn,$_POST['status']);

    if (mysqli_query($conn, "UPDATE kategori SET nama_kategori = '$nama', status = '$status' WHERE id = '$id'")) {
        $notif = "Data kategori berhasil diperbarui.";
    } else {
        $error = "Gagal memperbarui kategori: " . mysqli_error($conn);
    }
}

$q_kategori = mysqli_query($conn, "
    SELECT k.*,
           (SELECT COUNT(*) FROM laporan r WHERE r.kategori = k.nama_kategori) AS jml_laporan
    FROM kategori k
    ORDER BY k.id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Data Kategori - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen pb-12">
    <?php include 'navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-8 pt-6 md:pt-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Pengelolaan Data Kategori</h1>
                <p class="text-sm text-gray-500 mt-1">Daftar kategori fasilitas yang tersedia saat mahasiswa membuat laporan</p>
            </div>
            <button type="button" onclick="bukaModalTambah()"
                    class="inline-flex items-center justify-center bg-[#0D6E64] hover:bg-[#09534B] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition">
                + Tambah Kategori
            </button>
        </div>

        <?php if ($notif): ?>
            <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm"><?= $notif ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-white border border-gray-300 rounded-xl overflow-x-auto">
            <table class="w-full text-sm text-left min-w-[600px]">
                <thead class="bg-[#EEEEEE] text-gray-900 text-xs font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Nama Kategori</th>
                        <th class="px-5 py-3.5">Jumlah laporan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-xs md:text-sm">
                    <?php while ($row = mysqli_fetch_assoc($q_kategori)): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 font-bold text-gray-900"><?= htmlspecialchars($row['kode']) ?></td>
                            <td class="px-5 py-4 text-gray-700"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                            <td class="px-5 py-4 text-gray-700"><?= $row['jml_laporan'] ?></td>
                            <td class="px-5 py-4 <?= $row['status'] === 'Aktif' ? 'text-gray-900 font-medium' : 'text-gray-400' ?>">
                                <?= htmlspecialchars($row['status']) ?>
                            </td>
                            <td class="px-5 py-4">
                                <button type="button"
                                        onclick='bukaModalUbah(<?= json_encode($row) ?>)'
                                        class="font-bold text-[#0D6E64] hover:underline">
                                    Ubah
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-gray-500 mt-4">Kategori yang nonaktif tidak akan muncul pada form Buat Laporan mahasiswa.</p>
    </main>

    <!-- Modal Tambah / Ubah Kategori -->
    <div id="modal-kategori" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl border border-gray-200 max-w-md w-full p-6 shadow-lg">
            <h3 id="modal-title" class="text-lg font-bold text-gray-900 mb-4">Tambah Kategori</h3>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="id" id="kat-id">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="kat-nama" required placeholder="Contoh: Ruang Kelas"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D6E64]">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="kat-status" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0D6E64]">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2.5 pt-2">
                    <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-lg border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit" name="tambah_kategori" class="px-5 py-2 rounded-lg bg-[#0D6E64] hover:bg-[#09534B] text-white text-sm font-semibold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modal-kategori');
        function bukaModalTambah() {
            document.