-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 18, 2026 at 12:04 PM
-- Server version: 11.4.12-MariaDB-cll-lve
-- PHP Version: 8.4.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `misn5327_misihbatik`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `isi_berita` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `keterangan`, `isi_berita`, `gambar`, `status`, `created_at`) VALUES
(1, 'Berita Soal Product 1', 'Berita Ini merupakan testing pertama', '<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur?</p>\r\n', '2e8b8f2bef5d229ad1622e96151af648.png', 1, '2024-05-15 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `idcart` int(11) NOT NULL,
  `idproduct` int(11) DEFAULT NULL,
  `idcustomer` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `create_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`idcart`, `idproduct`, `idcustomer`, `keterangan`, `jumlah`, `status`, `create_at`) VALUES
(1, 4, 3, 'keterangan', 3, 1, '2025-07-31 01:29:00'),
(2, 6, 3, 'Produk Dua', 2, 1, '2025-07-31 01:29:37'),
(3, 4, 3, 'Baju batik', 2, 1, '2025-07-31 11:15:19'),
(4, 4, 4, 'aaaa', 8, 1, '2025-08-01 13:43:13'),
(13, 10, 3, 'pesan batik', 5, 0, '2025-09-06 09:26:13'),
(14, 4, 3, '', 1, 0, '2025-09-06 09:28:28'),
(17, 0, 14, NULL, NULL, 0, '2025-09-19 23:44:20'),
(18, 0, 15, NULL, NULL, 0, '2025-09-25 01:24:08'),
(19, 0, 16, NULL, NULL, 0, '2025-09-26 22:21:04'),
(20, 0, 17, NULL, NULL, 0, '2025-09-30 00:25:33'),
(21, 0, 18, NULL, NULL, 0, '2025-10-04 23:55:42'),
(22, 0, 19, NULL, NULL, 0, '2025-10-09 00:17:25'),
(23, 0, 20, NULL, NULL, 0, '2025-10-10 03:03:46'),
(24, 0, 21, NULL, NULL, 0, '2025-10-15 00:41:52'),
(25, 0, 22, NULL, NULL, 0, '2025-10-20 15:03:11'),
(26, 0, 23, NULL, NULL, 0, '2025-10-21 01:01:38'),
(27, 0, 24, NULL, NULL, 0, '2025-10-25 00:01:07'),
(28, 0, 25, NULL, NULL, 0, '2025-10-30 01:00:24'),
(29, 0, 26, NULL, NULL, 0, '2025-11-03 23:39:23'),
(30, 0, 27, NULL, NULL, 0, '2025-11-06 01:18:02'),
(31, 0, 28, NULL, NULL, 0, '2025-11-09 15:36:02'),
(32, 0, 29, NULL, NULL, 0, '2025-11-11 12:07:58'),
(33, 0, 30, NULL, NULL, 0, '2025-11-12 15:54:52'),
(34, 0, 31, NULL, NULL, 0, '2025-11-17 19:25:43'),
(35, 0, 32, NULL, NULL, 0, '2025-11-22 05:47:45'),
(36, 0, 33, NULL, NULL, 0, '2025-11-27 07:23:48'),
(37, 0, 34, NULL, NULL, 0, '2025-11-28 20:08:09'),
(38, 0, 35, NULL, NULL, 0, '2025-11-29 12:40:11'),
(39, 0, 36, NULL, NULL, 0, '2025-12-02 02:40:41'),
(40, 0, 37, NULL, NULL, 0, '2025-12-07 05:32:48'),
(41, 0, 38, NULL, NULL, 0, '2025-12-10 19:36:02'),
(42, 0, 39, NULL, NULL, 0, '2025-12-11 18:17:35'),
(43, 0, 40, NULL, NULL, 0, '2025-12-17 06:14:03'),
(44, 0, 41, NULL, NULL, 0, '2025-12-23 14:59:29'),
(45, 0, 42, NULL, NULL, 0, '2025-12-27 03:40:15'),
(46, 0, 43, NULL, NULL, 0, '2026-01-04 14:01:00'),
(47, 0, 44, NULL, NULL, 0, '2026-01-10 00:48:55'),
(48, 0, 45, NULL, NULL, 0, '2026-01-16 12:03:51'),
(49, 0, 46, NULL, NULL, 0, '2026-01-24 04:31:55'),
(50, 0, 47, NULL, NULL, 0, '2026-01-28 08:50:25'),
(51, 0, 48, NULL, NULL, 0, '2026-02-01 07:29:53'),
(52, 0, 49, NULL, NULL, 0, '2026-02-07 05:15:05'),
(53, 0, 50, NULL, NULL, 0, '2026-02-10 15:56:57'),
(54, 0, 51, NULL, NULL, 0, '2026-02-21 05:46:42'),
(55, 0, 52, NULL, NULL, 0, '2026-02-23 02:24:45'),
(56, 0, 53, NULL, NULL, 0, '2026-02-28 02:13:24'),
(57, 0, 54, NULL, NULL, 0, '2026-03-07 03:27:56'),
(58, 0, 55, NULL, NULL, 0, '2026-03-08 20:49:43'),
(59, 0, 56, NULL, NULL, 0, '2026-03-10 13:18:12'),
(60, 5, 57, 'Tidak ada ', 2, 0, '2026-03-20 09:12:49'),
(61, 0, 58, NULL, NULL, 0, '2026-03-21 08:58:17'),
(62, 9, 59, 'Gagah', 1, 0, '2026-03-24 09:44:53'),
(63, 0, 60, NULL, NULL, 0, '2026-03-28 01:30:48'),
(64, 0, 61, NULL, NULL, 0, '2026-04-03 17:08:43'),
(65, 0, 62, NULL, NULL, 0, '2026-04-04 00:55:24'),
(66, 0, 63, NULL, NULL, 0, '2026-04-11 01:34:05'),
(67, 0, 64, NULL, NULL, 0, '2026-04-16 19:32:22'),
(68, 0, 65, NULL, NULL, 0, '2026-04-18 00:29:32'),
(69, 0, 66, NULL, NULL, 0, '2026-05-09 21:45:25'),
(70, 0, 67, NULL, NULL, 0, '2026-05-18 11:06:28'),
(71, 0, 68, NULL, NULL, 0, '2026-05-26 12:02:03'),
(72, 0, 69, NULL, NULL, 0, '2026-06-03 09:32:52'),
(73, 0, 70, NULL, NULL, 0, '2026-06-10 12:24:59'),
(74, 0, 71, NULL, NULL, 0, '2026-06-13 10:56:58'),
(75, 0, 72, NULL, NULL, 0, '2026-06-18 11:50:52'),
(76, 0, 73, NULL, NULL, 0, '2026-06-20 01:59:20'),
(77, 0, 74, NULL, NULL, 0, '2026-06-30 19:49:04'),
(78, 0, 75, NULL, NULL, 0, '2026-07-11 01:41:53'),
(79, 0, 76, NULL, NULL, 0, '2026-07-11 17:56:24'),
(80, 0, 77, NULL, NULL, 0, '2026-07-11 20:21:51'),
(81, 0, 78, NULL, NULL, 0, '2026-07-16 21:07:13'),
(82, 0, 79, NULL, NULL, 0, '2026-07-18 01:19:23'),
(83, 0, 80, NULL, NULL, 0, '2026-07-25 01:39:24'),
(84, 0, 81, NULL, NULL, 0, '2026-07-27 23:35:34'),
(85, 0, 82, NULL, NULL, 0, '2026-07-29 13:45:42');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `whatsapp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `maps` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `email`, `telepon`, `whatsapp`, `alamat`, `maps`, `status`, `created_at`) VALUES
(1, 'misihbatikbakaran@gmailcom', '085225657417', '085225657417', 'Bakaran Kulon, Kec. Juwana, Kabupaten Pati, Jawa Tengah', 'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d1903.0810059411547!2d111.12294839532031!3d-6.705776089557568!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwNDInMjAuNCJTIDExMcKwMDcnMjcuNyJF!5e0!3m2!1sid!2sid!4v1754533130670!5m2!1sid!2sid                                            ', 1, '2023-11-15 14:35:45');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `idcustomer` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `nohp` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `create_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`idcustomer`, `nama`, `alamat`, `nohp`, `email`, `create_at`) VALUES
(1, 'Bayu Sukma', 'PT. Indo Buana Semesta  Jl. Soekarno Hatta No 45  Semarang, Jawa Tengah  Indonesia Raya', '0895342986596', 'bayusukma@gmail.com', '2024-07-08 08:13:06'),
(2, 'Ali', 'PT. Indo Buana Semesta  Jl. Soekarno Hatta No 45  Semarang, Jawa Tengah  Indonesia Raya', '08980173873', 'alifirdaus@gmail.com', '2024-07-09 02:26:21'),
(3, 'Yudha', 'Kudus', '085640212924', 'dianaumk@umk.ac.id', '2025-07-31 01:29:00'),
(4, 'aaaa', 'aaa', 'aaaa', 'aaa', '2025-08-01 13:43:13'),
(5, NULL, NULL, NULL, NULL, '2025-08-07 05:12:05'),
(6, NULL, NULL, NULL, NULL, '2025-08-12 04:47:59'),
(7, NULL, NULL, NULL, NULL, '2025-08-17 04:44:05'),
(8, NULL, NULL, NULL, NULL, '2025-08-17 13:47:22'),
(9, NULL, NULL, NULL, NULL, '2025-08-22 06:58:29'),
(10, NULL, NULL, NULL, NULL, '2025-08-31 00:24:35'),
(11, NULL, NULL, NULL, NULL, '2025-09-05 00:09:44'),
(12, NULL, NULL, NULL, NULL, '2025-09-10 08:28:48'),
(13, NULL, NULL, NULL, NULL, '2025-09-15 01:02:40'),
(14, NULL, NULL, NULL, NULL, '2025-09-19 23:44:20'),
(15, NULL, NULL, NULL, NULL, '2025-09-25 01:24:08'),
(16, NULL, NULL, NULL, NULL, '2025-09-26 22:21:04'),
(17, NULL, NULL, NULL, NULL, '2025-09-30 00:25:33'),
(18, NULL, NULL, NULL, NULL, '2025-10-04 23:55:42'),
(19, NULL, NULL, NULL, NULL, '2025-10-09 00:17:25'),
(20, NULL, NULL, NULL, NULL, '2025-10-10 03:03:46'),
(21, NULL, NULL, NULL, NULL, '2025-10-15 00:41:52'),
(22, NULL, NULL, NULL, NULL, '2025-10-20 15:03:11'),
(23, NULL, NULL, NULL, NULL, '2025-10-21 01:01:38'),
(24, NULL, NULL, NULL, NULL, '2025-10-25 00:01:07'),
(25, NULL, NULL, NULL, NULL, '2025-10-30 01:00:24'),
(26, NULL, NULL, NULL, NULL, '2025-11-03 23:39:23'),
(27, NULL, NULL, NULL, NULL, '2025-11-06 01:18:02'),
(28, NULL, NULL, NULL, NULL, '2025-11-09 15:36:02'),
(29, NULL, NULL, NULL, NULL, '2025-11-11 12:07:58'),
(30, NULL, NULL, NULL, NULL, '2025-11-12 15:54:52'),
(31, NULL, NULL, NULL, NULL, '2025-11-17 19:25:43'),
(32, NULL, NULL, NULL, NULL, '2025-11-22 05:47:45'),
(33, NULL, NULL, NULL, NULL, '2025-11-27 07:23:48'),
(34, NULL, NULL, NULL, NULL, '2025-11-28 20:08:09'),
(35, NULL, NULL, NULL, NULL, '2025-11-29 12:40:11'),
(36, NULL, NULL, NULL, NULL, '2025-12-02 02:40:41'),
(37, NULL, NULL, NULL, NULL, '2025-12-07 05:32:48'),
(38, NULL, NULL, NULL, NULL, '2025-12-10 19:36:02'),
(39, NULL, NULL, NULL, NULL, '2025-12-11 18:17:35'),
(40, NULL, NULL, NULL, NULL, '2025-12-17 06:14:03'),
(41, NULL, NULL, NULL, NULL, '2025-12-23 14:59:29'),
(42, NULL, NULL, NULL, NULL, '2025-12-27 03:40:15'),
(43, NULL, NULL, NULL, NULL, '2026-01-04 14:01:00'),
(44, NULL, NULL, NULL, NULL, '2026-01-10 00:48:55'),
(45, NULL, NULL, NULL, NULL, '2026-01-16 12:03:51'),
(46, NULL, NULL, NULL, NULL, '2026-01-24 04:31:55'),
(47, NULL, NULL, NULL, NULL, '2026-01-28 08:50:25'),
(48, NULL, NULL, NULL, NULL, '2026-02-01 07:29:53'),
(49, NULL, NULL, NULL, NULL, '2026-02-07 05:15:05'),
(50, NULL, NULL, NULL, NULL, '2026-02-10 15:56:57'),
(51, NULL, NULL, NULL, NULL, '2026-02-21 05:46:42'),
(52, NULL, NULL, NULL, NULL, '2026-02-23 02:24:45'),
(53, NULL, NULL, NULL, NULL, '2026-02-28 02:13:24'),
(54, NULL, NULL, NULL, NULL, '2026-03-07 03:27:56'),
(55, NULL, NULL, NULL, NULL, '2026-03-08 20:49:43'),
(56, NULL, NULL, NULL, NULL, '2026-03-10 13:18:12'),
(57, 'Saya Sendiri', 'Jauh', '08317376229', 'dhan@gmail.com', '2026-03-20 09:12:49'),
(58, NULL, NULL, NULL, NULL, '2026-03-21 08:58:17'),
(59, 'Shss', 'Nss', 'Bssb', 'Nds', '2026-03-24 09:44:53'),
(60, NULL, NULL, NULL, NULL, '2026-03-28 01:30:48'),
(61, NULL, NULL, NULL, NULL, '2026-04-03 17:08:43'),
(62, NULL, NULL, NULL, NULL, '2026-04-04 00:55:24'),
(63, NULL, NULL, NULL, NULL, '2026-04-11 01:34:05'),
(64, NULL, NULL, NULL, NULL, '2026-04-16 19:32:22'),
(65, NULL, NULL, NULL, NULL, '2026-04-18 00:29:32'),
(66, NULL, NULL, NULL, NULL, '2026-05-09 21:45:25'),
(67, NULL, NULL, NULL, NULL, '2026-05-18 11:06:28'),
(68, NULL, NULL, NULL, NULL, '2026-05-26 12:02:03'),
(69, NULL, NULL, NULL, NULL, '2026-06-03 09:32:52'),
(70, NULL, NULL, NULL, NULL, '2026-06-10 12:24:59'),
(71, NULL, NULL, NULL, NULL, '2026-06-13 10:56:58'),
(72, NULL, NULL, NULL, NULL, '2026-06-18 11:50:52'),
(73, NULL, NULL, NULL, NULL, '2026-06-20 01:59:20'),
(74, NULL, NULL, NULL, NULL, '2026-06-30 19:49:04'),
(75, NULL, NULL, NULL, NULL, '2026-07-11 01:41:53'),
(76, NULL, NULL, NULL, NULL, '2026-07-11 17:56:24'),
(77, NULL, NULL, NULL, NULL, '2026-07-11 20:21:51'),
(78, NULL, NULL, NULL, NULL, '2026-07-16 21:07:13'),
(79, NULL, NULL, NULL, NULL, '2026-07-18 01:19:23'),
(80, NULL, NULL, NULL, NULL, '2026-07-25 01:39:24'),
(81, NULL, NULL, NULL, NULL, '2026-07-27 23:35:34'),
(82, NULL, NULL, NULL, NULL, '2026-07-29 13:45:42');

-- --------------------------------------------------------

--
-- Table structure for table `foto_product`
--

CREATE TABLE `foto_product` (
  `id` int(11) NOT NULL,
  `idproduct` int(11) NOT NULL,
  `gambar` text NOT NULL,
  `status` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foto_product`
