-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 03:34 PM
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
-- Database: `mhwgdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `guild_bulletin`
--

CREATE TABLE `guild_bulletin` (
  `id` int(11) NOT NULL,
  `judul` varchar(225) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(225) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guild_bulletin`
--

INSERT INTO `guild_bulletin` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `status`) VALUES
(1, 'masih kerjain crud sabar ya', 'dalam pengerjaan fundamental', 'bulletin_1796048953_feeb6bb0.png', '2026-11-30', 'pinned'),
(4, 'penambahan list monster', 'yok bisa pembaruan selanjutnya tambah list monster', 'Screenshot (187).png', '2026-11-30', 'aktif'),
(5, 'besok uas', 'jan lupa', '', '2026-12-07', 'arsip');

-- --------------------------------------------------------

--
-- Table structure for table `panduan_berburu`
--

CREATE TABLE `panduan_berburu` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `nama_monster` varchar(100) NOT NULL,
  `kelemahan_elemen` varchar(100) NOT NULL,
  `isi_panduan` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `penulis` varchar(50) NOT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panduan_berburu`
--

INSERT INTO `panduan_berburu` (`id`, `judul`, `kategori`, `nama_monster`, `kelemahan_elemen`, `isi_panduan`, `gambar`, `penulis`, `tanggal`) VALUES
(2, 'test panduan baru ganti ke mekanik dasar', 'Mekanik Dasar', '', '0', 'tes mekanisme panduan kategori tips pemula', 'Screenshot (180).png', 'contributor01', '2026-12-06 17:30:00'),
(4, 'panduan mekanisme claw', 'Mekanik Dasar', 'diablos', '', 'arahkan claw ke kepala monster ketika monster belum enrage', 'Screenshot (189).png', '', '2026-12-06 18:01:24');

-- --------------------------------------------------------

--
-- Table structure for table `rekomendasi_build`
--

CREATE TABLE `rekomendasi_build` (
  `id` int(11) NOT NULL,
  `judul_build` varchar(150) NOT NULL,
  `kategori` varchar(60) NOT NULL DEFAULT 'Meta DPS',
  `senjata` varchar(120) NOT NULL,
  `helm` varchar(120) DEFAULT NULL,
  `chest` varchar(120) DEFAULT NULL,
  `arms` varchar(120) DEFAULT NULL,
  `waist` varchar(120) DEFAULT NULL,
  `legs` varchar(120) DEFAULT NULL,
  `charm` varchar(120) DEFAULT NULL,
  `skill_utama` text DEFAULT NULL,
  `catatan_build` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rekomendasi_build`
--

INSERT INTO `rekomendasi_build` (`id`, `judul_build`, `kategori`, `senjata`, `helm`, `chest`, `arms`, `waist`, `legs`, `charm`, `skill_utama`, `catatan_build`, `gambar`, `penulis`, `tanggal`) VALUES
(1, 'build tcs true damage', 'Meta DPS', 'defender V', 'kaiser B+', 'armor', 'arms gloves', 'coil', 'garuga', 'focus III', 'focus IV', 'yang penting tcs gas', '', 'contributor01', '2026-12-06 21:20:31');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan_build`
--

CREATE TABLE `tanggapan_build` (
  `id` int(11) NOT NULL,
  `build_id` int(11) NOT NULL,
  `nama_hunter` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan_build`
--

INSERT INTO `tanggapan_build` (`id`, `build_id`, `nama_hunter`, `pesan`, `tanggal`) VALUES
(1, 1, 'hunter02', 'ini caranya gimana aku belum paham', '2026-12-09 10:44:09'),
(2, 1, 'hunter02', 'kayaknya ini untuk iceborne min, aku belum sampai', '2026-12-09 10:50:38');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan_bulletin`
--

CREATE TABLE `tanggapan_bulletin` (
  `id` int(11) NOT NULL,
  `bulletin_id` int(11) NOT NULL,
  `nama_hunter` varchar(100) NOT NULL DEFAULT 'Anonymous Hunter',
  `pesan` text NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan_bulletin`
--

