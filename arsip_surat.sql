-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 18, 2026 at 01:31 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arsip_surat`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman`
--

CREATE TABLE `pengiriman` (
  `id` int(11) NOT NULL,
  `no_surat` varchar(120) DEFAULT NULL,
  `surat_keluar_id` int(11) NOT NULL,
  `tgl_kirim` date NOT NULL,
  `metode` enum('Kurir','Pos','Email','Ekspedisi','Diantar Langsung') NOT NULL DEFAULT 'Kurir',
  `resi` varchar(120) DEFAULT NULL,
  `penerima` varchar(120) DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL,
  `bukti_path` varchar(255) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengiriman`
--

INSERT INTO `pengiriman` (`id`, `no_surat`, `surat_keluar_id`, `tgl_kirim`, `metode`, `resi`, `penerima`, `catatan`, `bukti_path`, `created_by`, `created_at`) VALUES
(1, NULL, 2, '2026-02-17', 'Email', NULL, 'kepala desa merangin', 'di serahkan online', 'uploads/bukti_kirim/BK_20260217_175304_91519838.pdf', NULL, '2026-02-17 16:53:04');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `app_name` varchar(120) NOT NULL DEFAULT 'Arsip Surat',
  `instansi` varchar(160) NOT NULL DEFAULT 'DPMD Batanghari',
  `logo_path` varchar(255) DEFAULT 'assets/img/logo-batanghari.png',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `app_name`, `instansi`, `logo_path`, `updated_at`) VALUES
(1, 'Arsip Surat', 'DPMD Batanghari', 'assets/img/logo_instansi_20260217_190902.png', '2026-02-17 18:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int(11) NOT NULL,
  `no_surat` varchar(120) NOT NULL,
  `tgl_surat` date DEFAULT NULL,
  `tujuan` varchar(150) NOT NULL,
  `perihal` varchar(200) NOT NULL,
  `penandatangan` varchar(120) DEFAULT NULL,
  `sifat` enum('Biasa','Penting','Rahasia') NOT NULL DEFAULT 'Biasa',
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('Draft','Verifikasi','Ditandatangani','Dikirim') NOT NULL DEFAULT 'Draft',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `no_surat`, `tgl_surat`, `tujuan`, `perihal`, `penandatangan`, `sifat`, `file_path`, `status`, `created_by`, `created_at`) VALUES
(2, '423', '2026-02-17', 'merangin', 'dana desa', 'kabid sag', 'Penting', 'uploads/surat_keluar/SK_20260217_175218_674d4128.pdf', 'Dikirim', NULL, '2026-02-17 16:52:18'),
(3, '5423453245', '2026-02-17', 'pall 3', 'rapat rt', NULL, 'Rahasia', 'uploads/surat_keluar/SK_20260217_175520_a3aae257.pdf', 'Ditandatangani', NULL, '2026-02-17 16:55:20');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int(11) NOT NULL,
  `no_surat` varchar(120) NOT NULL,
  `tgl_surat` date DEFAULT NULL,
  `tgl_terima` date DEFAULT NULL,
  `asal` varchar(150) NOT NULL,
  `perihal` varchar(200) NOT NULL,
  `sifat` enum('Biasa','Penting','Rahasia') NOT NULL DEFAULT 'Biasa',
  `lampiran` varchar(150) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `status` enum('Perlu Disposisi','Didisposisi','Diproses','Selesai') NOT NULL DEFAULT 'Perlu Disposisi',
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `no_surat`, `tgl_surat`, `tgl_terima`, `asal`, `perihal`, `sifat`, `lampiran`, `file_path`, `status`, `created_by`, `created_at`) VALUES
(3, '2000', '2026-02-17', '2026-02-17', 'muara bulian', 'surat dana cair', 'Rahasia', '5', 'uploads/surat_masuk/SM_20260217_172115_0c79a204.pdf', 'Perlu Disposisi', NULL, '2026-02-17 16:21:15'),
(4, '200', '2026-02-17', '2026-02-17', 'kodim', 'peresmian jalan lintas', 'Penting', '1', 'uploads/surat_masuk/SM_20260217_172628_ba070d8c.pdf', 'Perlu Disposisi', NULL, '2026-02-17 16:26:28'),
(5, '3452', '2026-02-17', '2026-02-17', 'bapak bupati batang hari', 'menyangkut dana daerah', 'Rahasia', '3', 'uploads/surat_masuk/SM_20260217_172805_a204a209.pdf', 'Perlu Disposisi', NULL, '2026-02-17 16:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$MOsDin75mMFxReElzpWmlekMAUu.HzIs2wxE/2MftdawR4E6cujYm', 'Administrator', 'admin', '2026-02-17 10:58:46'),
(3, 'user', '$2y$10$YvZAbao9T4Xl9oh24YVIAedBnwb/zytDlT4Q/j9sYDKHbm1qU1sJ6', 'Vicky', 'user', '2026-02-17 18:35:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
