-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 21, 2024 at 04:02 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `apt`
--

-- --------------------------------------------------------

--
-- Table structure for table `dataobat`
--

CREATE TABLE `dataobat` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `kode` varchar(50) DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL,
  `stok` int(50) DEFAULT NULL,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `harga_jual` decimal(10,2) DEFAULT NULL,
  `supplier` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dataobat`
--

INSERT INTO `dataobat` (`id`, `nama`, `kode`, `kategori`, `stok`, `harga_beli`, `harga_jual`, `supplier`) VALUES
(1, 'Paracetamol', 'ABC123', 'Tablet Bebas', 10, 5000.00, 7000.00, 'Supplier C'),
(2, 'Amoxicillin', 'DEF456', 'Antibiotik', 4, 10000.00, 15000.00, 'Supplier A'),
(3, 'Loperamide', 'GHI789', 'Tablet Bebas', 1, 8000.00, 12000.00, 'Supplier C'),
(4, 'Promag', 'PRO123', 'Tablet Bebas', 3, 10000.00, 20000.00, 'Supplier A'),
(6, 'Survanta', 'SRV123', 'Tablet Bebas', 5, 10000.00, 20000.00, 'Supplier A'),
(9, 'Tremenza', 'TRM123', 'Tablet Bebas', 1, 15000.00, 30000.00, 'Supplier B');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `handphone` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `domisili` varchar(255) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') DEFAULT NULL,
  `agama` varchar(50) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id`, `nama`, `email`, `jabatan`, `handphone`, `alamat`, `domisili`, `jenis_kelamin`, `agama`, `foto`) VALUES
(1, 'Yosephine Sihite', 'yosephine@gmail.com', 'Kasir', '081266420424', 'Beringin', '', 'Perempuan', 'Islam', '6632c277700a1.jpg'),
(2, 'Abigael Sihite', 'abigaelsihite@gmail.com', 'Admin', '08126319802', 'Dirgantara', '', 'Perempuan', 'Budha', '664c640b8d73e.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kode` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `kontak` varchar(20) NOT NULL,
  `alamat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `nama`, `kode`, `email`, `kontak`, `alamat`) VALUES
(1, 'Supplier A', 'SUP001', 'supplierA@example.com', '08123456789', 'Jl. Contoh No. 123'),
(2, 'Supplier B', 'SUP002', 'supplierB@example.com', '08567891234', 'Jl. Contoh No. 456'),
(3, 'Supplier C', 'SUP003', 'supplierC@example.com', '08123456700', 'Jl. Contoh No. 789'),
(6, 'Supplier D', 'SUP190', 'suplierD@gmail.com', '08120948363', 'Dirgantara');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `tanggal_transaksi` datetime NOT NULL,
  `nama_staff` varchar(255) DEFAULT NULL,
  `nama_pembeli` varchar(255) DEFAULT NULL,
  `obat_terjual` text DEFAULT NULL,
  `grand_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `tanggal_transaksi`, `nama_staff`, `nama_pembeli`, `obat_terjual`, `grand_total`) VALUES
(39, '2024-05-14 22:07:27', 'yohanna', 'yaya', 'Promag (2)', 40000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `handphone` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `jabatan`, `password`, `handphone`, `foto`, `role`) VALUES
(4, 'Imelda Insania', 'imel000', 'imel@gmail.com', 'Admin', 'imel', '08126319802', '664c91786bf45.jpg', 'user'),
(5, 'Abigael Sihite', 'abi000', 'abigaelsihite@gmail.com', 'IT Maintenance', '123', '08126319802', '664c92b8e5113.jpg', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dataobat`
--
ALTER TABLE `dataobat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dataobat`
--
ALTER TABLE `dataobat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
