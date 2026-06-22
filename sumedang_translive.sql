-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 05:00 PM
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
-- Database: `sumedang_translive`
--

-- --------------------------------------------------------

--
-- Table structure for table `rute_jadwal`
--

CREATE TABLE `rute_jadwal` (
  `id` int(11) NOT NULL,
  `titik_asal` varchar(100) DEFAULT NULL,
  `titik_tujuan` varchar(100) DEFAULT NULL,
  `jam_berangkat` time DEFAULT NULL,
  `jam_tiba` time DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `kuota_kursi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rute_jadwal`
--

INSERT INTO `rute_jadwal` (`id`, `titik_asal`, `titik_tujuan`, `jam_berangkat`, `jam_tiba`, `harga`, `kuota_kursi`) VALUES
(1, 'Halte Merdeka', 'Halte Kampus', '08:00:00', '08:30:00', 5000, 19),
(2, 'Sumedang Kota', 'Bandung (Dipatiukur)', '09:00:00', '10:30:00', 10000, 30),
(3, 'Terminal Jatinangor', 'Halte Kampus', '10:30:00', '11:15:00', 3000, 15);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_tiket`
--

CREATE TABLE `transaksi_tiket` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rute_id` int(11) DEFAULT NULL,
  `kode_qr` varchar(50) DEFAULT NULL,
  `status_pembayaran` enum('Pending','Lunas') DEFAULT 'Pending',
  `tanggal_transaksi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_tiket`
--

INSERT INTO `transaksi_tiket` (`id`, `user_id`, `rute_id`, `kode_qr`, `status_pembayaran`, `tanggal_transaksi`) VALUES
(1, 1, 1, 'QR-272066', 'Lunas', '2026-06-21 14:01:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','penumpang') DEFAULT 'penumpang'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'Rakha', 'rakharifan062@gmail.com', '12345678', '2026-06-21 12:41:17', 'admin'),
(2, 'ciaaa', 'ciaa@gmail.com', '87654321', '2026-06-21 14:18:41', 'penumpang');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `rute_jadwal`
--
ALTER TABLE `rute_jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi_tiket`
--
ALTER TABLE `transaksi_tiket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `rute_id` (`rute_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `rute_jadwal`
--
ALTER TABLE `rute_jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transaksi_tiket`
--
ALTER TABLE `transaksi_tiket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi_tiket`
--
ALTER TABLE `transaksi_tiket`
  ADD CONSTRAINT `transaksi_tiket_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `transaksi_tiket_ibfk_2` FOREIGN KEY (`rute_id`) REFERENCES `rute_jadwal` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
