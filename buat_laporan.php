<?php
session_start();
require 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id   = $_SESSION['user_id'];
    $gedung    = mysqli_real_escape_string($conn, trim($_POST['gedung']));
    $ruangan   = mysqli_real_escape_string($conn, trim($_POST['ruangan']));
    $aset_nama = mysqli_real_escape_string($conn, trim($_POST['aset_nama']));
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));

    // Buat kode laporan otomatis, contoh: REP-2026-0001
    $q_last = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM laporan");
    $next_id = (mysqli_fetch_assoc($q_last)['max_id'] ?? 0) + 1;
    $kode_laporan = 'REP-' . date('Y') . '-' . str_pad($next_id, 4, '0', STR_PAD_LEFT);

    // Proses upload foto bukti
    $foto_nama = "";
    if (!empty($_FILES['foto_bukti']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG atau PNG.";
        } elseif ($_FILES['foto_bukti']['size'] > 5 * 1024 * 1024) {
            $error = "Ukuran foto maksimal 5 MB.";
        } else {
            $foto_nama = uniqid('bukti_') . '.' . $ext;
            move_uploaded_file($_FILES['foto_bukti']['tmp_name'], 'uploads/' . $foto_nama);
        }
    } else {
        $error = "Harap unggah atau ambil foto bukti kerusakan.";
    }

    if (!$error) {
        $simpan = mysqli_query($conn, "INSERT INTO laporan (kode_laporan, user_id, gedung, ruangan, aset_nama, kategori, deskripsi, foto_bukti)
                                       VALUES ('$kode_laporan', '$user_id', '$gedung', '$ruangan', '$aset_nama', '$kategori', '$deskripsi', '$foto_nama')");
        if ($simpan) {
            $laporan_id = mysqli_insert_id($conn);
            header("Location: konfirmasi.php?id=$laporan_id");
            exit;
        } else {
            $error = "Gagal menyimpan laporan: " . mysqli_error($conn);
        }
    }
}

$kategori_list = ['Ruang Kelas', 'Toilet', 'Kelistrikan', 'Lab Komputer', 'Sarana Lain'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - E-Lapor Sarpras</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen pb-24 md:pb-10">
    <?php include 'includes/navbar.php'; ?>

    <main class="max-w-6xl mx-auto px-4 md:px-6 pt-6 md:pt-8">
        <h1 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">Buat Laporan Kerusakan</h1>

        <!-- Stepper -->
        <div class="flex items-center gap-6 text-xs md:text-sm font-medium border-b border-gray-200 mb-6">
            <span class="pb-2 border-b-2 border-[#0D6E64] text-[#0D6E64]">1. Pilih Aset & Lokasi</span>
            <span class="pb-2 border-b-2 border-[#0D6E64] text-[#0D6E64]">2. Tulis Keluhan</span>
            <span class="pb-2 text-gray-400">3. Tinjau & Kirim</span>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Kolom Kiri: Upload Foto + Lokasi & Aset -->
            <div class="space-y-4">
                <div class="border-2 border-dashed border-gray-300 bg-white rounded-xl p-6 text-center">
                    <div id="preview-wrap" class="hidden mb-4">
                        <img id="preview-img" src="" alt="Preview Foto" class="w-full h-48 object-cover rounded-lg border border-gray-200">
                    </div>

                    <p class="text-sm font-semibold text-gray-800 mb-3">Ambil atau Unggah Foto Bukti</p>

                    <div class="flex flex-col sm:flex-row justify-center gap-3">
                        <label class="cursor-pointer bg-[#0D6E64] hover:bg-[#09534B] text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                            Buka Kamera
                            <input type="file" name="foto_bukti" id="input-kamera" accept="image/*" capture="environment" class="hidden">
                        </label>
                        <label class="cursor-pointer bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                            Unggah dari Perangkat
                            <input type="file" id="input-galeri" accept="image/png, image/jpeg" class="hidden">
                        </label>
                    </div>

                    <p class="text-[11px] text-gray-500 mt-3">Format JPG/PNG, maks. 5 MB</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Gedung</label>
                        <input type="text" name="gedung" required placeholder="Contoh: Gedung A"
                               class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Ruangan</label>
                        <input type="text" name="ruangan" required placeholder="Contoh: R. 301"
                               class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Aset (kode dan jenis)</label>
                    <input type="text" name="aset_nama" required placeholder="Contoh: Proyektor LCD - R. 301"
                           class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700">
                </div>
            </div>

            <!-- Kolom Kanan: Kategori + Deskripsi + Tombol -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-5 h-fit">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-2">Kategori Fasilitas (Pilih 1 dari 5)</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <?php foreach ($kategori_list as $idx => $kat): ?>
                            <label class="flex items-center gap-2 border border-gray-300 rounded-lg px-3 py-2.5 text-sm cursor-pointer has-[:checked]:border-[#0D6E64] has-[:checked]:bg-teal-50/40 <?= $kat === 'Sarana Lain' ? 'sm:col-span-2' : '' ?>">
                                <input type="radio" name="kategori" value="<?= $kat ?>" <?= $idx === 0 ? 'checked' : '' ?> class="accent-[#0D6E64]">
                                <span><?= $kat ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Deskripsi Kerusakan</label>
                    <textarea name="deskripsi" rows="5" required placeholder="Jelaskan kondisi kerusakan secara singkat..."
                              class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-700"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="index.php" class="px-5 py-2.5 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold transition">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#0D6E64] hover:bg-[#09534B] text-white text-sm font-semibold transition">Kirim Laporan</button>
                </div>
            </div>
        </form>
    </main>

    <script>
        const inputKamera = document.getElementById('input-kamera');
        const inputGaleri = document.getElementById('input-galeri');
        const previewWrap = document.getElementById('preview-wrap');
        const previewImg  = document.getElementById('preview-img');

        function showPreview(file) {
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewWrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        inputKamera.addEventListener('change', (e) => showPreview(e.target.files[0]));
        inputGaleri.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                const dt = new DataTransfer();
                dt.items.add(e.target.files[0]);
                inputKamera.files = dt.files;
                showPreview(e.target.files[0]);
            }
        });
    </script>
</body>
</html>