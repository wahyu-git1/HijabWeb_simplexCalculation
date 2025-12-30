-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2025 at 06:33 PM
-- Server version: 8.0.15
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `putrisimplex3`
--

-- --------------------------------------------------------

--
-- Table structure for table `detail_hasil_optimasi`
--

CREATE TABLE `detail_hasil_optimasi` (
  `id` int(11) NOT NULL,
  `id_hasil_optimasi` int(11) NOT NULL,
  `id_hijab` int(11) NOT NULL,
  `produksi_faktual` int(11) NOT NULL,
  `produksi_optimal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_kendala`
--

CREATE TABLE `detail_kendala` (
  `detail_kendala_id` int(11) NOT NULL,
  `id_kendala` int(11) NOT NULL,
  `id_hijab` int(11) NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `jumlah` float NOT NULL,
  `satuan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `detail_kendala`
--

INSERT INTO `detail_kendala` (`detail_kendala_id`, `id_kendala`, `id_hijab`, `nama_item`, `jumlah`, `satuan`) VALUES
(22, 6, 1, 'Kain Jersey', 2, 'meter'),
(23, 6, 4, 'Kain Jersey', 1, 'meter'),
(24, 6, 8, 'Kain Jersey', 1, 'meter'),
(39, 6, 1, 'Busa', 0.5, 'meter'),
(40, 6, 4, 'Busa', 0.5, 'meter'),
(41, 6, 8, 'Busa', 0.5, 'meter'),
(42, 6, 9, 'Busa', 0.5, 'meter'),
(51, 7, 1, 'mesin pemotong kain', 5, 'menit'),
(52, 7, 4, 'mesin pemotong kain', 3, 'menit'),
(53, 7, 8, 'mesin pemotong kain', 3, 'menit'),
(54, 7, 9, 'mesin pemotong kain', 5, 'menit'),
(55, 7, 1, 'Mesin Jahit', 60, 'menit'),
(56, 7, 4, 'Mesin Jahit', 50, 'menit'),
(57, 7, 8, 'Mesin Jahit', 50, 'menit'),
(58, 7, 9, 'Mesin Jahit', 60, 'menit'),
(59, 8, 1, 'tenaga kerja', 153.6, 'menit/kodi'),
(60, 8, 4, 'tenaga kerja', 153.6, 'menit/kodi'),
(61, 8, 8, 'tenaga kerja', 153.6, 'menit/kodi'),
(62, 8, 9, 'tenaga kerja', 192, 'menit/kodi'),
(63, 6, 9, 'Kain Jersey', 2, 'meter'),
(64, 7, 1, 'Mesin Obras', 5, 'menit'),
(65, 7, 4, 'Mesin Obras', 4, 'menit'),
(66, 7, 8, 'Mesin Obras', 5, 'menit'),
(67, 7, 9, 'Mesin Obras', 5, 'menit'),
(68, 7, 1, 'Mesin Neci', 5, 'menit'),
(69, 7, 4, 'Mesin Neci', 4, 'menit'),
(70, 7, 8, 'Mesin Neci', 5, 'menit'),
(71, 7, 9, 'Mesin Neci', 5, 'menit');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_optimasi`
--

CREATE TABLE `hasil_optimasi` (
  `id` int(11) NOT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `keuntungan_faktual` bigint(20) NOT NULL,
  `keuntungan_optimal` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hijab`
--

CREATE TABLE `hijab` (
  `hijab_id` int(11) NOT NULL,
  `kode_hijab` varchar(10) NOT NULL,
  `nama_hijab` varchar(100) NOT NULL,
  `harga_jual` int(11) NOT NULL,
  `keuntungan` int(11) NOT NULL,
  `total_produksi` float DEFAULT '0',
  `tenaga_kerja` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hijab`
--

INSERT INTO `hijab` (`hijab_id`, `kode_hijab`, `nama_hijab`, `harga_jual`, `keuntungan`, `total_produksi`, `tenaga_kerja`) VALUES
(1, 'X1', 'Alesha Bergo Ped', 12500, 1500, 50, 16),
(4, 'X2', 'Naura Bergo Non Ped Anak', 9500, 1000, 25, 8),
(8, 'X3', 'Nayla Bergo Ped Anak', 9500, 1000, 12.5, 4),
(9, 'X4', 'Annisa Bergo Non Ped', 13250, 1500, 5, 2);

-- --------------------------------------------------------

--
-- Table structure for table `kendala`
--

CREATE TABLE `kendala` (
  `kendala_id` int(11) NOT NULL,
  `kode_kendala` varchar(10) NOT NULL,
  `nama_kendala` varchar(100) NOT NULL,
  `kapasitas_max` float NOT NULL,
  `satuan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kendala`
--

INSERT INTO `kendala` (`kendala_id`, `kode_kendala`, `nama_kendala`, `kapasitas_max`, `satuan`) VALUES
(6, 'C01', 'Bahan Baku', 3875, 'meter'),
(7, 'C02', 'Kapasitas Mesin', 12480, 'menit'),
(8, 'C03', 'Hari Kerja ', 17280, 'jam');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('1','2','3') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `password`, `role`) VALUES
(3, 'admin ea', 'admin@gmail.com', 'admin', '1'),
(5, 'pegawai', 'pegawai@gmail.com', 'pegawai', '2'),
(6, 'pegawai2', 'pegawai2@gmail.com', '$2y$10$SE.jHfBTM3tqhoSSH3pXouEW.qUamns3UNean18dJKYIRGBUzZAYC', '2');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_hasil_optimasi`
--
ALTER TABLE `detail_hasil_optimasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_hasil_optimasi` (`id_hasil_optimasi`),
  ADD KEY `id_hijab` (`id_hijab`);

--
-- Indexes for table `detail_kendala`
--
ALTER TABLE `detail_kendala`
  ADD PRIMARY KEY (`detail_kendala_id`),
  ADD KEY `id_kendala` (`id_kendala`),
  ADD KEY `id_hijab` (`id_hijab`);

--
-- Indexes for table `hasil_optimasi`
--
ALTER TABLE `hasil_optimasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hijab`
--
ALTER TABLE `hijab`
  ADD PRIMARY KEY (`hijab_id`),
  ADD UNIQUE KEY `kode_hijab` (`kode_hijab`);

--
-- Indexes for table `kendala`
--
ALTER TABLE `kendala`
  ADD PRIMARY KEY (`kendala_id`),
  ADD UNIQUE KEY `kode_kendala` (`kode_kendala`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_hasil_optimasi`
--
ALTER TABLE `detail_hasil_optimasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_kendala`
--
ALTER TABLE `detail_kendala`
  MODIFY `detail_kendala_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `hasil_optimasi`
--
ALTER TABLE `hasil_optimasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hijab`
--
ALTER TABLE `hijab`
  MODIFY `hijab_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kendala`
--
ALTER TABLE `kendala`
  MODIFY `kendala_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_hasil_optimasi`
--
ALTER TABLE `detail_hasil_optimasi`
  ADD CONSTRAINT `detail_hasil_optimasi_ibfk_1` FOREIGN KEY (`id_hasil_optimasi`) REFERENCES `hasil_optimasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_hasil_optimasi_ibfk_2` FOREIGN KEY (`id_hijab`) REFERENCES `hijab` (`hijab_id`) ON DELETE CASCADE;

--
-- Constraints for table `detail_kendala`
--
ALTER TABLE `detail_kendala`
  ADD CONSTRAINT `detail_kendala_ibfk_1` FOREIGN KEY (`id_kendala`) REFERENCES `kendala` (`kendala_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_kendala_ibfk_2` FOREIGN KEY (`id_hijab`) REFERENCES `hijab` (`hijab_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
