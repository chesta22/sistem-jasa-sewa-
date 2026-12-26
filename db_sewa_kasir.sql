-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 26, 2026 at 02:24 AM
-- Server version: 8.0.30
-- PHP Version: 8.5.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sewa_kasir`
--

-- --------------------------------------------------------

--
-- Table structure for table `layanan_sewa`
--

CREATE TABLE `layanan_sewa` (
  `id` int NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL DEFAULT 'Hari',
  `tarif` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `layanan_sewa`
--

INSERT INTO `layanan_sewa` (`id`, `kode`, `nama_layanan`, `satuan`, `tarif`) VALUES
(1, 'SW-01', 'Kamera DSLR + Lensa Kit', 'Hari', 120000),
(2, 'SW-02', 'Proyektor HDMI + Layar', 'Hari', 150000),
(3, 'SW-03', 'Sound System Portable', 'Hari', 200000),
(4, 'SW-04', 'PC Gaming Rental', 'Jam', 15000),
(6, 'SW-05', 'Vespa elektrik', 'Jam', 30000);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_sewa`
--

CREATE TABLE `transaksi_sewa` (
  `id` int NOT NULL,
  `no_struk` varchar(30) NOT NULL,
  `nama_penyewa` varchar(100) NOT NULL,
  `no_hp` varchar(25) NOT NULL,
  `layanan_id` int NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `durasi` int NOT NULL DEFAULT '1',
  `subtotal` int NOT NULL DEFAULT '0',
  `diskon` int NOT NULL DEFAULT '0',
  `total_bayar` int NOT NULL DEFAULT '0',
  `uang_dibayar` int NOT NULL DEFAULT '0',
  `kembalian` int NOT NULL DEFAULT '0',
  `status_sewa` varchar(20) NOT NULL DEFAULT 'Aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transaksi_sewa`
--

INSERT INTO `transaksi_sewa` (`id`, `no_struk`, `nama_penyewa`, `no_hp`, `layanan_id`, `tanggal_mulai`, `durasi`, `subtotal`, `diskon`, `total_bayar`, `uang_dibayar`, `kembalian`, `status_sewa`, `created_at`) VALUES
(1, 'SW-20261226091904-63', 'Chesta Mahardika', '039338383838', 6, '2026-12-26', 4, 120000, 12000, 108000, 120000, 12000, 'Selesai', '2026-12-26 09:19:04'),
(2, 'SW-20261226092317-49', 'Affan Dwi', '0898989899', 1, '2026-12-26', 6, 720000, 120000, 600000, 606000, 6000, 'Selesai', '2026-12-26 09:23:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `layanan_sewa`
--
ALTER TABLE `layanan_sewa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indexes for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_struk` (`no_struk`),
  ADD KEY `fk_layanan` (`layanan_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `layanan_sewa`
--
ALTER TABLE `layanan_sewa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  ADD CONSTRAINT `fk_layanan` FOREIGN KEY (`layanan_id`) REFERENCES `layanan_sewa` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
