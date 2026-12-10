-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Des 2026 pada 05.37
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tembaku`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `harga_tembakau_jatim`
--

CREATE TABLE `harga_tembakau_jatim` (
  `id` int(10) UNSIGNED NOT NULL,
  `tahun` year(4) NOT NULL,
  `periode` varchar(10) NOT NULL,
  `provinsi` varchar(50) NOT NULL,
  `kode_kab_kota` int(11) NOT NULL,
  `kabupaten_kota` varchar(100) NOT NULL,
  `varietas_tembakau` varchar(50) NOT NULL,
  `harga_rp_kg` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `harga_tembakau_jatim`
--

INSERT INTO `harga_tembakau_jatim` (`id`, `tahun`, `periode`, `provinsi`, `kode_kab_kota`, `kabupaten_kota`, `varietas_tembakau`, `harga_rp_kg`, `created_at`) VALUES
(1, '2026', '2026-S1', 'Jawa Timur', 3501, 'Kabupaten Pacitan', 'Tembakau Jawa', 23500, '2026-12-10 04:36:47'),
(2, '2026', '2026-S1', 'Jawa Timur', 3501, 'Kabupaten Pacitan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(3, '2026', '2026-S1', 'Jawa Timur', 3501, 'Kabupaten Pacitan', 'Tembakau Madura', 24000, '2026-12-10 04:36:47'),
(4, '2026', '2026-S1', 'Jawa Timur', 3501, 'Kabupaten Pacitan', 'Tembakau Paiton', 26000, '2026-12-10 04:36:47'),
(5, '2026', '2026-S1', 'Jawa Timur', 3501, 'Kabupaten Pacitan', 'Tembakau White Burley', 40000, '2026-12-10 04:36:47'),
(6, '2026', '2026-S1', 'Jawa Timur', 3502, 'Kabupaten Ponorogo', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(7, '2026', '2026-S1', 'Jawa Timur', 3502, 'Kabupaten Ponorogo', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(8, '2026', '2026-S1', 'Jawa Timur', 3502, 'Kabupaten Ponorogo', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(9, '2026', '2026-S1', 'Jawa Timur', 3502, 'Kabupaten Ponorogo', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(10, '2026', '2026-S1', 'Jawa Timur', 3502, 'Kabupaten Ponorogo', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(11, '2026', '2026-S1', 'Jawa Timur', 3503, 'Kabupaten Trenggalek', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(12, '2026', '2026-S1', 'Jawa Timur', 3503, 'Kabupaten Trenggalek', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(13, '2026', '2026-S1', 'Jawa Timur', 3503, 'Kabupaten Trenggalek', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(14, '2026', '2026-S1', 'Jawa Timur', 3503, 'Kabupaten Trenggalek', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(15, '2026', '2026-S1', 'Jawa Timur', 3503, 'Kabupaten Trenggalek', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(16, '2026', '2026-S1', 'Jawa Timur', 3504, 'Kabupaten Tulungagung', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(17, '2026', '2026-S1', 'Jawa Timur', 3504, 'Kabupaten Tulungagung', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(18, '2026', '2026-S1', 'Jawa Timur', 3504, 'Kabupaten Tulungagung', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(19, '2026', '2026-S1', 'Jawa Timur', 3504, 'Kabupaten Tulungagung', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(20, '2026', '2026-S1', 'Jawa Timur', 3504, 'Kabupaten Tulungagung', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(21, '2026', '2026-S1', 'Jawa Timur', 3505, 'Kabupaten Blitar', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(22, '2026', '2026-S1', 'Jawa Timur', 3505, 'Kabupaten Blitar', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(23, '2026', '2026-S1', 'Jawa Timur', 3505, 'Kabupaten Blitar', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(24, '2026', '2026-S1', 'Jawa Timur', 3505, 'Kabupaten Blitar', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(25, '2026', '2026-S1', 'Jawa Timur', 3505, 'Kabupaten Blitar', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(26, '2026', '2026-S1', 'Jawa Timur', 3506, 'Kabupaten Kediri', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(27, '2026', '2026-S1', 'Jawa Timur', 3506, 'Kabupaten Kediri', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(28, '2026', '2026-S1', 'Jawa Timur', 3506, 'Kabupaten Kediri', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(29, '2026', '2026-S1', 'Jawa Timur', 3506, 'Kabupaten Kediri', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(30, '2026', '2026-S1', 'Jawa Timur', 3506, 'Kabupaten Kediri', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(31, '2026', '2026-S1', 'Jawa Timur', 3507, 'Kabupaten Malang', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(32, '2026', '2026-S1', 'Jawa Timur', 3507, 'Kabupaten Malang', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(33, '2026', '2026-S1', 'Jawa Timur', 3507, 'Kabupaten Malang', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(34, '2026', '2026-S1', 'Jawa Timur', 3507, 'Kabupaten Malang', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(35, '2026', '2026-S1', 'Jawa Timur', 3507, 'Kabupaten Malang', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(36, '2026', '2026-S1', 'Jawa Timur', 3508, 'Kabupaten Lumajang', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(37, '2026', '2026-S1', 'Jawa Timur', 3508, 'Kabupaten Lumajang', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(38, '2026', '2026-S1', 'Jawa Timur', 3508, 'Kabupaten Lumajang', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(39, '2026', '2026-S1', 'Jawa Timur', 3508, 'Kabupaten Lumajang', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(40, '2026', '2026-S1', 'Jawa Timur', 3508, 'Kabupaten Lumajang', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(41, '2026', '2026-S1', 'Jawa Timur', 3509, 'Kabupaten Jember', 'Tembakau Jawa', 32500, '2026-12-10 04:36:47'),
(42, '2026', '2026-S1', 'Jawa Timur', 3509, 'Kabupaten Jember', 'Tembakau Kasturi', 38500, '2026-12-10 04:36:47'),
(43, '2026', '2026-S1', 'Jawa Timur', 3509, 'Kabupaten Jember', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(44, '2026', '2026-S1', 'Jawa Timur', 3509, 'Kabupaten Jember', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(45, '2026', '2026-S1', 'Jawa Timur', 3509, 'Kabupaten Jember', 'Tembakau White Burley', 57500, '2026-12-10 04:36:47'),
(46, '2026', '2026-S1', 'Jawa Timur', 3510, 'Kabupaten Banyuwangi', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(47, '2026', '2026-S1', 'Jawa Timur', 3510, 'Kabupaten Banyuwangi', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(48, '2026', '2026-S1', 'Jawa Timur', 3510, 'Kabupaten Banyuwangi', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(49, '2026', '2026-S1', 'Jawa Timur', 3510, 'Kabupaten Banyuwangi', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(50, '2026', '2026-S1', 'Jawa Timur', 3510, 'Kabupaten Banyuwangi', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(51, '2026', '2026-S1', 'Jawa Timur', 3511, 'Kabupaten Bondowoso', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(52, '2026', '2026-S1', 'Jawa Timur', 3511, 'Kabupaten Bondowoso', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(53, '2026', '2026-S1', 'Jawa Timur', 3511, 'Kabupaten Bondowoso', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(54, '2026', '2026-S1', 'Jawa Timur', 3511, 'Kabupaten Bondowoso', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(55, '2026', '2026-S1', 'Jawa Timur', 3511, 'Kabupaten Bondowoso', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(56, '2026', '2026-S1', 'Jawa Timur', 3512, 'Kabupaten Situbondo', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(57, '2026', '2026-S1', 'Jawa Timur', 3512, 'Kabupaten Situbondo', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(58, '2026', '2026-S1', 'Jawa Timur', 3512, 'Kabupaten Situbondo', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(59, '2026', '2026-S1', 'Jawa Timur', 3512, 'Kabupaten Situbondo', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(60, '2026', '2026-S1', 'Jawa Timur', 3512, 'Kabupaten Situbondo', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(61, '2026', '2026-S1', 'Jawa Timur', 3513, 'Kabupaten Probolinggo', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(62, '2026', '2026-S1', 'Jawa Timur', 3513, 'Kabupaten Probolinggo', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(63, '2026', '2026-S1', 'Jawa Timur', 3513, 'Kabupaten Probolinggo', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(64, '2026', '2026-S1', 'Jawa Timur', 3513, 'Kabupaten Probolinggo', 'Tembakau Paiton', 35000, '2026-12-10 04:36:47'),
(65, '2026', '2026-S1', 'Jawa Timur', 3513, 'Kabupaten Probolinggo', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(66, '2026', '2026-S1', 'Jawa Timur', 3514, 'Kabupaten Pasuruan', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(67, '2026', '2026-S1', 'Jawa Timur', 3514, 'Kabupaten Pasuruan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(68, '2026', '2026-S1', 'Jawa Timur', 3514, 'Kabupaten Pasuruan', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(69, '2026', '2026-S1', 'Jawa Timur', 3514, 'Kabupaten Pasuruan', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(70, '2026', '2026-S1', 'Jawa Timur', 3514, 'Kabupaten Pasuruan', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(71, '2026', '2026-S1', 'Jawa Timur', 3515, 'Kabupaten Sidoarjo', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(72, '2026', '2026-S1', 'Jawa Timur', 3515, 'Kabupaten Sidoarjo', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(73, '2026', '2026-S1', 'Jawa Timur', 3515, 'Kabupaten Sidoarjo', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(74, '2026', '2026-S1', 'Jawa Timur', 3515, 'Kabupaten Sidoarjo', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(75, '2026', '2026-S1', 'Jawa Timur', 3515, 'Kabupaten Sidoarjo', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(76, '2026', '2026-S1', 'Jawa Timur', 3516, 'Kabupaten Mojokerto', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(77, '2026', '2026-S1', 'Jawa Timur', 3516, 'Kabupaten Mojokerto', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(78, '2026', '2026-S1', 'Jawa Timur', 3516, 'Kabupaten Mojokerto', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(79, '2026', '2026-S1', 'Jawa Timur', 3516, 'Kabupaten Mojokerto', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(80, '2026', '2026-S1', 'Jawa Timur', 3516, 'Kabupaten Mojokerto', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(81, '2026', '2026-S1', 'Jawa Timur', 3517, 'Kabupaten Jombang', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(82, '2026', '2026-S1', 'Jawa Timur', 3517, 'Kabupaten Jombang', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(83, '2026', '2026-S1', 'Jawa Timur', 3517, 'Kabupaten Jombang', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(84, '2026', '2026-S1', 'Jawa Timur', 3517, 'Kabupaten Jombang', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(85, '2026', '2026-S1', 'Jawa Timur', 3517, 'Kabupaten Jombang', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(86, '2026', '2026-S1', 'Jawa Timur', 3518, 'Kabupaten Nganjuk', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(87, '2026', '2026-S1', 'Jawa Timur', 3518, 'Kabupaten Nganjuk', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(88, '2026', '2026-S1', 'Jawa Timur', 3518, 'Kabupaten Nganjuk', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(89, '2026', '2026-S1', 'Jawa Timur', 3518, 'Kabupaten Nganjuk', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(90, '2026', '2026-S1', 'Jawa Timur', 3518, 'Kabupaten Nganjuk', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(91, '2026', '2026-S1', 'Jawa Timur', 3519, 'Kabupaten Madiun', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(92, '2026', '2026-S1', 'Jawa Timur', 3519, 'Kabupaten Madiun', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(93, '2026', '2026-S1', 'Jawa Timur', 3519, 'Kabupaten Madiun', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(94, '2026', '2026-S1', 'Jawa Timur', 3519, 'Kabupaten Madiun', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(95, '2026', '2026-S1', 'Jawa Timur', 3519, 'Kabupaten Madiun', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(96, '2026', '2026-S1', 'Jawa Timur', 3520, 'Kabupaten Magetan', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(97, '2026', '2026-S1', 'Jawa Timur', 3520, 'Kabupaten Magetan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(98, '2026', '2026-S1', 'Jawa Timur', 3520, 'Kabupaten Magetan', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(99, '2026', '2026-S1', 'Jawa Timur', 3520, 'Kabupaten Magetan', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(100, '2026', '2026-S1', 'Jawa Timur', 3520, 'Kabupaten Magetan', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(101, '2026', '2026-S1', 'Jawa Timur', 3521, 'Kabupaten Ngawi', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(102, '2026', '2026-S1', 'Jawa Timur', 3521, 'Kabupaten Ngawi', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(103, '2026', '2026-S1', 'Jawa Timur', 3521, 'Kabupaten Ngawi', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(104, '2026', '2026-S1', 'Jawa Timur', 3521, 'Kabupaten Ngawi', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(105, '2026', '2026-S1', 'Jawa Timur', 3521, 'Kabupaten Ngawi', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(106, '2026', '2026-S1', 'Jawa Timur', 3522, 'Kabupaten Bojonegoro', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(107, '2026', '2026-S1', 'Jawa Timur', 3522, 'Kabupaten Bojonegoro', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(108, '2026', '2026-S1', 'Jawa Timur', 3522, 'Kabupaten Bojonegoro', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(109, '2026', '2026-S1', 'Jawa Timur', 3522, 'Kabupaten Bojonegoro', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(110, '2026', '2026-S1', 'Jawa Timur', 3522, 'Kabupaten Bojonegoro', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(111, '2026', '2026-S1', 'Jawa Timur', 3523, 'Kabupaten Tuban', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(112, '2026', '2026-S1', 'Jawa Timur', 3523, 'Kabupaten Tuban', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(113, '2026', '2026-S1', 'Jawa Timur', 3523, 'Kabupaten Tuban', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(114, '2026', '2026-S1', 'Jawa Timur', 3523, 'Kabupaten Tuban', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(115, '2026', '2026-S1', 'Jawa Timur', 3523, 'Kabupaten Tuban', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(116, '2026', '2026-S1', 'Jawa Timur', 3524, 'Kabupaten Lamongan', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(117, '2026', '2026-S1', 'Jawa Timur', 3524, 'Kabupaten Lamongan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(118, '2026', '2026-S1', 'Jawa Timur', 3524, 'Kabupaten Lamongan', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(119, '2026', '2026-S1', 'Jawa Timur', 3524, 'Kabupaten Lamongan', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(120, '2026', '2026-S1', 'Jawa Timur', 3524, 'Kabupaten Lamongan', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(121, '2026', '2026-S1', 'Jawa Timur', 3525, 'Kabupaten Gresik', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(122, '2026', '2026-S1', 'Jawa Timur', 3525, 'Kabupaten Gresik', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(123, '2026', '2026-S1', 'Jawa Timur', 3525, 'Kabupaten Gresik', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(124, '2026', '2026-S1', 'Jawa Timur', 3525, 'Kabupaten Gresik', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(125, '2026', '2026-S1', 'Jawa Timur', 3525, 'Kabupaten Gresik', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(126, '2026', '2026-S1', 'Jawa Timur', 3526, 'Kabupaten Bangkalan', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(127, '2026', '2026-S1', 'Jawa Timur', 3526, 'Kabupaten Bangkalan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(128, '2026', '2026-S1', 'Jawa Timur', 3526, 'Kabupaten Bangkalan', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(129, '2026', '2026-S1', 'Jawa Timur', 3526, 'Kabupaten Bangkalan', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(130, '2026', '2026-S1', 'Jawa Timur', 3526, 'Kabupaten Bangkalan', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(131, '2026', '2026-S1', 'Jawa Timur', 3527, 'Kabupaten Sampang', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(132, '2026', '2026-S1', 'Jawa Timur', 3527, 'Kabupaten Sampang', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(133, '2026', '2026-S1', 'Jawa Timur', 3527, 'Kabupaten Sampang', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(134, '2026', '2026-S1', 'Jawa Timur', 3527, 'Kabupaten Sampang', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(135, '2026', '2026-S1', 'Jawa Timur', 3527, 'Kabupaten Sampang', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(136, '2026', '2026-S1', 'Jawa Timur', 3528, 'Kabupaten Pamekasan', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(137, '2026', '2026-S1', 'Jawa Timur', 3528, 'Kabupaten Pamekasan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(138, '2026', '2026-S1', 'Jawa Timur', 3528, 'Kabupaten Pamekasan', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(139, '2026', '2026-S1', 'Jawa Timur', 3528, 'Kabupaten Pamekasan', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(140, '2026', '2026-S1', 'Jawa Timur', 3528, 'Kabupaten Pamekasan', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(141, '2026', '2026-S1', 'Jawa Timur', 3529, 'Kabupaten Sumenep', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(142, '2026', '2026-S1', 'Jawa Timur', 3529, 'Kabupaten Sumenep', 'Tembakau Kasturi', 29500, '2026-12-10 04:36:47'),
(143, '2026', '2026-S1', 'Jawa Timur', 3529, 'Kabupaten Sumenep', 'Tembakau Madura', 32500, '2026-12-10 04:36:47'),
(144, '2026', '2026-S1', 'Jawa Timur', 3529, 'Kabupaten Sumenep', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(145, '2026', '2026-S1', 'Jawa Timur', 3529, 'Kabupaten Sumenep', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(146, '2026', '2026-S1', 'Jawa Timur', 3571, 'Kota Kediri', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(147, '2026', '2026-S1', 'Jawa Timur', 3571, 'Kota Kediri', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(148, '2026', '2026-S1', 'Jawa Timur', 3571, 'Kota Kediri', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(149, '2026', '2026-S1', 'Jawa Timur', 3571, 'Kota Kediri', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(150, '2026', '2026-S1', 'Jawa Timur', 3571, 'Kota Kediri', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(151, '2026', '2026-S1', 'Jawa Timur', 3572, 'Kota Blitar', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(152, '2026', '2026-S1', 'Jawa Timur', 3572, 'Kota Blitar', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(153, '2026', '2026-S1', 'Jawa Timur', 3572, 'Kota Blitar', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(154, '2026', '2026-S1', 'Jawa Timur', 3572, 'Kota Blitar', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(155, '2026', '2026-S1', 'Jawa Timur', 3572, 'Kota Blitar', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(156, '2026', '2026-S1', 'Jawa Timur', 3573, 'Kota Malang', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(157, '2026', '2026-S1', 'Jawa Timur', 3573, 'Kota Malang', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(158, '2026', '2026-S1', 'Jawa Timur', 3573, 'Kota Malang', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(159, '2026', '2026-S1', 'Jawa Timur', 3573, 'Kota Malang', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(160, '2026', '2026-S1', 'Jawa Timur', 3573, 'Kota Malang', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(161, '2026', '2026-S1', 'Jawa Timur', 3574, 'Kota Probolinggo', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(162, '2026', '2026-S1', 'Jawa Timur', 3574, 'Kota Probolinggo', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(163, '2026', '2026-S1', 'Jawa Timur', 3574, 'Kota Probolinggo', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(164, '2026', '2026-S1', 'Jawa Timur', 3574, 'Kota Probolinggo', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(165, '2026', '2026-S1', 'Jawa Timur', 3574, 'Kota Probolinggo', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(166, '2026', '2026-S1', 'Jawa Timur', 3575, 'Kota Pasuruan', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(167, '2026', '2026-S1', 'Jawa Timur', 3575, 'Kota Pasuruan', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(168, '2026', '2026-S1', 'Jawa Timur', 3575, 'Kota Pasuruan', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(169, '2026', '2026-S1', 'Jawa Timur', 3575, 'Kota Pasuruan', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(170, '2026', '2026-S1', 'Jawa Timur', 3575, 'Kota Pasuruan', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(171, '2026', '2026-S1', 'Jawa Timur', 3576, 'Kota Mojokerto', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(172, '2026', '2026-S1', 'Jawa Timur', 3576, 'Kota Mojokerto', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(173, '2026', '2026-S1', 'Jawa Timur', 3576, 'Kota Mojokerto', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(174, '2026', '2026-S1', 'Jawa Timur', 3576, 'Kota Mojokerto', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(175, '2026', '2026-S1', 'Jawa Timur', 3576, 'Kota Mojokerto', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(176, '2026', '2026-S1', 'Jawa Timur', 3577, 'Kota Madiun', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(177, '2026', '2026-S1', 'Jawa Timur', 3577, 'Kota Madiun', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(178, '2026', '2026-S1', 'Jawa Timur', 3577, 'Kota Madiun', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(179, '2026', '2026-S1', 'Jawa Timur', 3577, 'Kota Madiun', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(180, '2026', '2026-S1', 'Jawa Timur', 3577, 'Kota Madiun', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(181, '2026', '2026-S1', 'Jawa Timur', 3578, 'Kota Surabaya', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(182, '2026', '2026-S1', 'Jawa Timur', 3578, 'Kota Surabaya', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(183, '2026', '2026-S1', 'Jawa Timur', 3578, 'Kota Surabaya', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(184, '2026', '2026-S1', 'Jawa Timur', 3578, 'Kota Surabaya', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(185, '2026', '2026-S1', 'Jawa Timur', 3578, 'Kota Surabaya', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47'),
(186, '2026', '2026-S1', 'Jawa Timur', 3579, 'Kota Batu', 'Tembakau Jawa', 27650, '2026-12-10 04:36:47'),
(187, '2026', '2026-S1', 'Jawa Timur', 3579, 'Kota Batu', 'Tembakau Kasturi', 33900, '2026-12-10 04:36:47'),
(188, '2026', '2026-S1', 'Jawa Timur', 3579, 'Kota Batu', 'Tembakau Madura', 28650, '2026-12-10 04:36:47'),
(189, '2026', '2026-S1', 'Jawa Timur', 3579, 'Kota Batu', 'Tembakau Paiton', 29700, '2026-12-10 04:36:47'),
(190, '2026', '2026-S1', 'Jawa Timur', 3579, 'Kota Batu', 'Tembakau White Burley', 43300, '2026-12-10 04:36:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `order_code` varchar(50) NOT NULL,
  `total_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` enum('menunggu','dibayar','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `ordered_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_kg` decimal(12,2) NOT NULL,
  `price_per_kg` decimal(12,2) NOT NULL,
  `subtotal` decimal(14,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `method` varchar(50) NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `status` enum('pending','berhasil','gagal') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `grade` enum('A','B','C') NOT NULL DEFAULT 'B',
  `price_per_kg` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `buyer_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `shipments`