INSERT INTO `tanggapan_bulletin` (`id`, `bulletin_id`, `nama_hunter`, `pesan`, `tanggal`) VALUES
(1, 4, '1', 'siap king', '2026-11-30 17:52:56'),
(2, 4, 'hunter01', 'coba lagi', '2026-11-30 18:00:58'),
(3, 4, 'hunter02', 'bang aku stuck di anjanat kapan update panduannya', '2026-11-30 18:03:02'),
(4, 5, 'hunter01', 'aelah', '2026-12-07 10:33:31'),
(5, 5, 'hunter01', 'keren', '2026-12-09 08:59:40'),
(6, 4, 'hunter01', 'tes', '2026-12-09 09:09:52'),
(7, 4, 'hunter01', 'tes', '2026-12-09 09:10:23'),
(9, 5, 'hunter02', 'huh kok uas min, aku mau tau cara tcs', '2026-12-09 10:48:47');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan_panduan`
--

CREATE TABLE `tanggapan_panduan` (
  `id` int(11) NOT NULL,
  `panduan_id` int(11) NOT NULL,
  `nama_hunter` varchar(100) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan_panduan`
--

INSERT INTO `tanggapan_panduan` (`id`, `panduan_id`, `nama_hunter`, `pesan`, `tanggal`) VALUES
(2, 4, 'hunter02', 'min aku butuh panduan anjanat', '2026-12-09 09:37:26'),
(3, 4, 'hunter02', 'min up cepat', '2026-12-09 10:49:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user` varchar(20) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `role` enum('guild_admin','contributor','hunter') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user`, `pass`, `role`) VALUES
(1, 'guild-admin', '$2y$10$CmFPyu1uWa9RHRMbBf4IIuB64OlAs45dSbxYjMkdgsxm7/eIU0qnq', 'guild_admin'),
(2, 'contributor01', '$2y$10$rngqGKQnIuEeQJw3ZcNEYuSlO1EBSZnRrGxWsgJ8WthU9CriWl8CO', 'contributor'),
(3, 'hunter01', '$2y$10$6PG70q27GhdW6WapF.en5.dl8UYQy5UtTQAVYM5ApYAKFJhr8MYUe', 'hunter'),
(4, 'hunter02', '$2y$10$2CZDxtkKGsOog1JNRXRlMOXzwyza8bNywGmyjN88fbKS0baNBYWUy', 'hunter'),
(5, 'hunter03', '$2y$10$x9Vw0QiqYfOey3jHMw3Abu5UMiXTLreHBX8B8Uk1HhonQQziFqM9S', 'hunter'),
(6, 'contributor02', '$2y$10$AgnSjvUJtNumvb7hjljqZeP1yC2svs1qlZTtyCb7rtPD3Kjzu8pv2', 'contributor'),
(7, 'yuda', '$2y$10$c9ZWbwBJPcKmc2Aao3TigudKdt0yeFDmCGpswZ0WmcSzRuEYMeJYu', 'hunter');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `guild_bulletin`
--
ALTER TABLE `guild_bulletin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `panduan_berburu`
--
ALTER TABLE `panduan_berburu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rekomendasi_build`
--
ALTER TABLE `rekomendasi_build`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tanggapan_build`
--
ALTER TABLE `tanggapan_build`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_build_id` (`build_id`);

--
-- Indexes for table `tanggapan_bulletin`
--
ALTER TABLE `tanggapan_bulletin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bulletin_id` (`bulletin_id`);

--
-- Indexes for table `tanggapan_panduan`
--
ALTER TABLE `tanggapan_panduan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_panduan_id` (`panduan_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `guild_bulletin`
--
ALTER TABLE `guild_bulletin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `panduan_berburu`
--
ALTER TABLE `panduan_berburu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rekomendasi_build`
--
ALTER TABLE `rekomendasi_build`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tanggapan_build`
--
ALTER TABLE `tanggapan_build`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tanggapan_bulletin`
--
ALTER TABLE `tanggapan_bulletin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tanggapan_panduan`
--
ALTER TABLE `tanggapan_panduan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tanggapan_build`
--
ALTER TABLE `tanggapan_build`
  ADD CONSTRAINT `fk_tanggapan_build_id` FOREIGN KEY (`build_id`) REFERENCES `rekomendasi_build` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tanggapan_panduan`
--
ALTER TABLE `tanggapan_panduan`
  ADD CONSTRAINT `fk_tanggapan_panduan_id` FOREIGN KEY (`panduan_id`) REFERENCES `panduan_berburu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
