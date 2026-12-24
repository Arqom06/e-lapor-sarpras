-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 05:27 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_elapor_sarpras`
--

-- --------------------------------------------------------

--
-- Table structure for table `diskusi`
--

CREATE TABLE `diskusi` (
  `id` int(11) NOT NULL,
  `laporan_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `lampiran_foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diskusi`
--

INSERT INTO `diskusi` (`id`, `laporan_id`, `user_id`, `pesan`, `lampiran_foto`, `created_at`) VALUES
(1, 1, 1, 'halo', NULL, '2026-12-24 03:45:33');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `kode`, `nama_kategori`, `status`, `created_at`) VALUES
(1, 'KAT-001', 'Ruang Kelas', 'Aktif', '2026-12-24 04:06:21'),
(2, 'KAT-002', 'Toilet', 'Aktif', '2026-12-24 04:06:21'),
(3, 'KAT-003', 'Kelistrikan', 'Aktif', '2026-12-24 04:06:21'),
(4, 'KAT-004', 'Lab Komputer', 'Aktif', '2026-12-24 04:06:21'),
(5, 'KAT-005', 'Sarana Lain', 'Aktif', '2026-12-24 04:06:21');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `kode_laporan` varchar(20) NOT NULL,
  `user_id` int(11) NOT NULL,
  `gedung` varchar(50) NOT NULL,
  `ruangan` varchar(50) NOT NULL,
  `aset_nama` varchar(100) NOT NULL,
  `aset_kode` varchar(50) DEFAULT NULL,
  `tahun_beli` year(4) DEFAULT NULL,
  `umur_pakai` varchar(30) DEFAULT NULL,
  `kategori` enum('Ruang Kelas','Toilet','Kelistrikan','Lab Komputer','Sarana Lain') NOT NULL,
  `deskripsi` text NOT NULL,
  `foto_bukti` varchar(255) NOT NULL,
  `status` enum('Menunggu Verifikasi','Diproses','Selesai','Ditolak') DEFAULT 'Menunggu Verifikasi',
  `alasan_ditolak` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id`, `kode_laporan`, `user_id`, `gedung`, `ruangan`, `aset_nama`, `aset_kode`, `tahun_beli`, `umur_pakai`, `kategori`, `deskripsi`, `foto_bukti`, `status`, `alasan_ditolak`, `created_at`, `updated_at`) VALUES
(1, 'REP-2026-0001', 1, 'gedung a', 'a301', 'proyektor', NULL, NULL, NULL, 'Ruang Kelas', 'biasa aja', 'bukti_6b2c94c4a2e47.png', 'Diproses', NULL, '2026-12-24 03:43:00', '2026-12-24 04:16:52');

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `gedung` varchar(50) NOT NULL,
  `ruangan` varchar(50) NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id`, `kode`, `gedung`, `ruangan`, `status`, `created_at`) VALUES
(1, 'LOK-001', 'Gedung A', 'R. 301', 'Aktif', '2026-12-24 04:06:21'),
(2, 'LOK-002', 'Gedung A', 'R. 204', 'Aktif', '2026-12-24 04:06:21'),
(3, 'LOK-003', 'Gedung B', 'Lab RPL', 'Aktif', '2026-12-24 04:06:21'),
(4, 'LOK-004', 'Gedung A', 'Toilet Lt. 2', 'Aktif', '2026-12-24 04:06:21'),
(5, 'LOK-005', 'Gedung B', 'Lampu Koridor', 'Nonaktif', '2026-12-24 04:06:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `angkatan_kelas` varchar(50) NOT NULL,
  `program_studi` varchar(50) DEFAULT 'Informatika',
  `password` varchar(255) NOT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `role` enum('mahasiswa','admin') DEFAULT 'mahasiswa',
  `notif_status` tinyint(1) DEFAULT 1,
  `notif_diskusi` tinyint(1) DEFAULT 1,
  `notif_maintenance` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `nim`, `email`, `angkatan_kelas`, `program_studi`, `password`, `foto_profil`, `role`, `notif_status`, `notif_diskusi`, `notif_maintenance`, `created_at`) VALUES
(1, 'Arip komarudin', '10224049', 'arip10224049@sttcipasung.ac.id', '2024', 'Informatika', '$2y$10$890aW38/BkNTlJDkYJNcVefBhgXSUMZzxrudzt7kFYEFsQ4SXJTNy', 'default.png', 'mahasiswa', 1, 1, 0, '2026-12-24 03:32:15'),
(2, 'Admin Sarpras', 'ADMIN001', 'admin@sttcipasung.ac.id', '-', 'Sarana & Prasarana', '$2y$10$Q1md.WayGPwMpksb951HlOPV3fyQB1vL8rsybt5/bk5wW5qVP2bny', 'default.png', 'admin', 1, 1, 0, '2026-12-24 03:54:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diskusi`
--
ALTER TABLE `diskusi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_id` (`laporan_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_laporan` (`kode_laporan`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diskusi`
--
ALTER TABLE `diskusi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diskusi`
--
ALTER TABLE `diskusi`
  ADD CONSTRAINT `diskusi_ibfk_1` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `diskusi_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