--

CREATE TABLE `shipments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `courier` varchar(100) DEFAULT NULL,
  `tracking_no` varchar(100) DEFAULT NULL,
  `status` enum('diproses','dikirim','diterima') NOT NULL DEFAULT 'diproses',
  `delivered_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stocks`
--

CREATE TABLE `stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity_kg` decimal(12,2) NOT NULL,
  `harvest_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('petani','pengepul','pabrik','admin') NOT NULL DEFAULT 'petani',
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Admin TEMBAKU', 'admin@tembaku.test', '$2y$12$Lnt3F8U04NIFgAR3Y92adeMwsBoCiv1udRnQQguR6qJb1OvAsZ5sa', 'admin', '081200000001', 'Surabaya, Jawa Timur', '2026-05-01 01:00:00', '2026-11-23 03:54:09'),
(2, 'Pak Slamet', 'slamet@tembaku.test', '$2y$12$U62j/97leYDUMU/vi.HhOeBqeEQAm1XW8gRkyV/PdiQTuySjT6lLC', 'petani', '081200000002', 'Pamekasan, Madura', '2026-05-01 01:00:00', '2026-12-04 20:42:54'),
(3, 'Pak Hasan', 'hasan@tembaku.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petani', '081200000003', 'Sumenep, Madura', '2026-05-01 01:00:00', '2026-05-01 01:00:00'),
(4, 'Bu Sumiati', 'sumiati@tembaku.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petani', '081200000004', 'Temanggung, Jawa Tengah', '2026-05-01 01:00:00', '2026-05-01 01:00:00'),
(5, 'Pak Karto', 'karto@tembaku.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'petani', '081200000005', 'Bojonegoro, Jawa Timur', '2026-05-01 01:00:00', '2026-05-01 01:00:00'),
(6, 'UD Tani Makmur', 'tanimakmur@tembaku.test', '$2y$12$5ne6LpQTMtvEN4mmMK6AburOcducb9cAJb36EV7c6jJcVzTBEyhme', 'pengepul', '081200000006', 'Pamekasan, Madura', '2026-05-01 01:00:00', '2026-12-05 01:09:51'),
(7, 'CV Sumber Daun', 'sumberdaun@tembaku.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengepul', '081200000007', 'Jember, Jawa Timur', '2026-05-01 01:00:00', '2026-05-01 01:00:00'),
(8, 'UD Rajawali', 'rajawali@tembaku.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengepul', '081200000008', 'Temanggung, Jawa Tengah', '2026-05-01 01:00:00', '2026-05-01 01:00:00'),
(9, 'PT Nusantara Rokok', 'nusantara@tembaku.test', '$2y$12$subthsmdX.9gFD.d1.E4HuFKx46oY4ZO8.HIqc7Jxq5LDGto7eHyK', 'pabrik', '081200000009', 'Kudus, Jawa Tengah', '2026-05-01 01:00:00', '2026-11-23 19:39:29'),
(10, 'PT Gudang Kretek', 'gudangkretek@tembaku.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pabrik', '081200000010', 'Malang, Jawa Timur', '2026-05-01 01:00:00', '2026-05-01 01:00:00'),
(11, 'aidil bakaro', 'aidil@gmail.com', '$2y$12$XWufiH4wwv1ZyXMhw2pAMe3pMv2CXzZcQEq7cqGxAFNrb4IlsRWuS', 'pabrik', '0812839284982', 'jl.buddagan', '2026-12-06 23:29:27', '2026-12-06 23:29:27');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `harga_tembakau_jatim`
--
ALTER TABLE `harga_tembakau_jatim`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_kab_var` (`kabupaten_kota`,`varietas_tembakau`),
  ADD KEY `idx_periode` (`periode`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD KEY `orders_buyer_id_foreign` (`buyer_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_order_id_unique` (`order_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_seller_id_foreign` (`seller_id`);

--
-- Indeks untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_reviews_order_product_unique` (`order_id`,`product_id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`),
  ADD KEY `product_reviews_buyer_id_foreign` (`buyer_id`);

--
-- Indeks untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shipments_order_id_unique` (`order_id`);

--
-- Indeks untuk tabel `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stocks_product_id_foreign` (`product_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `harga_tembakau_jatim`
--
ALTER TABLE `harga_tembakau_jatim`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=191;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stocks`
--
ALTER TABLE `stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_buyer_id_foreign` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `shipments`
--
ALTER TABLE `shipments`
  ADD CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stocks`
--
ALTER TABLE `stocks`
  ADD CONSTRAINT `stocks_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
