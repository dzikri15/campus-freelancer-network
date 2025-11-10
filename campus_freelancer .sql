-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Okt 2025 pada 10.41
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `campus_freelancer`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `freelancers`
--

CREATE TABLE `freelancers` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nim` varchar(50) NOT NULL,
  `universitas` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `portfolio` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `bidang` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`bidang`)),
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `freelancers`
--

INSERT INTO `freelancers` (`id`, `nama`, `email`, `nim`, `universitas`, `phone`, `portfolio`, `deskripsi`, `provinsi`, `lat`, `lng`, `bidang`, `photo`, `created_at`) VALUES
(4, 'Adrian', 'adrianronald@gmail.com', '20241320011', 'UKRI', '081224360829', 'https://www.instagram.com/', 'cek', NULL, NULL, NULL, '[\"UI\\/UX\",\"Frontend\"]', 'photo_68f9dbcdbf5be.png', '2025-10-23 07:39:57'),
(7, 'Muhammad Dzikri Sagara', 'mdzikrisagara@gmail.com', '20241320004', 'UKRI', '085603738266', 'https://www.youtube.com/', 'aaaaa', NULL, NULL, NULL, '[\"Backend\"]', '', '2025-10-23 08:26:41'),
(8, 'nosaputra', 'nosaputra@gmail.com', '20241320005', 'UKRI', '085603738266', 'https://www.youtube.com/', 'v zz', NULL, NULL, NULL, '[\"Menulis\",\"Social Media\"]', '', '2025-10-23 08:27:36'),
(12, 'nosaaa', 'nosaputraa@gmail.com', '20241320028', 'UKRI', '085603738267', 'https://www.youtube.com/', 'saxas', NULL, NULL, NULL, '[\"Fullstack\",\"Menulis\",\"SEO\"]', '', '2025-10-23 08:29:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `freelancers`
--
ALTER TABLE `freelancers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `freelancers`
--
ALTER TABLE `freelancers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