--

INSERT INTO `foto_product` (`id`, `idproduct`, `gambar`, `status`) VALUES
(1, 1, 'FotoProduct1_0_30072025.jpg', 1),
(2, 1, 'FotoProduct1_1_30072025.jpg', 1),
(3, 2, 'FotoProduct2_0_31072025.jpg', 1),
(4, 4, 'FotoProduct_c3VwcDBydGJ5X3BzMV9La05fVV9NX0s0_01082025.jpeg', 1),
(5, 5, 'FotoProduct5_0_05082025.jpg', 1),
(6, 5, 'FotoProduct5_0_050820251.jpg', 1),
(7, 6, 'FotoProduct6_0_05082025.jpg', 1),
(8, 6, 'FotoProduct6_0_050820251.jpg', 1),
(9, 7, 'FotoProduct7_0_05082025.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `keuntungan`
--

CREATE TABLE `keuntungan` (
  `id` int(11) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `status` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `caption` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` varchar(20) DEFAULT NULL,
  `thumbnail` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `nama`, `caption`, `deskripsi`, `harga`, `thumbnail`, `status`) VALUES
(4, 'Batik Mina Tani Kuning', 'batik Mina tani Kuning perpaduan antara warna kuni', '<p>batik Mina tani Kuning perpaduan antara warna kuning, hijau dan merah</p>\r\n', '190', '6d8b5553e057e8282e77feeea199a872.jpeg', 1),
(5, 'Batik Parang Liris Juwana', 'Batik Bakaran Parang Liris Juwana', '<p>Batik Bakaran Parang Liris Juwana&quot; memadukan keanggunan motif Parang, yang melambangkan kekuatan dan kesinambungan, dengan hiasan bunga-bunga kecil yang indah. Perpaduan motif klasik Parang dengan sentuhan modern dari bunga-bunga berwarna-warni menciptakan harmoni yang sempurna. Batik ini adalah pilihan tepat bagi mereka yang menghargai nilai-nilai tradisi namun tetap ingin tampil modis.</p>\r\n', '200000', '191ea0d7e6579cca12c819600a7b6458.jpg', 1),
(6, 'Batik Bakaran Sawung Galak', 'Batik dengan motif burung', '<p>Batik Bakaran Sawung Galak menampilkan motif burung yang dinamis, dikombinasikan dengan sentuhan bunga-bunga yang ceria. Kombinasi warna yang berani pada latar hijau atau merah tua menciptakan kesan unik dan penuh semangat. Batik ini mencerminkan keindahan alam dan kearifan lokal Juwana, Pati.</p>\r\n', '200000', '494289dfa56bba575775f4d4ea415137.jpg', 1),
(7, 'Batik Kembang Cempaka', 'Batik dengan motif bunga  yang anggun', '<p>Batik Bakaran Kembang Setaman, menonjolkan motif bunga kecil yang tersebar anggun, dihiasi dengan titik-titik (isen-isen) yang halus. Latar belakang hitam pekat memberikan kesan elegan dan modern, sementara motif bunga berwarna cerah menambah kelembutan. Batik ini cocok untuk acara formal maupun santai, menunjukkan pesona klasik dengan sentuhan kontemporer.</p>\r\n', '200000', '237fec87862af2a793ff133fbaef14f3.jpg', 1),
(8, 'Batik Melati Kecer', 'Elegan dan abadi. Batik Bakaran Melati Kecer', '<p>Batik Bakaran dengan motif &quot;Melati Kecer&quot; adalah salah satu batik tulis khas Juwana, Pati, Jawa Tengah. Batik ini memiliki motif bunga melati yang disederhanakan (kecer) dengan latar belakang hitam pekat, melambangkan keanggunan, kesederhanaan, dan kekuatan. Batik ini dibuat secara tradisional, menunjukkan warisan budaya yang kaya dari daerah pesisir utara Jawa.</p>\r\n', '180000', '996dacf3f828b7339d5d49f79d709899.jpeg', 1),
(9, 'Batik Rona Segara Bakaran', 'Batik Bakaran Rona Segara, keindahan lautan Juwana', '<p>Batik Bakaran Serat Bahari adalah representasi visual dari keindahan pesisir Juwana. Warna dasar birunya yang dalam mengingatkan pada ketenangan laut, sementara motif bunga berwarna-warni yang cerah seperti merah, kuning, dan hijau memberikan sentuhan yang hidup dan dinamis. Motif-motif ini disusun secara simetris namun tetap terlihat alami, seolah-olah menggambarkan kehidupan flora yang mekar di dasar samudra. Batik ini dibuat dengan penuh ketelitian, mencerminkan keterampilan turun-temurun dari para pengrajin Bakaran, Juwana, Pati. Setiap goresan canting dan tetesan malam adalah bukti dari dedikasi mereka. Dengan nuansa yang cerah namun tetap berkarakter, batik ini sangat cocok untuk berbagai acara, dari santai hingga semi-formal, dan akan menambahkan sentuhan pesona budaya yang unik pada penampilan Anda. Batik ini tidak hanya sebuah pakaian, tetapi juga cerita tentang keindahan alam dan warisan seni dari Pati.</p>\r\n', '200000', '2dfdb91a8309986309aefc11e534f92f.jpeg', 1),
(10, 'Rawan cukrak cantik', 'Batik Rawan Cukraak catik', '<p>Batik Rawan Cukrak Cantik adalah batik tulis yang memancarkan kesan ceria dan penuh energi. Motif utamanya adalah bunga-bunga berwarna-warni cerah seperti kuning, ungu, dan oranye yang disusun secara artistik di atas latar belakang hitam. Latar belakangnya dihiasi dengan pola garis-garis halus yang memberi kesan dinamis seperti gelombang. Perpaduan warna kontras ini membuat batik ini terlihat modern sekaligus elegan, cocok untuk mereka yang menyukai gaya unik dan berani.</p>\r\n', '190000', '8aa5859345156dcfc5591488893ce9e9.jpeg', 1),
(11, 'Batik Jambu mete', 'Batik Jambu Mete', '<p>Batik Jambu Mete adalah batik tulis yang menonjolkan motif buah dan daun jambu mete yang khas. Desainnya unik dengan latar belakang yang memiliki efek retak-retak (pecah) berwarna cokelat muda, memberikan kesan artistik dan vintage. Motif utama berupa buah jambu mete dan bunga-bunga berwarna merah dan hitam tersebar di atasnya, menciptakan perpaduan warna yang menarik. Batik ini memberikan kesan tradisional yang kuat namun tetap otentik dan berani.</p>\r\n', '140000', '80885d96755314b8be33a87ca47c3646.jpeg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product_old`
--

CREATE TABLE `product_old` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `caption` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `thumbnail` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_old`
--

INSERT INTO `product_old` (`id`, `nama`, `caption`, `deskripsi`, `thumbnail`, `status`) VALUES
(1, 'Jasmine Regency 1 Testing', 'Perumahan Terbaru Dengan Konsep Living Home', '<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don&#39;t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn&#39;t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc</p>\r\n', 'b0a44dfcbd8e6f57556898f3a44fa8bb.png', 1),
(2, 'Jasmine Regency 2', 'Perumahan Terbaru Dengan Konsep Living Home', '<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour. Spesifikasi :</p>\r\n\r\n<ul>\r\n	<li>2 Kamar Tidur</li>\r\n	<li>1 Kamar Mandi</li>\r\n</ul>\r\n', 'b0df3d2389c352a09ec694b5ae7ea06c.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `responden`
--

CREATE TABLE `responden` (
  `id` int(11) NOT NULL,
  `nama` varchar(70) NOT NULL,
  `no_wa` varchar(70) NOT NULL,
  `message` text NOT NULL,
  `inserted_at` datetime NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `responden`
--

INSERT INTO `responden` (`id`, `nama`, `no_wa`, `message`, `inserted_at`, `status`) VALUES
(1, 'Ulyaa Saja Kemarin', '089578893419', 'fagkhl;dakkdjhhagjhkl;da', '2024-05-09 13:13:58', 1),
(2, 'Febrian Syahbana', '08980695197', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using', '2024-05-15 12:00:50', 1),
(3, 'Deepa', '', 'Hi,\r\n\r\nI\'m Deepa, working as an SEO Manager with 8 years of experience in this field.\r\n\r\nI checked your website you have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nI will be happy to share with you our strategies with packages details.\r\n\r\nMay I send a quote! if interested?\r\n\r\nThank You!\r\nDeepa\r\nSEO Expert', '2025-08-04 14:22:03', 0),
(4, 'Melva', '', 'Hi,\r\n\r\nget misihbatik.com displayed in search results by adding it to the Google Search Index. Visit now:\r\n\r\nhttps://SearchRegister.org/', '2025-08-07 04:10:17', 0),
(5, 'Victoria', '', 'Hi,\r\n\r\njoin our Search Engine - optmized directory for a quick improvement in traffic.\r\n\r\n\r\nAdd misihbatik.com to SEODIRECTORY now:\r\n\r\n\r\nhttps://seodirectory.site', '2025-08-08 00:30:26', 0),
(6, 'Joanna', '', 'Hi,\r\n\r\nI just visited misihbatik.com and wondered if you\'d ever thought about having an engaging video to explain what you do?\r\n\r\nOur prices start from just $195.\r\n\r\nLet me know if you\'re interested in seeing samples of our previous work.\r\n\r\nRegards,\r\nJoanna', '2025-08-08 06:06:11', 0),
(7, 'Search', '', 'Hi,\r\n\r\nRegister misihbatik.com to the Google Search Index to have it displayed in search results. Visit now:\r\n\r\nhttps://SearchRegister.org/', '2025-08-15 23:36:35', 0),
(8, 'SEO', '', 'Hi,\r\n\r\njoin our Search Engine - optmized directory for a quick improvement in traffic.\r\n\r\n\r\nAdd misihbatik.com to SEODIRECTORY now! ->\r\n\r\n\r\nhttps://seodirectory.site', '2025-08-17 06:06:31', 0),
(9, 'Nikita', '', 'Hello,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nIf you’re interested, then I will send you SEO Packages and strategies.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nNikita', '2025-08-18 15:31:50', 0),
(10, 'Gemma', '', 'Hi there,\r\n\r\nWe run an Instagram growth service, which increases your number of followers both safely and practically.\r\n\r\n- We guarantee to gain you 700-1500+ followers per month.\r\n- People follow because they are interested in your profile, increasing likes, comments and interaction.\r\n- All actions are made manually by our team. We do not use any \'bots\'.\r\n\r\nThe price is just $60 (USD) per month, and we can start immediately.\r\n\r\nIf you have any questions, let me know, and we can discuss further.\r\n\r\nKind Regards,\r\nGemma', '2025-08-24 18:04:37', 0),
(11, 'Joanna', '', 'Hi,\r\n\r\nI just visited misihbatik.com and wondered if you\'ve ever considered an impactful video to advertise your business? Our videos can generate impressive results on both your website and across social media.\r\n\r\nOur videos cost just $195 (USD) for a 30 second video ($239 for 60 seconds) and include a full script, voice-over and video.\r\n\r\nI can show you some previous videos we\'ve done if you want me to send some over. Let me know if you\'re interested in seeing samples of our previous work.\r\n\r\nRegards,\r\nJoanna\r\n\r\nUnsubscribe: https://unsubscribe.video/unsubscribe.php?d=misihbatik.com', '2025-08-25 00:34:32', 0),
(12, 'Search', '', 'Hi,\r\n\r\nRegister misihbatik.com in the Google Search Index and it will be displayed in search results. Visit now:\r\n\r\nhttps://SearchRegister.org/', '2025-08-25 23:54:38', 0),
(13, 'Anjali', '', 'Hi https://misihbatik.com/contact,\r\n\r\nI noticed that your website isn’t getting enough visibility on Google.\r\n\r\nI can help you rank your website in the Top 3 positions and bring in high-quality traffic.\r\n\r\nWould you like me to send a custom SEO plan for your business?\r\n\r\nI will be happy to share with you our strategies with package details.\r\n\r\nBest Regards,\r\nAnjali', '2025-09-04 17:02:09', 0),
(14, 'Nikita', '', 'Hi http://misihbatik.com,\r\n\r\nCould you please tell me if you want to show your website on top in Google searches and to increase organic traffic on your website.\r\n\r\nWe are a digital marketing company that deals in SEO and we can bring your website to the first page of Google as we are helping more than 100+ websites to get them top in Google.\r\n\r\nPlease let me know if you would like to discuss this opportunity.\r\n\r\nIf you are interested, I can send you our past work, pricing and proposals.\r\n\r\nThank you,\r\nNikita', '2025-09-19 19:15:39', 0),
(15, 'Emma', '', 'Hi,\r\n\r\nI came across misihbatik.com and wanted to connect.\r\n\r\nMy team specializes in helping websites expand their reach and get their content in front of the right people.\r\n\r\nWe\'ve developed a process that can significantly boost online visibility, whether you\'re focused on building a strong local presence or reaching a global audience (over 30 million).\r\n\r\nIf you would like further information on our services, please get back in touch. If you are not interested, simply ignore this email.\r\n\r\nThanks for your time,\r\nEmma', '2025-09-27 08:03:43', 0),
(16, 'Gemma', '', 'Hi,\r\n\r\nI\'ve just been on misihbatik.com and noticed your Instagram account.\r\n\r\nWe use a safe, organic outreach strategy to connect your account with real people who are genuinely interested in your niche, adding 700+ targeted followers on average each month.\r\n\r\nI\'d be happy to forward you some further information if that would be of interest?\r\n\r\nKind Regards,\r\nGemma', '2025-10-02 19:29:36', 0),
(17, 'Margaret', '', 'Hello,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhat if you could use the best AI models in the world without limits or extra costs? Now you can. With our brand-new AI-powered app, you\'ll have ChatGPT, Gemini Pro, Stable Diffusion, Cohere AI, Leonardo AI Pro, and more — all under one roof. No monthly subscriptions, no API key expenses, no experience required, just one dashboard, one payment, and endless possibilities.\r\n\r\nSee it in action: https://multiai.vinhgrowth.com\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE: https://vinhgrowth.com/unsubscribe?domain=misihbatik.com\r\nAddress: 60 Crown Street, London\r\nLooking out for you, Margaret Julia', '2025-10-06 07:03:53', 0),
(18, 'Search Engine', '', 'Hello,,\r\n\r\nfor your misihbatik.com website to be shown in Web Search Results it needs to be indexed by Search Engines.\r\n\r\nAdd your misihbatik.com at https://searchregister.org', '2025-10-08 00:10:17', 0),
(19, 'Search Engine', '', 'Hello,,\r\n\r\nfor your misihbatik.com website to be shown in Web Search Results it needs to be indexed by Search Engines.\r\n\r\nAdd your misihbatik.com domain now:  https://searchregister.net', '2025-10-10 00:17:54', 0),
(20, 'Search Engine', '', 'Hello,\r\n\r\nAdd misihbatik.com website in Google Index to have it displayed in Search Results.\r\n\r\nSiubmit misihbatik.com at https://searchregister.info', '2025-10-15 00:50:20', 0),
(21, 'Deepa', '', 'Hi https://misihbatik.com/contact,\r\n\r\nI checked your website. You have an impressive site but ranking is not good on Google, Yahoo and Bing.\r\n\r\nWould you like to optimize your site?\r\n\r\nI will be happy to share with you our strategies with packages details.\r\n\r\nCan I send?\r\n\r\nWarm regards,\r\nDeepa', '2025-10-16 16:13:08', 0),
(22, 'Lindsay', '', 'Improve misihbatik.com website seo with top quality seo backlinks! \r\nBonusBacklinks.com - we build daily backlinks and bring website clicks to your site EVERY DAY:\r\n\r\n+ Get 85% OFF\r\n+ Quality daily seo backlinks\r\n+ Organic website traffic\r\n+ Prices start from $1\r\n+ Bonus coupon codes\r\n\r\nhttp://tiny.cc/BonusBacklinks-85Coupon\r\n\r\nBonusBacklinks.com - daily seo backlinks and website visits to grow your page everyday', '2025-11-02 00:55:15', 0),
(23, 'Gemma', '', 'Hi there,\r\n\r\nWe run an Instagram growth service, which increases your number of followers both safely and practically. \r\n\r\n- Real, human followers: People follow you because they are interested in your business or niche.\r\n- Safe: All actions are made manually. We do not use any bots.\r\n- The price is from just $60 per month, and we can start immediately.\r\n\r\nIf you\'d like to see some of our previous work, let me know, and we can discuss it further.\r\n\r\nKind Regards,\r\nGemma', '2025-11-02 03:02:56', 0),
(24, 'Janet', '', 'Hi. We run a YouTube growth service, which increases your number of subscribers both safety and practically.\r\n\r\n- We guarantee to gain you new 500 subscribers per month\r\n- People subscribe because they are interested in your videos/channel, increasing video likes, comments and interaction.\r\n- All actions are made manually by our team. We do not use any bots.\r\n\r\nThe price is just $60 (USD) per month, and we can start immediately. If you are interested and would like to see some of our previous work, let me know and we can discuss further.\r\n\r\nKind Regards,\r\n\r\nTo Unsubscribe, reply with the word unsubscribe in the subject.', '2025-11-03 11:51:18', 0),
(25, 'Niketa', '', 'Hi https://misihbatik.com/contact,\r\n\r\nYour website is not ranking well on Google.\r\n\r\nI can help you in putting your website on the Google\'s top-3 Rank and getting more customers Guaranteed.\r\n\r\nWould you like to me seo proposal your business site\r\n\r\nIf you are interested, please share your WhatsApp number so I can send you our past work and pricing details and strategies.\r\n\r\nWarm regards,\r\nNiketa', '2025-11-05 07:50:59', 0),
(26, 'Gemma', '', 'Hi there,\r\n\r\nWe run an Instagram growth service, which increases your number of followers both safely and practically. \r\n\r\n- Real, human followers: People follow you because they are interested in your business or niche.\r\n- Safe: All actions are made manually. We do not use any bots.\r\n- We can target followers via location, interests and demographics.\r\n- The price is just $60 per month, and we can start immediately.\r\n\r\nIf you\'d like to see some of our previous work, let me know, and we can discuss it further.\r\n\r\nKind Regards,\r\nGemma', '2025-11-10 15:40:16', 0),
(27, 'Dwain', '', 'THE FASTEST WAY TO CREATE, PUBLISH, & PROFIT\r\nFROM EBOOKS… NO WRITING REQUIRED\r\n\r\nPROFIT-READY EBOOKS with covers, TOC, chapters, sections, links, images, & content!\r\nhttps://viewbet-24.site/eBookWriterAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://viewbet-24.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321', '2025-11-10 16:36:26', 0),
(28, 'Emma', '', 'Hi,\r\n\r\nI hope this message finds you well.\r\n\r\nI came across misihbatik.com and wanted to reach out because we specialize in helping websites like yours achieve significant, sustainable growth, regardless of your industry.\r\n\r\nWe\'ve grown a significant audience of over 30 million, which we use to promote websites and drive targeted traffic. We leverage this reach with our proven Email Marketing service, which is designed to nurture leads and significantly increase repeat purchases.\r\n\r\nIf you focus on a local customer base, we also have a dedicated Local SEO service tailored to boost your visibility and bring in local traffic:\r\n\r\nIf you would like further information on how either of these services can benefit your business, please get back in touch.\r\n\r\nThanks for your time,\r\nEmma', '2025-11-13 08:10:07', 0),
(29, 'Charlotte', '', 'Hi,\r\n\r\nAdd your misihbatik.com website to Google Search Index to be displayed in Google Search Results!\r\n\r\nRegister misihbatik.com at https://searchregister.info', '2025-11-14 03:52:38', 0),
(30, 'Monte', '', 'More and more people skip Google Search and ask ChatGPT to search for everything.\r\n\r\nAdd misihbatik.com to our AI-optimized directory to help them find misihbatik.com\r\n\r\nJoin now: https://AIREG.pro/', '2025-11-15 04:10:57', 0),
(31, 'Roxanne', '', 'This Invisible 10-Minute Faceless Video Hack\r\nPulled in 628,000+ Views…\r\nWith No Camera, No Gear & No Tech Skills\r\nhttps://443w.site/InvisibleTrafficSystem\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://443w.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-17 19:10:34', 0),
(32, 'Kerstin', '', 'Multiverse AI - The Only Platform That Gives You Access To Every Top AI Model — In Every Version — All Inside A Single, Beautifully Simple Dashboard.\r\n\r\nhttps://1x-slots.site/MultiverseAI\r\n\r\nChatGPT (3.5 → 4.5 → 4o → 5 → Turbo → Nano)\r\nGemini (1.5 Pro → 2.0 Flash)\r\nClaude (3 Opus → Sonnet → Haiku)\r\nGrok (1 through 4)\r\nDALL·E, Veo, Kling, ElevenLabs, DeepSeek, FLUX, LLaMA & more\r\nAnd yes — you get every future version included automatically.\r\n\r\nhttps://1x-slots.site/MultiverseAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://1x-slots.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-21 00:55:33', 0),
(33, 'Shasta', '', 'We monitor the entire proxy market and select only the most profitable offers — discounts, exclusive rates, and limited-time deals.\r\n\r\nConfirm your subscription and start receiving the best proxy offers straight to your inbox. No spam — only real savings.\r\n\r\nhttps://www.novaai.expert/proxy\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-11-24 03:38:32', 0),
(34, 'Erin', '', 'Register misihbatik.com to Google Search Index so that it can be displayed in Web Search Results.\r\n\r\nList misihbatik.com at https://searchregister.net', '2025-11-26 10:06:58', 0),
(35, 'Laurie', '', 'Replaces 25+ Expensive AI Subscriptions With ONE Smart AI Command Center\r\n\r\nhttps://ai108.online/TitanAI\r\n\r\nRun Your Entire Online Business:\r\nDesign, Write, Code, Market, Sell & Automate — All From One Platform.\r\nSave $6,000+/Year | No Monthly Fees | 0% Effort → 100% Profit\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://ai108.online/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-29 03:34:50', 0),
(36, 'Trudi', '', 'A Short Book of Quotes Earns $1,240/Month on Amazon — Here’s How You Can Create a Book Like This With 308 Prompts\r\n\r\nhttp://egrntop.site/DailyWisdomBooks\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://egrntop.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-11-29 04:13:40', 0),
(37, 'Tamie', '', 'Stop Paying Thousands in Hosting Fees When You Could Be Keeping Every Dollar of Profit\r\nLearn the Complete System in This Step-By-Step Course\r\n\r\nYES! You CAN Launch Lightning-Fast Professional Websites for $0 Monthly, Using the Same Infrastructure That Powers Million-Dollar Companies\r\n\r\nhttps://filmfile.site/FreeHosting\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://filmfile.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-29 05:58:51', 0),
(38, 'Maura', '', 'Get  FREE Traffic To ANY  URL​- get daily traffic every day\r\nNEW ROTATOR FOR THIS LAUNCH\r\nJust submit your links - JOB DONE!\r\nPermanent source that never runs dry\r\nNo Tech Skills Required\r\nWorks In ANY niche\r\nURLS will get traffic EVERY SINGLE DAY\r\nFast Movers will get BEST results...\r\n\r\nhttps://inshbaa.site/OneDollarUnlimitedTraffic\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://inshbaa.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-11-30 04:45:08', 0),
(39, 'Toni', '', 'PROFIT-READY EBOOKS with covers, TOC, chapters, sections, links, images, & content!\r\n\r\nTHE FASTEST WAY TO CREATE, PUBLISH, & PROFIT FROM EBOOKS… NO WRITING REQUIRED\r\nhttps://bookmarket.expert/eBookWriterAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://bookmarket.expert/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-11-30 04:57:39', 0),
(40, 'Sibyl', '', 'Finally... A Dead-Simple Way To Create Professional Local Trade & Service Images Using Free AI, Without Design Skills, Expensive Software, Or Hiring Freelancers!\r\nhttps://java138.site/TradeyyAIApp\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://java138.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-30 18:36:54', 0),
(41, 'Lester', '', 'We\'re Getting New Followers In Different Niches That Keep Coming Back Every Day...\r\n\r\nhttps://liteminer.site/liteminer.site/HOOKD\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://liteminer.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-12-03 17:25:49', 0),
(42, 'Emilio', '', 'Fantasy is dominating multiple bestseller categories in the children’s book section on Amazon — and the Creative Writing, Story Starters, and Write-Your-Own-Story Books niche for ages 8–12 is growing faster than ever.\r\n\r\nIf you browse through “Children’s Activity Books,” “Creative Writing,” and “Imagination & Play,” you’ll see fantasy-themed story starter books consistently appearing on the first page — with both new and long-time authors releasing fresh titles every week. From “Write Your Own Fantasy Story” and “Kids Creative Writing Journal” to various “Build-A-Story Books,” the demand just keeps expanding.\r\n\r\nhttps://jyayintv5.site/FantasyStory\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://jyayintv5.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-12-04 04:35:57', 0),
(43, 'Art', '', 'This Isn\'t A Course. It\'s A Fully Functional,\r\nDone-For-You Business... Powered Entirely By AI\r\n\r\nhttps://letsjoker.site/ConverslyAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://letsjoker.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-12-04 08:09:46', 0),
(44, 'Wally', '', 'This Invisible 10-Minute Faceless Video Hack\r\nPulled in 628,000+ Views…\r\nWith No Camera, No Gear & No Tech Skills\r\nhttps://lanyou.site/InvisibleTrafficSystem\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://lanyou.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2025-12-04 09:16:44', 0),
(45, 'Jerri', '', 'The Hidden Goldmine gets people in front of 5,000,000+ buyers that pay over and over again all while AI takes care of all of the “work”.\r\n\r\nhttps://lapse.site/TheHiddenGoldmine\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://lapse.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n\r\n', '2025-12-04 13:00:36', 0),
(46, 'Reta', '', 'Turn any keyword or website into a stunning PWA app — instantly.\r\nhttps://lovewife.site/MobiAgentsAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://lovewife.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-12-05 04:48:50', 0),
(47, 'Bettina', '', 'Add misihbatik.com to Google Search Index to have it displayed in WebSearch Results.\r\n\r\nAdd misihbatik.com at https://searchregister.net', '2025-12-05 22:38:42', 0),
(48, 'Seth', '', 'Build Your AI Coloring Book Empire\r\n\r\nThe AI Coloring Codex is the first complete system for creating endless, professional, and consistent coloring pages across 50+ styles — and selling them as your own.\r\n\r\nhttps://marketingways.ru/AIColoringCodeX\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://marketingways.ru/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321', '2025-12-06 02:58:17', 0),
(49, 'Lilian', '', 'DAILY TRAFFIC TO ANY URL FROM 3 X HIGH PERFORMING TRAFFIC SOURCES FOR JUST $1\r\nhttps://maswebmas.ru/OneDollarBlackFriday\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://maswebmas.ru/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321', '2025-12-06 08:31:59', 0),
(50, 'Joanna', '', 'Hi,\r\n\r\nI just visited misihbatik.com and wondered if you\'d ever thought about having an engaging video to explain what you do?\r\n\r\nOur videos cost just $195 (USD) for a 30 second video ($239 for 60 seconds) and include a full script, voice-over and video.\r\n\r\nI can show you some previous videos we\'ve done if you want me to send some over. Let me know if you\'re interested in seeing samples of our previous work.\r\n\r\nRegards,\r\nJoanna', '2025-12-07 03:57:07', 0),
(51, 'Mariano', '', 'Hello,\r\n\r\nWe have a promotional offer for your website misihbatik.com https://playoxwin.site/EveryAI?misihbatik.com\r\n\r\nTired of paying for dozens of AI tools and bouncing between them for every project—from website copy to design to video ads? With EveryAI you get one dashboard that unlocks hundreds of premium AI models without monthly fees. Build sites, craft copy, generate logos, 8K motion videos, talking avatars… and keep 100% of your profit under a commercial license. Want to make more, work less, and finally control your income? It starts here.\r\n\r\nSee it in action: https://playoxwin.site/EveryAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker\r\n', '2025-12-08 23:37:28', 0),
(52, 'Bev', '', 'Hi,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy you need this: to have every campaign, affiliate offer, or project start delivering traffic and income today — without spending a dime on ads or tech headaches. Ghost Pages turns you into a stealth engine that Google absolutely trusts: you build invisible pages using a secret Google asset, and they quietly start delivering targeted visitors — while your competition is nowhere the wiser.\r\n\r\nIt’s easy, it’s fast, it’s genius: no domains, hosting, social media, or technical skills required — if you can click and copy, you can do this. Plus, it really works and scales: launch one Ghost Page and BAM — traffic flows wherever you want: affiliate links, e‑com, leads — you choose. Ready to start in minutes? Discover how and get results that might blow your mind.\r\n\r\nSee it in action: https://pastelink.site/GhostPages\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://pastelink.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-12-09 01:22:27', 0),
(53, 'Roseann', '', 'Hello,\r\n\r\nWe have a promotional offer for your website misihbatik.com https://pozdravochek.site/KevinAI?misihbatik.com\r\n\r\nImagine launching a campaign and seeing conversions rise within hours — without endless tweaking, without brainstorming until midnight. Results With Kevin AI delivers the set of AI tools + proven strategies that take over the busywork: crafting emails, scripts, content ideas and more. You just hit start — the system generates, tests, sells.\r\n\r\nWant to stop being stuck in the “I’m busy all day” loop and move into “I launch, I watch, I profit” mode? \r\n\r\nSee it in action: https://pozdravochek.site/KevinAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://pozdravochek.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker\r\n', '2025-12-09 02:34:04', 0),
(54, 'Carmelo', '', 'Hi,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy do you need this? So you can skip months of SEO and ad spend — all with just one click. APEX AI, powered by ChatGPT-5, instantly creates and ranks your content on Google’s first page—no domains, no skills, no costs. Just enter a keyword, click activate, and watch targeted, free traffic (and commissions!) roll in the very same day. It’s your fast-track to dominating the search results while others are still stuck in the old grind.\r\n\r\nSee it in action: https://smartexperts.pro/ApexAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://smartexperts.pro/unsub?domain=misihbatik.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-12-09 06:10:56', 0),
(55, 'Hamish', '', 'Hello,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy you need this: imagine waking up to steady monthly income hitting your account—without the hassle of building your own product, funnels, or dealing with tech headaches. With Monthly Money Masterclass, you can pick the path that suits your style: let businesses self-serve QR codes or offer a full “done-for-you” service. You’ll earn $5–$20 per month per client with the self-serve model, or $200+ per month with just 5–10 clients—fast, simple, repeatable.\r\n\r\nFeel the confidence. You get a clear blueprint delivered by successful experts who\'ve generated millions online. This isn\'t fluff—it’s a step-by-step way to build real recurring income, even with zero experience. Ready to level up your money game? Click the link to discover how to start today.\r\n\r\nSee it in action: https://goldsolutions.pro/MMM?misihbatik.com\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-12-09 18:28:05', 0),
(56, 'Felisha', '', 'Hello,\r\n\r\nWe have a promotional offer for your website misihbatik.com: https://ranknowyour.site/VibeCode?misihbatik.com\r\n\r\nWhy do you need this? Because with Vibe Code Blueprint, you\'re unlocking a traffic-and-profit machine at the click of a button — no developers, no upfront costs, no waiting weeks. Create high-converting digital assets instantly — assets that used to cost thousands — and start earning today.\r\n\r\nIn a cluttered digital world, this system stands out: from creation to monetization, it’s fast, simple, and accessible to anyone. The opportunity is here now — early adopters get the biggest slice of the pie. Ready to see how it works? Click through and I’ll walk you inside.\r\n\r\nSee it in action: https://ranknowyour.site/VibeCode?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://ranknowyour.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker\r\n', '2025-12-10 00:20:50', 0),
(57, 'Latashia', '', 'Hi,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy do you need this? Imagine launching your own AI store on WordPress, stocked with ready-to-sell GPTs and AI prompts—and starting to make money today. No design headaches, no tech setup, just a polished storefront that builds trust and delivers real sales straight out of the box.\r\n\r\nWhether you\'re a webmaster or money-maker, AI Store Fortune removes the tech barrier. Made for people who’d rather grow their traffic and income than tinker with confusing plugins. Want to finally turn AI ideas into stable income? Click to see how effortlessly you can own—and profit from—your AI business.\r\n\r\nSee it in action: https://testaip.online/AIStoreFortune?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://testaip.online/unsub?domain=misihbatik.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-12-11 15:04:00', 0),
(58, 'Jarrod', '', 'Hi,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy you need this: If you’re a webmaster or money-making pro looking for real buyer traffic — with zero websites, no content creation, and no tech headaches — then Social Safe List is your shortcut. Get instant access to private buyer-filled communities, drop in your link, post, and watch traffic roll in. Friendly setup, ready-made templates, proven strategies — it just works.\r\n\r\nCurious how you can get clicks from real buyers in 10 minutes?\r\n\r\nSee it in action: https://sovoc-seeds.site/SocialSafeList?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://sovoc-seeds.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.\r\n', '2025-12-13 08:44:51', 0),
(59, 'Dalene', '', 'Hi,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy do you need this? Picture waking up anywhere — Bali, a café in Paris, or your couch — checking your phone and seeing a steady stream of buyer-ready clicks rolling in… without ads, outreach, or a website. That’s exactly what Rapid Traffic Flow delivers: a super-simple, plug-and-play system that gets traffic and sales flowing in minutes.\r\n\r\nWith Rapid Traffic Flow, you get a clear 3-step blueprint, AI‑powered boosters to automate the process, a “Hidden Hub” you can tap at will, and a solid refund guarantee if your traffic spike doesn’t happen — all for less than the cost of your next takeout order. Ready to stop chasing traffic and start capturing it? Dive in now and dominate the affiliate game today!\r\n\r\nSee it in action: https://1fvyaq.site/RapidTrafficFlow\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://1fvyaq.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-12-13 22:24:16', 0),
(60, 'Ermelinda', '', 'Hello,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWorld’s First AI App That Instantly Builds Your Own “Udemy-Like” eLearning Platform - Preloaded With 100+ Ready-To-Sell, Red-Hot Online Courses\r\nIn One Single Dashboard, For A Low One-Time Fee!\r\nOnly 3 EASY Clicks - Create & Sell Stunning Online Courses on Your Own Udemy™-Style Platform to Hungry Buyers for Top Dollar.\r\n\r\nNo Reserach | No Course Creation | No Tech  Skills | No Monthly Fees Required\r\n\r\nSee it in action: https://udexi.site/CourseBeastAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://udexi.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-12-13 23:25:32', 0),
(61, 'Caitlyn', '', 'Hi,\r\n\r\nWe have a promotional offer for your website misihbatik.com.\r\n\r\nWhy should you care? Because Book In A Day lets you turn your ideas into a polished, professional book in just hours—not months. No writing skills, no expensive editors, no formatting headaches. Simply follow the AI-driven, step-by-step system and you’re done! Publish your book, build authority, and start earning—effortlessly, swiftly, and stress-free.\r\n\r\nSee it in action: https://yeira.site/BookInADay\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://yeira.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-12-14 04:28:33', 0),
(62, 'Jude', '', 'List your misihbatik.com website in Google Search Index to have it displayed in Web Search Results.\r\n\r\nAdd misihbatik.com at https://searchregister.info', '2025-12-16 02:24:08', 0),
(63, 'Ruby', '', 'World\'s First AI App That Lets You...\r\nBuild Funnels Inside Reels, Shorts & TikToks\r\nThat Capture Leads, Clicks & Sales\r\nWithout Pages, Funnel Builders Or Tech\r\n100% Done For You By AI\r\nhttps://optimalconvert.site/VideoFunnelsAI\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://optimalconvert.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\n', '2025-12-16 03:17:34', 0),
(64, 'Lino', '', 'Start Building a Christian Publishing Empire — No Writing Needed\r\nEven if you\'ve never written a book… or designed a single page in your life. With FaithVault 500, you get a done-for-you library of faith-based eBooks you can own, sell, and share forever.\r\nhttps://ngmsrv.site/FaithVault\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://ngmsrv.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321', '2025-12-16 04:05:43', 0),
(65, 'Gemma', '', 'Hi,\r\n\r\nWe run a hands-on agency that helps clients\' Instagram accounts build authority and reach new audiences. Rather than just \"adding numbers,\" we focus on tangible benefits:\r\n\r\n1. Cheaper than Ads: We deliver targeted eyes on your profile for a fraction of the cost of running Instagram Ads.\r\n2. Real Community: We target users genuinely interested in your niche, leading to higher engagement and potential sales.\r\n3. 100% Account Safety: We don\'t use bots. Our team performs every action manually on actual smartphones, keeping your account secure.\r\n4. Consistent Results: Expect 300+ new, high-quality followers every month who actually stick around.\r\n\r\nWe are currently offering spots starting at just $60/month with no long-term contracts.\r\n\r\nI\'d be happy to forward you some further information if that would be of interest?\r\n\r\nKind Regards, Gemma\r\n\r\nP.S. If you don\'t have a profile yet, we can handle the full setup and optimization for you.\r\n\r\nhttps://unsubscribe.social/unsubscribe.php?d=misihbatik.com', '2025-12-16 12:10:38', 0),
(66, 'Joy', '', 'World\'s First AI App That Lets You...\r\nBuild Funnels Inside Reels, Shorts & TikToks\r\nThat Capture Leads, Clicks & Sales\r\nWithout Pages, Funnel Builders Or Tech\r\n100% Done For You By AI\r\nMaking Us $575- $1895 Daily\r\nInstantly adds sales forms, affiliate buy links, CTA buttons & offer overlays\r\ninside any video Turning viewers into paying customers and commissions on autopilot \r\n\r\nhttps://burto.site/VideoFunnelsAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nsince we believe \r\nthis offer \r\ncould be useful to you.\r\n\r\nIf you would prefer not to receive \r\nfuture messages from us, \r\nyou can \r\nunsubscribe:\r\n\r\nhttps://burto.site/unsub?domain=misihbatik.com \r\nAddress: Address: 3475   Plattenstrasse 6, NA  3966\r\nLooking out for you, Joy Delgado.\r\n', '2025-12-16 13:22:50', 0),
(67, 'Niketa', '', 'Hi https://misihbatik.com/contact,\r\n\r\nThis Black Friday, I’m offering a ONE-TIME SEO Optimization for only $199 ,\r\nno monthly fees.\r\n\r\nIn this one-time setup, I will:\r\n\r\n✔ Fix all major website errors\r\n✔ Improve website speed\r\n✔ Fully optimize on-page SEO\r\n✔ Complete technical SEO (sitemap, robots.txt, indexing, broken links)\r\n✔ Fix keywords your site is missing\r\n\r\nPay once. Get a complete SEO foundation.\r\nLimited slots • Offer valid till 30th November\r\n\r\nWant to grab this deal? Just reply “YES”\r\n\r\nThank you,\r\nNiketa', '2025-12-17 16:40:53', 0),
(68, 'Victorina', '', 'Instantly Create Full Product Reviews, Descriptions, Bullets, SM Content, Hashtags, Emails & Sell Your Own Software - In Minutes \r\n- Even If You’re A Complete Beginner.\r\n\r\n\r\nhttps://czh26x.site/1CReviewBuilder?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou’re receiving this email \r\nsince we believe \r\nthe offer we provide \r\ncould be relevant to you.\r\n\r\nIf you would prefer not to receive \r\nadditional emails from us, \r\nsimply \r\nunsubscribe:\r\n\r\nhttps://czh26x.site/unsub?domain=misihbatik.com \r\nAddress: Address: 8213   3687 Rue De La Gare, QC  G8l 1c3\r\nLooking out for you, Victorina Gagnon.\r\n', '2025-12-18 00:06:52', 0),
(69, 'Mallory', '', 'List Building Jumpstart: The Ready-Made List Building \"Business In A Box\" With Full Private Label Rights!\r\nJust Add Your Name, Change Your Payment Links, And Keep 100% Of The Profits!\r\n\r\n\r\nhttps://f2twsi.site/ListBuildingJumpstart?misihbatik.com\r\n\r\n\r\n\r\nThis message is sent to you \r\nsince we believe \r\nour offer \r\ncould be relevant to you.\r\n\r\nIf you do not wish to receive \r\nadditional emails from us, \r\nyou can \r\nunsubscribe:\r\n\r\nhttps://f2twsi.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1310   49 Hindhead Road, NA  Ba22 5fl\r\nLooking out for you, Mallory Swartwood.', '2025-12-18 02:59:42', 0),
(70, 'Lorraine', '', 'Hi,\r\n\r\nI recently checked out misihbatik.com and wanted to share our approach to safe and effective link building.\r\n\r\nOur backlink service is built around quality and transparency, designed to increase your Domain Authority and search rankings without risk.\r\n\r\nThe Benefits of Our Manual Service:\r\n\r\n1. Google-Friendly Growth: We provide high-quality links from high-traffic, established domains that significantly improve your search engine standing.\r\n2. Safety First: Every link is built manually by our team—no automated tools—ensuring a safe, natural, and penalty-proof profile.\r\n3. Comprehensive Diversity: You get 14 diverse placements from Articles, Blog Posts, Web 2.0, Profiles, and more, creating a robust and natural link distribution.\r\n4. Proof of Work: A detailed, easy-to-read report is delivered the moment the service is complete.\r\n\r\nI\'d be happy to send over a sample report or answer any questions you have about our process. Which would be most helpful?\r\n\r\nKind Regards, Lorraine', '2025-12-18 11:53:01', 0),
(71, 'Clair', '', 'AI Turbo Creator turns ideas into traffic magnets.\r\nMake your creations visible, compelling, and unforgettable.\r\n\r\n\r\nhttps://lnunquedays.site/AITurboCreator?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou received this notification \r\nas we believe \r\nthis offer \r\ncould be useful to you.\r\n\r\nIf you would prefer not to receive \r\nfurther communications from us, \r\nplease click here to \r\nunsubscribe:\r\n\r\nhttps://lnunquedays.site/unsub?domain=misihbatik.com \r\nAddress: Address: 5279   Bahngasse 63, LOWER AUSTRIA  2563\r\nLooking out for you, Clair Hardess.', '2025-12-19 17:34:57', 0),
(72, 'Gus', '', 'GET INSTANT AI POWERED COURSE CREATION, MARKETING STRATEGIES, AND COMPELLING CONTENT THAT ADAPTS TO YOUR EXACT NEEDS - ALL AT SUPERHERO SPEED!\r\n\r\n\r\nhttps://lordvpn.site/HeroCommandersAI?misihbatik.com\r\n\r\n\r\nYour Course Creation Superhero That Delivers Exactly What You Want, Instantly - Even If You\'re A Complete Newbie!\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou received this notification \r\nsince we believe \r\nour offer \r\nmay interest you.\r\n\r\nIf you no longer wish to get \r\nadditional emails from us, \r\nplease click here to \r\nstop receiving emails:\r\n\r\nhttps://lordvpn.site/unsub?domain=misihbatik.com \r\nAddress: Address: 3587   96 Ageston Road, QLD  4309\r\nLooking out for you, Gus Serra.', '2025-12-19 23:54:17', 0),
(73, 'Graciela', '', 'If you’re responsible for a website, you’re not looking for added difficulty — the focus should be on improved performance. \r\n\r\nThis approach is built to get you get more value from the traffic you already have, while avoiding heavy configurations or added strain. \r\n\r\nIt’s designed for those running websites who value clarity: reduced routine tasks, greater visibility, and measurable progress in site performance. \r\n\r\nHave a closer look and understand why more and more people with websites consider this a logical next step for their online business.\r\n\r\nhttps://ndvrpfnc9nyb7ebr.site/AITitan?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou’re receiving this email \r\nsince we believe \r\nthe offer we provide \r\nmight be of interest to you.\r\n\r\nIf you don’t want to receive \r\nadditional emails from us, \r\nsimply \r\nstop receiving emails:\r\n\r\nhttps://ndvrpfnc9nyb7ebr.site/unsub?domain=misihbatik.com \r\nAddress: Address: 6316   14 Rue De L\'epeule, GUYANE  97440\r\nLooking out for you, Graciela Larson.', '2025-12-22 00:27:21', 0),
(74, 'Octavia', '', 'Imagine if you were able to assemble clean digital books to projects in minutes — without writing a single word on your own. Using EbookWriter you simply define your topic and instantly get a properly formatted PDF file with sections, images, and downloadable formats.\r\n\r\nhttps://vespa777g.site/eBookWriterAI?misihbatik.com\r\n\r\nIt’s not just another text editor — it works as a productivity helper for site owners and digital publishers: prepare ready-to-use content assets which assist in audience growth, add recommended resources, or share them on known marketplaces like Amazon — as the system manages the routine work. Skip extended writing processes and extra external help.\r\n\r\nhttps://vespa777g.site/eBookWriterAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou received this notification \r\nsince we think \r\nthis offer \r\nmight be of interest to you.\r\n\r\nIf you don’t want to receive \r\nfurther communications from us, \r\nyou can \r\nunsubscribe from these emails:\r\n\r\nhttps://vespa777g.site/unsub?domain=misihbatik.com \r\nAddress: Address: 3167   Skolegade 7, REGION SJALLAND  1660\r\nLooking out for you, Octavia Fincher.', '2025-12-22 06:02:30', 0),
(75, 'Jolie', '', 'If you own a website, you understand one thing for sure: you constantly need fresh materials. More content. Faster. And content that really draws visitors, rather than taking up space. This approach helps you use prebuilt AI ideas without spending hours on constant research, trial runs, and guessing.\r\n\r\nhttps://mynewhome.site/EveryAI?misihbatik.com\r\n\r\nYou can use proven methods and resources that others already rely on — things you can put into action quickly to improve your site. This isn’t about technical complexity. It’s about efficiency, practical leverage, and building a clear advantage over competitors. Curious how this can apply for your website? Explore further.\r\n\r\nhttps://mynewhome.site/EveryAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nbecause we think \r\nwhat we’re offering \r\nmay be relevant to you.\r\n\r\nIf you would prefer not to receive \r\nadditional emails from us, \r\nplease click here to \r\nunsubscribe:\r\n\r\nhttps://mynewhome.site/unsub?domain=misihbatik.com \r\nAddress: Address: 8918   Rue Bois Des Fosses 358, VOV  9255\r\nLooking out for you, Jolie Creed.', '2025-12-22 09:14:20', 0),
(76, 'Donald', '', 'Why this is relevant: you already put time and effort into your website, however a large share of site visitors exit without engaging. This solution helps you gain greater benefit from the visitors already coming to your site by turning passive visitors into interactions, leads, or customers, without adding unnecessary friction.\r\n\r\nhttps://mynewresidence.site/APEX-AI?misihbatik.com\r\n\r\n\r\nIt’s built for website owners who think with a strategy. No rebuilding, no assumptions — only a clearer way to increase results based on current systems, for that reason experienced webmasters use it to steadily work more efficiently compared to competitors still use legacy methods.\r\n\r\nhttps://mynewresidence.site/APEX-AI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou’re receiving this email \r\nas we believe \r\nthis offer \r\nmay be relevant to you.\r\n\r\nIf you would prefer not to receive \r\nfurther communications from us, \r\nplease click here to \r\nopt out:\r\n\r\nhttps://mynewresidence.site/unsub?domain=misihbatik.com \r\nAddress: Address: 6845   Martin Strandlis Vei 14, NA  956\r\nLooking out for you, Donald Kelsey.', '2025-12-22 14:42:44', 0),
(77, 'Ashton', '', 'Why does this matter to you? The reason is simple: your website is able to enable additional user activity with no need for adding staff, complicated configurations, or constant manual management.\r\n\r\nhttps://moveinready.site/AIModelSuite?misihbatik.com\r\n\r\nYou have a practical solution which supports on-site interaction for you, helping to guide incoming traffic toward clear next steps like inquiries or other outcomes.\r\n\r\nCreated for website owners looking to maintain a more professional website experience without dealing with extra configuration work.\r\n\r\nAfter connection, the site begins working in a more structured manner. Want to see how this works on a real site?\r\n\r\nhttps://moveinready.site/AIModelSuite?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message \r\nsince we think \r\nthe offer we provide \r\ncould be useful to you.\r\n\r\nIf you don’t want to receive \r\nfurther communications from us, \r\nsimply \r\nunsubscribe from these emails:\r\n\r\nhttps://moveinready.site/unsub?domain=misihbatik.com \r\nAddress: Address: 5608   2091 Oak Lane, MO  64770\r\nLooking out for you, Ashton Swadling.', '2025-12-22 15:18:20', 0),
(78, 'Raina', '', 'Submit the misihbatik.com website to Google Search Index for indexing so it can appear in web search results.\r\nList misihbatik.com now at https://searchregister.org', '2025-12-25 00:21:31', 0),
(79, 'Russel', '', 'Burned out by busy markets and slow product creation? A set of 342 guided prompts for cute coloring books offers you a {complete|ready|fully prepared|wel\r\n\r\nhttps://5sq4ek.site/CozyColoringBooks?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n{You are receiving this message|You’re receiving this email|This message is sent to you|You received this notification|You are getting this email} \r\n{because we believe|because we think|as we believe|as we think|since we believe|since we think} \r\n{our offer|this offer|the offer we provide|what we’re offering} \r\n{may be relevant to you|could be relevant to you|might be of interest to you|may interest you|could be useful to you}.\r\n\r\n{If you do not wish to receive|If you don’t want to receive|If you would prefer not to receive|If you no longer wish to get} \r\n{further communications from us|future messages from us|additional emails from us|any more messages from us}, \r\n{please click here to|you can|simply} \r\n{unsubscribe|opt out|unsubscribe from these emails|stop receiving emails}:\r\n\r\nhttps://5sq4ek.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1395   Chaussee De Liege 29, WHT  6637\r\nLooking out for you, Russel McMinn.', '2025-12-25 20:40:50', 0);
INSERT INTO `responden` (`id`, `nama`, `no_wa`, `message`, `inserted_at`, `status`) VALUES
(80, 'Milton', '', 'Achieve More With Less Effort: Discover 10 Step-by-Step Strategies to Transform Free AI Tools Like ChatGPT Into Practical Business Skills, Even If You\'re a Complete Beginner!\r\n\r\nhttps://absoliut.site/AIProfitBlueprint?misihbatik.com\r\n\r\nPure actionable content. These proven AI strategies are designed to be implemented fast - if you can follow simple instructions, you can start applying professional AI techniques this week. Perfect for entrepreneurs, freelancers, content creators, and anyone ready to transform how they use AI.\r\n\r\nhttps://absoliut.site/AIProfitBlueprint?misihbatik.com\r\n\r\n\r\nYou are getting this email \r\nas we think \r\nthe offer we provide \r\nmay interest you.\r\n\r\nIf you no longer wish to get \r\nadditional emails from us, \r\nplease click here to \r\nopt out:\r\n\r\nhttps://absoliut.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1606   Eikensingel 194, FRANCE  8433 Jh\r\nLooking out for you, Milton Maitland.', '2025-12-26 02:09:09', 0),
(81, 'Alexandria', '', 'Imagine owning a ready-made website about pets — one of the most engaging areas online — that is set up and running from the start. This solution provides a well-organized WordPress setup with preloaded articles, product overviews, digital materials, and built-in engagement tools, so you skip creating texts, technical setup, and design issues entirely.\r\n\r\nhttps://novaai.expert/PetAuthorityFortune?misihbatik.com\r\n\r\nIf you are done with spending weeks creating sites manually, working through site growth methods, and handling all content alone, this solution allows you to build a real digital asset that attracts visitors, establishes authority, and grows steadily over time.\r\n\r\nhttps://novaai.expert/PetAuthorityFortune?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis message is sent to you \r\nbecause we think \r\nthis offer \r\ncould be useful to you.\r\n\r\nIf you do not wish to receive \r\nany more messages from us, \r\nplease click here to \r\nunsubscribe:\r\n\r\nhttps://novaai.expert/unsub?domain=misihbatik.com \r\nAddress: Address: 2529   Wagramer Strasse 15, BURGENLAND  7423\r\nLooking out for you, Alexandria Luse.', '2025-12-26 02:13:19', 0),
(82, 'Luther', '', 'Burned out on losing weeks making digital products with no sales? Discover the 2026 Digital Bundle — 7 ready-for-sale assets with full PLR rights you can quickly rebrand and begin selling as your own. This isn’t guesswork — it’s buyer-tested material across evergreen niches, from AI video courses to income guides and health-focused assets, all built to convert.\r\n\r\nhttps://6v9sfq.site/ChristmasProfitBundle?misihbatik.com\r\n\r\nAvoid the long creation process: get access to, customize, and publish on platforms such as Etsy, Gumroad, Shopify, or your own sales funnels. Start turning clicks into cash as early as January with actual products buyers are already searching for.\r\n\r\nhttps://6v9sfq.site/ChristmasProfitBundle?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nbecause we believe \r\nthis offer \r\nmay be relevant to you.\r\n\r\nIf you would prefer not to receive \r\nadditional emails from us, \r\nplease click here to \r\nunsubscribe:\r\n\r\nhttps://6v9sfq.site/unsub?domain=misihbatik.com \r\nAddress: Address: 8125   Lucasweg 28, BURGENLAND  9545\r\nLooking out for you, Luther Loureiro.', '2025-12-28 05:27:54', 0),
(83, 'Joanna', '', 'Hi,\r\n\r\nI just visited misihbatik.com and wondered if you\'ve ever considered an impactful video to advertise your business? Our videos can generate impressive results on both your website and across social media.\r\n\r\nOur prices start from just $195 (USD).\r\n\r\nLet me know if you\'re interested in seeing samples of our previous work.\r\n\r\nRegards,\r\nJoanna\r\n\r\nUnsubscribe: https://unsubscribe.video/unsubscribe.php?d=misihbatik.com', '2025-12-28 14:55:49', 0),
(84, 'Antonia', '', 'Have you ever thought about how it would be possible to turn a simple thought into a sustainable return model without ever using any line of technical instructions? This platform offers a logical sequential workflow to assemble, deploy, and operate mobile applications available on leading mobile platforms. There are no complex setups, no third-party teams — only a straightforward path from concept into a functional mobile product, a format commonly used by seasoned publishers to secure a stronger position within the mobile software space.\r\n\r\nhttps://are-toto03.site/MeeloAppEmpire?misihbatik.com\r\n\r\nYou are receiving this message \r\nbecause we believe \r\nthe offer we provide \r\nmay be relevant to you.\r\n\r\nIf you would prefer not to receive \r\nfurther communications from us, \r\nsimply \r\nopt out:\r\n\r\nhttps://are-toto03.site/unsub?domain=misihbatik.com \r\nAddress: Address: 8538   Langegade 72, REGION SJALLAND  1632\r\nLooking out for you, Antonia Madison.', '2025-12-28 21:43:00', 0),
(85, 'Danuta', '', 'Imagine using a large set of well-structured mystery story outlines that smoothly help create content pieces families and educators often use — books, activity materials — while avoiding starting from scratch. It’s not simply a random idea list. It’s a structured prompt pack with usable structures that lets you assemble engaging kids’ materials within hours, not weeks.\r\n\r\nhttps://6pr5pg.site/StoryPromptsDetective?misihbatik.com\r\n\r\nIf you work as a webmaster, content creator, or KDP publisher, that means entering an evergreen children’s niche with ongoing demand, producing multiple products from one foundation and supporting long-term monetization. Want to see a clear way to create and publish kids’ mystery content without needing long writing cycles? Follow the link to review the approach.\r\n\r\nhttps://6pr5pg.site/StoryPromptsDetective?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou received this notification \r\nsince we believe \r\nwhat we’re offering \r\nmay be relevant to you.\r\n\r\nIf you no longer wish to get \r\nfurther communications from us, \r\nyou can \r\nopt out:\r\n\r\nhttps://6pr5pg.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1050   320 Papineau Avenue, QC  H2k 4j5\r\nLooking out for you, Danuta Fortenberry.', '2025-12-29 02:23:51', 0),
(86, 'Maryann', '', 'Submit misihbatik.com to GoogleSearchIndex and have it displayed in web search results.\r\nList misihbatik.com now at https://searchregister.net', '2025-12-31 00:48:43', 0),
(87, 'Malcolm', '', 'World\'s First AI App That Creates\r\nCinematic Clips, Shorts & Reels Completely Hands-Free\r\nIn 100s Of Language - In Just 60 Seconds\r\n\r\nhttps://bwzph2rqzdyw7vuh.site/MagicClipsAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis message is sent to you \r\nas we believe \r\nthe offer we provide \r\nmay interest you.\r\n\r\nIf you don’t want to receive \r\nfurther communications from us, \r\nplease click here to \r\nstop receiving emails:\r\n\r\nhttps://bwzph2rqzdyw7vuh.site/unsub?domain=misihbatik.com \r\nAddress: Address: 7097   Funkevanget 27, REGION SJALLAND  1908\r\nLooking out for you, Malcolm Annand.', '2026-01-02 21:18:15', 0),
(88, 'Jacquie', '', 'Why do some books sell millions of copies while others fail?\r\n\r\nThe answer isn\'t luck. It’s Psychology. \r\n\r\nThe book that currently dominates the charts—selling over 272 copies daily—was built on a very specific scientific foundation. It took deep behavioral principles and simplified them into \"Tiny\" steps.\r\n\r\nhttps://center303-center303.site/TinyActionBooks?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis message is sent to you \r\nas we believe \r\nthe offer we provide \r\ncould be relevant to you.\r\n\r\nIf you don’t want to receive \r\nany more messages from us, \r\nplease click here to \r\nopt out:\r\n\r\nhttps://center303-center303.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1021   1 Netherpark Crescent, NA  Sg1 2yl\r\nLooking out for you, Jacquie Halse.', '2026-01-02 22:30:40', 0),
(89, 'Willy', '', 'Apple HATES This... But They Can\'t Stop Me From Showing You How I Built A Money-Making App In 12 Minutes\r\nNow I\'m Handing You The Exact System To Do The Same — Zero Coding Required\r\n\r\nhttps://bandardewi8.site/MeeloAppEmpire?misihbatik.com\r\n\r\nYou received this notification \r\nas we think \r\nthe offer we provide \r\nmay interest you.\r\n\r\nIf you no longer wish to get \r\nany more messages from us, \r\nsimply \r\nstop receiving emails:\r\n\r\nhttps://bandardewi8.site/unsub?domain=misihbatik.com \r\nAddress: Address: 8294   Lindenstrasse 8, BURGENLAND  5541\r\nLooking out for you, Willy Starr.', '2026-01-02 23:32:39', 0),
(90, 'Christy', '', 'Imagine launching a viral, faceless \r\nYouTube, TikTok, or Instagram channel \r\nin just minutes...\r\n(And Then Your new Channel \r\nautomatically Creates AND posts videos FOR YOU...\r\nSo you NEVER HAVE TO TOUCH IT, AGAIN?)\r\n\r\nThis is 100% AUTOMATED, so once you set it up, you never have to lift a finger!\r\n\r\nhttps://cola52.site/TrafficSupernova?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis message is sent to you \r\nbecause we think \r\nthe offer we provide \r\nmay be relevant to you.\r\n\r\nIf you don’t want to receive \r\nany more messages from us, \r\nyou can \r\nstop receiving emails:\r\n\r\nhttps://cola52.site/unsub?domain=misihbatik.com \r\nAddress: Address: 7736   Feldham 87, BURGENLAND  7474\r\nLooking out for you, Christy Hardey.', '2026-01-03 03:08:07', 0),
(91, 'Mitchel', '', 'Trend Hunter AI gives you Real-Time Data \r\nTo Create Hot-Selling Amazon KDP eBooks \r\nThat Pay You Monthly Royalties for Years To come...\r\n\r\nhttps://cr1y5t.site/TrendHunterAI?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nas we think \r\nthe offer we provide \r\nmight be of interest to you.\r\n\r\nIf you do not wish to receive \r\nfuture messages from us, \r\nplease click here to \r\nstop receiving emails:\r\n\r\nhttps://cr1y5t.site/unsub?domain=misihbatik.com \r\nAddress: Address: 3442   Alsterkrugchaussee 54, BY  91457\r\nLooking out for you, Mitchel Jevons.', '2026-01-03 05:09:19', 0),
(92, 'Aurelia', '', 'What If You Could Teach Any Topic Online...\r\nWithout Being a Subject Expert?\r\n\r\nhttps://connectwithseo.site/AIProfessor?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou received this notification \r\nbecause we think \r\nour offer \r\nmay be relevant to you.\r\n\r\nIf you don’t want to receive \r\nadditional emails from us, \r\nsimply \r\nunsubscribe from these emails:\r\n\r\nhttps://connectwithseo.site/unsub?domain=misihbatik.com \r\nAddress: Address: 5839   12 Sandyhill Rd, NA  Ll60 7gr\r\nLooking out for you, Aurelia Haywood.', '2026-01-03 05:44:18', 0),
(93, 'Armand', '', 'World\'s First AI Agent Powered By ChatGPT-5…\r\nThat Writes And Ranks Anything We Want… On The First Page Of Google… With ZERO SEO. And Zero Ads… \r\n\r\nhttps://www.youtube.com/@AISolutionsTop', '2026-01-03 10:28:03', 0),
(94, 'Margaret', '', 'Hello,\r\n\r\nWe have a special opportunity that could significantly boost traffic and visibility for your website misihbatik.com.\r\n\r\nWhat if you could drive real, targeted website traffic automatically using AI — without paid ads, complicated setups, or ongoing management?\r\n\r\nThat’s exactly what AI Traffic Whale delivers.\r\n\r\nAI Traffic Whale uses advanced AI technology to generate consistent, high-quality traffic from multiple sources, helping websites increase exposure, improve engagement, and grow faster — all on autopilot. No technical skills required, no monthly ad spend, and no complex tools to manage.\r\n\r\nYou set it up once, and the AI does the work for you.\r\n\r\n See how it works here: https://traffic.vinhgrowth.com\r\n\r\nYou are receiving this message because we believe this offer may be relevant to your website.\r\n\r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\n\r\nhttps://vinhgrowth.com/unsubscribe?domain=misihbatik.com\r\n\r\nAddress: 60 Crown Street, London\r\n\r\nLooking out for you,\r\n\r\nMargaret Julia', '2026-01-20 12:13:57', 0),
(95, 'Elliot', '', 'SoundSparkGenerator is a cloud-based tool that lets you create custom music styles in seconds by mixing genres, instruments, and vocal options. \r\n\r\nhttps://finsup.site/SoundSparkGenerator\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721\r\n', '2026-01-20 22:06:43', 0),
(96, 'Micheline', '', 'Book Ninja does everything for you in mINUTES,\r\nbuilding you a passive income for years to come...\r\nhttps://facommunication.site/BookNinja\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://facommunication.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2026-01-21 05:29:22', 0),
(97, 'Darren', '', 'World\'s First AI App That Creates\r\nCinematic Clips, Shorts & Reels Completely Hands-Free\r\nIn 100s Of Language - In Just 60 Seconds\r\n\r\nhttps://fitgirlpack.site/MagicClipsAI\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://fitgirlpack.site/unsubscribe?domain=misihbatik.com\r\nAddress: 209 West Street Comstock Park, MI 49321', '2026-01-21 05:58:11', 0),
(98, 'Belinda', '', 'Apple HATES This... But They Can\'t Stop Me From Showing You How I Built A Money-Making App In 12 Minutes\r\nNow I\'m Handing You The Exact System To Do The Same — Zero Coding Required\r\nhttps://hitclub66.site/MeeloAppEmpire\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are contacted because we consider it relates to your work.  \r\nIf you wish to exit the list, please visit here to UNSUBSCRIBE:  \r\nhttps://hitclub66.site/unsubscribe?domain=misihbatik.com  \r\nAddress: 209 West Street Comstock Park, MI 49321  \r\nRegards, Ethan Parker', '2026-01-21 11:22:46', 0),
(99, 'Carole', '', 'Hi,\r\n\r\nAdd misihbatik.com to GoogleSearchIndex and have it displayed in search results!\r\n\r\nList misihbatik.com now at https://searchregister.net', '2026-01-23 02:58:11', 0),
(100, 'Lily', '', 'Users search using AI more & more.\r\n\r\nAdd misihbatik.com to our AI-optimized directory now to increase your chances of being recommended / mentioned.\r\n\r\nList it here:  https://AIREG.pro', '2026-01-24 03:30:58', 0),
(101, 'Clayton', '', 'While you’re rotting away building complex funnels and burning cash on ads that don’t convert, Amazon is paying out over half a billion dollars in royalties to people who aren’t even \"writers\". You’re working too hard for pennies. Stop being a \"content slave\" and start building a digital asset portfolio that actually pays while you sleep. Book Ninja is an AI-powered beast that uses nine different tools to research, write, and design high-demand books in under 4 minutes.\r\nNo writing, no design skills, and zero marketing are required because Amazon already has the buyers waiting for you. Simply pick a niche, click a button, and upload your assets to Amazon, Etsy, or Shopify to start stacking royalties 24/7. Every day you hesitate is another day you are literally handing your share of that $520M to someone else who was faster than you. Stop wondering \"what if\" and start collecting—it\'s 100% risk-free for 30 days.\r\n\r\nhttps://jrvtns4nrv9jekfx.site/BookNinja?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nbecause we believe \r\nwhat we’re offering \r\ncould be useful to you.\r\n\r\nIf you don’t want to receive \r\nfurther communications from us, \r\nyou can \r\nunsubscribe:\r\n\r\nhttps://jrvtns4nrv9jekfx.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1713   2859 Wilson Avenue, TX  75074\r\nLooking out for you, Clayton Darbonne.', '2026-01-26 23:52:22', 0),
(102, 'Hermine', '', 'Stop kidding yourself. To a busy business owner, your \"SEO\" or \"Ads\" pitch is just more noise they’ve heard a thousand times. You’re begging for attention and getting ignored because you’re selling confusing services instead of providing instant, usable value. You aren\'t an authority; you\'re just another salesperson in their inbox.\r\nLocal Toolkit Fortune flips the script: you stop pitching and start owning the platform they actually use daily. We give you a complete, ready-to-launch website with 20 essential tools—like QR generators and Wi-Fi cards—that require zero technical skills or API keys. With 10 free tools to build trust and 10 premium tools to generate automated profits, you finally become the \"go-to\" resource instead of a desperate lead-chaser. \r\nGet Local Toolkit Fortune Now: https://nightbet.site/LocalToolkitFortune?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nsince we believe \r\nwhat we’re offering \r\ncould be relevant to you.\r\n\r\nIf you no longer wish to get \r\nany more messages from us, \r\nsimply \r\nunsubscribe from these emails:\r\n\r\nhttps://nightbet.site/unsub?domain=misihbatik.com \r\nAddress: Address: 3511   Kanaalpad Noord Oost 141, ZH  2231 Jp\r\nLooking out for you, Hermine Garrison.', '2026-01-27 05:28:18', 0),
(103, 'Tiara', '', 'Let’s be honest: your business is invisible because you have zero traffic. You’re wasting hours \"creating content\" and editing videos that nobody watches, while the pros are stealing all the views. Most marketers fail because they are tired of the grind. Stop trying to be a filmmaker and start using a shortcut that actually works while you sleep.\r\nI’m using a \"Secret Script\" that auto-creates viral shorts in my browser in seconds—no recording, no editing, and zero technical skills required. YouTube literally forces traffic to these videos, accounting for 90% of the views; I banked 678 visitors in 25 hours from a single \"lucky accident\". This is your last point of access to get 100s of daily visitors for a one-time payment of $17. Either grab this unfair advantage now or keep struggling with an empty shop.\r\nAccess the Script & Instructions Here: https://kotel.site/10SecondScrollTraffic?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message \r\nas we believe \r\nthe offer we provide \r\ncould be relevant to you.\r\n\r\nIf you no longer wish to get \r\nfuture messages from us, \r\nplease click here to \r\nunsubscribe from these emails:\r\n\r\nhttps://kotel.site/unsub?domain=misihbatik.com \r\nAddress: Address: 8625   33 Ageston Road, QLD  4307\r\nLooking out for you, Tiara Brien.\r\n', '2026-01-27 06:03:37', 0),
(104, 'Dorthy', '', 'Stop lying to yourself. If you’re stuck selling one-off products, you aren’t a business owner—you’re a slave to the next sale. Every single month, your bank account resets to zero, and you’re forced back onto the \"entrepreneurial hamster wheel\". It’s exhausting, it\'s demoralizing, and it’s stealing your financial freedom.\r\nThe R.A.P.I.D. TimeShift™ System is your only way out. It is a \"set-it-and-forget-it\" blueprint designed to build predictable monthly income that deposits money into your account like clockwork.\r\n\r\nGet Out of the Trap Here: https://indianxvideos.site/RapidRecurringRevenue?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nThis message is sent to you \r\nbecause we believe \r\nthis offer \r\nmay interest you.\r\n\r\nIf you no longer wish to get \r\nany more messages from us, \r\nplease click here to \r\nunsubscribe:\r\n\r\nhttps://indianxvideos.site/unsub?domain=misihbatik.com \r\nAddress: Address: 6036   87 Nerrigundah Drive, VIC  3984\r\nLooking out for you, Dorthy Volz.', '2026-01-27 14:29:10', 0),
(105, 'Monty', '', 'Face it: you’re failing with AI video because you have no idea what to write. Powerful tools like Google Veo are a waste of money if you don\'t have the exact \"magic words\" to command them,. While you waste hours on trial and error, your competitors are using our 22,222 battle-tested prompts to churn out professional, jaw-dropping content in seconds,. You\'re either the one creating the content, or the one being replaced by it.\r\nStop being an amateur and take the shortcut. Mega Prompt Studio gives you the ultimate library of 100+ categories to dominate the market instantly,. Best of all? You get Full Private Label Rights, meaning you can resell this entire goldmine and keep 100% of the profit for yourself,. The price increases with every single sale—grab it now or pay more later.\r\n\r\nhttps://juj7pb.site/MegaPromptStudio?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message \r\nbecause we believe \r\nour offer \r\ncould be relevant to you.\r\n\r\nIf you do not wish to receive \r\nany more messages from us, \r\nsimply \r\nopt out:\r\n\r\nhttps://juj7pb.site/unsub?domain=misihbatik.com \r\nAddress: Address: 1705   68 High Street, NA  Ex16 3th\r\nLooking out for you, Monty Coates.', '2026-01-27 14:29:31', 0),
(106, 'Van', '', 'Stop acting like a starving artist and wasting hours \"inventing demand\" for products nobody wants. While you’re stuck in \"prompt roulette\" and watching your generic listings stay flat for months, there is a $12.96 billion market laughing at your effort. You’re fighting for scraps because you’re starting from zero, while the pros are busy \"stealing\" an audience that is already obsessed and ready to buy.\r\nThe secret is the 80/20 Rule: 20% of public domain figures drive 80% of the sales. Easy AI Popular Figure Public Domain hands you the keys to this vault with 250 proven prompts and a Custom GPT that does 99% of the work for you. You can either keep screaming into the void with products that don\'t sell, or you can use our 2-step multiplier to hijack existing traffic and finally start winning.\r\nStop Guessing. Start Scaling: https://playfix.site/EasyAI?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are receiving this message \r\nas we think \r\nour offer \r\nmay interest you.\r\n\r\nIf you don’t want to receive \r\nadditional emails from us, \r\nplease click here to \r\nunsubscribe from these emails:\r\n\r\nhttps://playfix.site/unsub?domain=misihbatik.com \r\nAddress: Address: 4638   27 Simone Weil Avenue, NA  Bs28 1wx\r\nLooking out for you, Van Chew.', '2026-01-28 12:01:50', 0),
(107, 'Luella', '', 'Stop letting the \"big players\" steal your commissions while you rot in affiliate rejection hell because you have no track record. You’re failing because you have no list, no YouTube channel, and no authority—and frankly, the industry doesn\'t care about your struggle. But for literally one single dollar, we are handing you guaranteed approval on a silver platter and giving you 100% front-end commissions so you can finally be in profit after your very first sale.\r\nIf you can’t invest the price of a cheap coffee to have a Top 5% affiliate promote your link for you, then quit now and stay broke. This is a completely hands-off, passive system where we do absolutely everything—no tech skills, no website, and zero promoting required from your side. The price is about to skyrocket to a realistic level, so either take fast action or keep watching others get rich.\r\nGET ACCESS FOR $1 NOW: https://luckyslots303.site/NewYearIncomeSystem?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nbecause we think \r\nour offer \r\nmay be relevant to you.\r\n\r\nIf you would prefer not to receive \r\nadditional emails from us, \r\nsimply \r\nunsubscribe:\r\n\r\nhttps://luckyslots303.site/unsub?domain=misihbatik.com \r\nAddress: Address: 2862   Waidackergasse 55, BURGENLAND  4971\r\nLooking out for you, Luella Doucette.\r\n', '2026-01-28 12:57:26', 0),
(108, 'Otilia', '', 'Stop over-complicating. Most \"AI tools\" are just more work for you to learn.\r\nReplic8 is different. It’s a fully built AI closing system that’s already trained to do the hard work: answering calls, following up, and booking appointments for businesses 24/7.\r\nThe pain for business owners is real: they spend 50k−100k on staff who miss calls, give attitude, or quit. You offer them a \"try before you buy\" freebie that actually works. Once they see the appointments rolling in, they won’t want to turn it off.\r\nThe Math:\r\n• No tech skills or sales experience needed.\r\n• Simple copy-paste setup.\r\n• $1,000/month per client in recurring income.\r\nAccess Replic8 Before the Rest Of The World Wakes Up: https://seofaucet.site/Replic8?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou are getting this email \r\nsince we believe \r\nthe offer we provide \r\nmight be of interest to you.\r\n\r\nIf you would prefer not to receive \r\nadditional emails from us, \r\nsimply \r\nunsubscribe:\r\n\r\nhttps://seofaucet.site/unsub?domain=misihbatik.com \r\nAddress: Address: 6471   222 Warner Street, FL  33311\r\nLooking out for you, Otilia Salier.', '2026-01-30 07:29:03', 0),
(109, 'Mason', '', 'How much longer will you endure the \"soul-sucking\" 9-5 grind and the constant anxiety of unpaid bills while your life slips away? You are trapped in a rat race, wasting time on \"systems\" that fail while billionaires exploit the technology you should be using. It is time to stop being a victim of an annoying boss and start leveraging the same Facebook loophole that the giants use to generate massive results.\r\nCash Genie A.I. is your automated shortcut to freedom, doing all the heavy lifting for you without ads, SEO, or any technical headaches. This \"done-for-you\" system works on any device—even an old phone—and allows you to activate a secret link in just three simple steps to start siphoning passive commissions 24/7. Grab your access for a tiny one-time fee before the price skyrockets to a monthly subscription\r\n\r\nhttps://redirect1.site/CashGenieAI?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou received this notification \r\nbecause we believe \r\nour offer \r\ncould be relevant to you.\r\n\r\nIf you do not wish to receive \r\nfurther communications from us, \r\nsimply \r\nopt out:\r\n\r\nhttps://redirect1.site/unsub?domain=misihbatik.com \r\nAddress: Address: 6414   Via Capo Le Case 137, BZ  39030\r\nLooking out for you, Mason Grayndler.', '2026-01-30 12:29:04', 0),
(110, 'Ophelia', '', 'Stop lying to yourself. You’re drowning in manual outreach and editing \"fluffy\" AI garbage that editors reject in seconds. Every minute you waste wrestling with generic ChatGPT prompts is a minute your competitors are stealing your traffic, your rankings, and your commissions.\r\nThe Guest Post Affiliate Profits AI Suite is the only 3-step automated machine that actually delivers: it finds the blogs, crafts the perfect pitch, and writes approval-ready content for you. Grab the full PLR rights now and turn this into your own profit machine for a single, one-time payment—before the \"manual\" dinosaurs go extinct.\r\n\r\nhttps://selogel.site/GuestPost?domain=misihbatik.com \r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nYou’re receiving this email \r\nas we believe \r\nthis offer \r\nmay interest you.\r\n\r\nIf you no longer wish to get \r\nfurther communications from us, \r\nsimply \r\nopt out:\r\nhttps://selogel.site/unsub?domain=misihbatik.com \r\nAddress: Address: 6517   Jaap Edenstraat 25, NH  1067 Rx\r\nLooking out for you, Ophelia Baudin.\r\n', '2026-01-30 15:56:47', 0),
(111, 'Rebecca', '', 'Only 3 EASY Clicks- Smartly Create & Sell High Quality Images, 4K HD Videos, Smart AI ChatBot, SEO Friendly Content, High Converting Sales Copies, Stunning Graphics & Arts Etc to Hungry Audience For Top Dollars\r\n\r\nhttps://djfun2desi.site/AIModelSuite?misihbatik.com\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://djfun2desi.site/unsubscribe?domain=misihbatik.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2026-02-02 09:33:44', 0),
(112, 'Leila', '', 'Improve your seo rank with professional seo backlinks! \r\nBonusBacklinks.com - we provide daily backlinks and bring website clicks to your page EVERY DAY:\r\n\r\n+ Take 85% SALE\r\n+ Trusted daily seo backlinks\r\n+ Real web traffic\r\n+ Prices as low as $1\r\n+ Bonus coupon codes:\r\n\r\nhttps://BonusBacklinks.com/85deal\r\n\r\nBonusBacklinks.com - daily backlinks and website traffic to boost your page every day', '2026-02-03 02:53:24', 0),
(113, 'Carrie', '', 'Stop losing money on visitors who leave websites and start automatically redirecting that \"wasted\" traffic toward your own offers for as little as five cents per person. Exit Traffic Network provides a completely hands-free, set-it-and-forget-it system that captures real desktop traffic from established platforms while you sleep\r\nhttps://www.youtube.com/watch?v=3013L2Yxg1k', '2026-02-14 21:09:36', 0),
(114, 'Frieda', '', 'Stop wasting months on content creation and start scaling instantly with a ready-made library of 77 professional relationship eBooks you can rebrand and sell as your own. Gain full ownership of high-demand, evergreen assets with unrestricted PLR to power your memberships and coaching programs while keeping 100% of the profits.\r\n\r\nhttps://www.youtube.com/watch?v=TUQ7Rumq1ZA', '2026-02-21 05:33:27', 0),
(115, 'Damion', '', 'Automate your business training and customer education with human-like AI teachers that explain any topic without you ever having to appear on camera. Scale your company’s knowledge delivery 24/7 and eliminate the cost of hiring expensive instructors using this 100% automated teaching system.\r\n\r\nhttps://www.youtube.com/watch?v=mHujw2NMdIU', '2026-02-21 12:42:39', 0),
(116, 'Denny', '', 'Automate your income with our AI system that generates all your content for you, delivering up to $3,000 monthly without the need for selling or hiring. Simply post ready-made materials to a unique platform with free lifetime traffic and receive direct payments while the system does all the heavy lifting for you.\r\n\r\nhttps://www.youtube.com/watch?v=yy-jNgaxPbs', '2026-02-24 06:18:02', 0),
(117, 'Kam', '', 'Stop wasting your budget on expensive ads and complex tech by implementing a 30-day AI-driven roadmap that automates 80% of your content creation and lead generation. Scale your business effortlessly using viral 5-second videos and proven conversion scripts to turn free traffic into consistent revenue for just $17,,,.\r\n\r\nhttps://www.youtube.com/watch?v=NTlA-HHd478', '2026-02-24 09:17:30', 0);

-- --------------------------------------------------------

--
-- Table structure for table `slider_image`
--

CREATE TABLE `slider_image` (
  `id` int(11) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `image` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider_image`
--

INSERT INTO `slider_image` (`id`, `keterangan`, `image`, `status`) VALUES
(1, 'Gambar Kursi', 'ef09cd5475b2fae893f9d6fa6d270ad1.png', 0),
(3, 'Gambar Batik', '6c7cfa81a474f7e6e2c2f2ae21de3482.png', 0),
(4, 'Gambar Batik Wanita', 'webpwoman.webp\r\n', 0),
(5, 'Kebaya Wanita', '98960508577d48d1a4c2821ea95c2b0c.png', 0),
(6, 'Gambar Misih', '08ce5d0d712c87a9759a64cdc9b3b171.jpg', 0),
(7, 'AI Misih', 'fe11fc75dffd985048562aca036651be.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sosmed`
--

CREATE TABLE `sosmed` (
  `id` int(11) NOT NULL,
  `sosmed` varchar(50) DEFAULT NULL,
  `link` text DEFAULT NULL,
  `status` enum('1','0') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sosmed`
--

INSERT INTO `sosmed` (`id`, `sosmed`, `link`, `status`) VALUES
(1, 'Instagram', 'https://www.instagram.com/misih_batik/?igsh=MXZlNHM3bDE4aDlpag%3D%3D', '1');

-- --------------------------------------------------------

--
-- Table structure for table `tagline_home`
--

CREATE TABLE `tagline_home` (
  `id` int(11) NOT NULL,
  `header` varchar(100) DEFAULT NULL,
  `tagline` varchar(200) NOT NULL,
  `caption` varchar(100) NOT NULL,
  `color` varchar(20) DEFAULT NULL,
  `testimoni` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tagline_home`
--

INSERT INTO `tagline_home` (`id`, `header`, `tagline`, `caption`, `color`, `testimoni`) VALUES
(1, 'MISIH BATIK', 'Misih Batik', 'Bersama menjadi lebih baik', '#804000', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tentang`
--

CREATE TABLE `tentang` (
  `id` int(11) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tentang`
--

INSERT INTO `tentang` (`id`, `keterangan`) VALUES
(1, '<p>But I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system, and expound the actual teachings of the great explorer of the truth, the master-builder of human happiness. No one rejects, dislikes, or avoids pleasure itself, because it is pleasure, but because those who do not know how to pursue pleasure rationally encounter consequences that are extremely painful. Nor again is there anyone who loves or pursues or desires to obtain pain of itself, because it is pain, but because occasionally circumstances occur in which toil and pain can procure him some great pleasure. To take a trivial example, which of us ever undertakes laborious physical exercise, except to obtain some advantage from it? But who has any right to find fault with a man who chooses to enjoy a pleasure that has no annoying consequences, or one who avoids a pain that produces no resultant pleasure?</p>\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `status` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`id`, `nama`, `keterangan`, `image`, `status`) VALUES
(1, 'Ulyaa Saja  Kemarin Nih', 'is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book', '33f30217a1b1f69dbda9393eca99eeb9.png', 1),
(2, 'Sebut saja Umi', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using', 'b450e0395ab41a562ced7c30da067a30.png', 1),
(3, 'Avita', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using', '7e6953340a80b6e7d6c4d2a5e1557e25.png', 1),
(4, 'Yudha Aris K', 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using', '5244e2674a558e791fa4af582b5c2cf8.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `level` tinyint(1) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`, `level`, `status`, `created_at`) VALUES
(1, 'Administrator', 'admin', 'f3e1e44d5642765301e54e6520cc71d278f55d7a1a6936aaf2ef227204955291', 1, 1, '2023-11-15 14:04:43'),
(2, 'Float', 'floating', '465c194afb65670f38322df087f0a9bb225cc257e43eb4ac5a0c98ef5b3173ac', 1, 0, '2023-11-15 21:22:28'),
(3, 'Administrator', 'adminku', '465c194afb65670f38322df087f0a9bb225cc257e43eb4ac5a0c98ef5b3173ac', 1, 1, '0000-00-00 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`idcart`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`idcustomer`);

--
-- Indexes for table `foto_product`
--
ALTER TABLE `foto_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keuntungan`
--
ALTER TABLE `keuntungan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_old`
--
ALTER TABLE `product_old`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `responden`
--
ALTER TABLE `responden`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider_image`
--
ALTER TABLE `slider_image`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sosmed`
--
ALTER TABLE `sosmed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tagline_home`
--
ALTER TABLE `tagline_home`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tentang`
--
ALTER TABLE `tentang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `idcart` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `idcustomer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `foto_product`
--
ALTER TABLE `foto_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `keuntungan`
--
ALTER TABLE `keuntungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_old`
--
ALTER TABLE `product_old`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `responden`
--
ALTER TABLE `responden`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `slider_image`
--
ALTER TABLE `slider_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sosmed`
--
ALTER TABLE `sosmed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tagline_home`
--
ALTER TABLE `tagline_home`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tentang`
--
ALTER TABLE `tentang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
