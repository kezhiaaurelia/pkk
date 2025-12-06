-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 06, 2025 at 05:38 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projek-pkk`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail`
--

CREATE TABLE `tb_detail` (
  `id` int NOT NULL,
  `id_transaksi` int NOT NULL,
  `id_produk` int NOT NULL,
  `jumlah` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_detail`
--

INSERT INTO `tb_detail` (`id`, `id_transaksi`, `id_produk`, `jumlah`) VALUES
(1, 1, 4, 15),
(2, 2, 4, 1),
(3, 3, 3, 5),
(4, 4, 3, 1),
(5, 5, 3, 1),
(6, 6, 3, 3),
(7, 7, 3, 5),
(8, 8, 4, 2),
(9, 9, 3, 1),
(10, 9, 4, 1),
(11, 10, 4, 3),
(12, 11, 3, 15),
(13, 12, 3, 5);

--
-- Triggers `tb_detail`
--
DELIMITER $$
CREATE TRIGGER `trg_kurangi_stok` AFTER INSERT ON `tb_detail` FOR EACH ROW BEGIN
    UPDATE tb_produk
    SET stok = stok - NEW.jumlah
    WHERE id = NEW.id_produk;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL,
  `foto` text,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id`, `nama`, `harga`, `stok`, `foto`, `deskripsi`) VALUES
(3, 'Mochi Chocolate', 7000, 64, 'mochi2.jpg', 'Manis, lembut, dan lumer di mulut~ Mochi cokelat kami dibuat dari bahan pilihan dengan isian cokelat premium. Cocok untuk hadiah atau cemilan me-time'),
(4, 'Crackers Cheesecuit', 8000, 78, 'cheesecuit.jpg', 'Crackers manis gurih yang bikin nagih! Perpaduan keju dan susu yang lembut ditambah topping oreo, pas banget buat teman minum teh sore atau cemilan nugas!');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_transaksi` int NOT NULL,
  `id_user` int NOT NULL,
  `total_harga` int NOT NULL,
  `tanggal` datetime NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `nohp` varchar(20) NOT NULL,
  `metode` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_transaksi`, `id_user`, `total_harga`, `tanggal`, `nama`, `email`, `alamat`, `nohp`, `metode`) VALUES
(1, 1, 120000, '2025-11-08 07:47:18', 'test', 'kejia@gmail.com', 'gs', '293400', 'COD'),
(3, 1, 35000, '2025-11-08 08:17:40', 'Mochi Chocolate', 'kejia@gmail.com', 'j', '09', 'Transfer Bank'),
(4, 1, 7000, '2025-11-08 08:41:18', 'kei', 'kejia@gmail.com', 'jl.kenangan', '0899999999', 'Transfer Bank'),
(5, 1, 7000, '2025-11-08 08:43:03', 'kei', 'kejia@gmail.com', 'p', '293400', 'COD'),
(6, 2, 21000, '2025-11-09 05:32:54', 'keikeii', 'keii@gmail.com', 'jl. braga', '0835759284', 'E-Wallet'),
(7, 2, 35000, '2025-11-10 23:27:45', 'test', 'kei@gmail.com', 'jl. cobain', '096335', 'Transfer Bank'),
(8, 2, 16000, '2025-11-10 23:34:57', 'cobain', 'kezhia@gmail.com', 'cobain', '0813724643', 'COD'),
(9, 4, 15000, '2025-11-11 00:28:13', 'cimut', 'cyaghasanac@gmail.com', 'arumsari', '0813724643', 'COD'),
(10, 6, 24000, '2025-11-18 00:00:39', 'farras', 'farras@gmail.com', 'bumi', '08215275176537', 'E-Wallet'),
(11, 1, 105000, '2025-12-06 04:36:59', 'kejiaaaa', 'kei@gmail.com', 'jl. braga', '089193213', 'E-Wallet'),
(12, 1, 35000, '2025-12-06 05:25:16', 'p', 'ppp@gmail.com', 'jalan jalan', '082483', 'Transfer Bank');

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text,
  `no_hp` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`id`, `username`, `role`, `email`, `password`, `alamat`, `no_hp`) VALUES
(1, 'keii', 'user', 'test_user@gmail.com', '123', 'jl. milea', '08976852579'),
(2, 'keii', 'user', 'keii@gmail.com', '111', NULL, NULL),
(3, 'admin', 'admin', 'admin@gmail.com', '222', NULL, NULL),
(4, 'cyra', 'user', 'cyaghasanac@gmail.com', '123', NULL, NULL),
(5, 'adinda', 'user', 'adindaaa@gmail.com', '111', 'bumi\r\n', ''),
(6, 'farras', 'user', 'farras@gmail.com', 'wantutri', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_detail`
--
ALTER TABLE `tb_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_detail`
--
ALTER TABLE `tb_detail`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_transaksi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_users`
--
ALTER TABLE `tb_users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
