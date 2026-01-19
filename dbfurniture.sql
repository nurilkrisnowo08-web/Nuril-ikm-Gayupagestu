-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2025 at 03:59 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbfurniture`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `IDCustomer` varchar(10) NOT NULL,
  `Nama` varchar(40) NOT NULL,
  `Alamat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`IDCustomer`, `Nama`, `Alamat`) VALUES
('123001', 'Zainuddin', 'Jl. Kuningan Raya'),
('123002', 'Dr. Sucipto Imanuel', 'Jl. Kebon Jeruk'),
('123004', 'Dr. MintoHarjo', 'Jl Bendungan Hilir No.17'),
('123005', 'Agus Harimulyo', 'Jl. Menteng Atas Jakarta Pusat'),
('123006', 'Vivi Nailasari', 'Jl. Kramat Luar Batang');

-- --------------------------------------------------------

--
-- Table structure for table `detail_invoice`
--

CREATE TABLE `detail_invoice` (
  `Nomor` varchar(10) NOT NULL,
  `IDProduk` varchar(10) NOT NULL,
  `Quantity` int(7) NOT NULL,
  `Total` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_invoice`
--

INSERT INTO `detail_invoice` (`Nomor`, `IDProduk`, `Quantity`, `Total`) VALUES
('0987', '12003', 2, 2140000),
('0987', '12005', 3, 5040000),
('0981', '12001', 6, 11472000),
('0982', '12004', 6, 7800000),
('0983', '12001', 7, 13384000),
('0984', '12005', 9, 15120000);

-- --------------------------------------------------------

--
-- Table structure for table `detail_produk`
--

CREATE TABLE `detail_produk` (
  `IDProduk` varchar(10) NOT NULL,
  `NomorSJ` varchar(10) NOT NULL,
  `Jumlah` int(10) NOT NULL,
  `Keterangan` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_produk`
--

INSERT INTO `detail_produk` (`IDProduk`, `NomorSJ`, `Jumlah`, `Keterangan`) VALUES
('12001', '12345', 1, 'Tersedia'),
('12004', '12341', 3, 'Tersedia dan akan Dikirim Ke Alamat'),
('12001', '12342', 4, 'Siap Dikirimkan Ke Alamat PT'),
('12004', '12343', 1, 'Siap Dikirimkan Ke Alamat PT'),
('12002', '12344', 1, 'Siap Dikirimkan Ke Rumah'),
('12001', '12341', 1, 'Siap Dikirimkan Ke Rumah');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `Nomor` varchar(10) NOT NULL,
  `IDCustomer` varchar(10) NOT NULL,
  `IDPegawai` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `PPN` int(11) NOT NULL,
  `PPH` int(11) NOT NULL,
  `Subtotal` int(20) DEFAULT NULL,
  `Perihal` varchar(70) NOT NULL,
  `TotalRp` int(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoice`
--

INSERT INTO `invoice` (`Nomor`, `IDCustomer`, `IDPegawai`, `tanggal`, `PPN`, `PPH`, `Subtotal`, `Perihal`, `TotalRp`) VALUES
('0981', '123001', '11001', '2025-06-06', 10000, 2000, NULL, 'Pembelian Produk Nakaz ', 11472000),
('0982', '123006', '1103', '2025-05-16', 10000, 2000, NULL, 'Pembelian Produk PT Askandi Yusra', 7800000),
('0983', '123005', '1105', '2025-05-16', 10000, 2000, NULL, 'Pembelian Produk PT Askandi ', 13384000),
('0984', '123002', '1104', '2025-06-07', 10000, 2000, NULL, 'Pembelian Produk Meja Receptionis', 15120000),
('0987', '123005', '1104', '2025-06-06', 10000, 2000, NULL, 'Pembelian Produk kepada PT MAS OKAN', 7180000);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `IDPegawai` varchar(10) NOT NULL,
  `Nama` varchar(40) NOT NULL,
  `Jabatan` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`IDPegawai`, `Nama`, `Jabatan`) VALUES
('11001', 'Wicaksono', 'Pengirim'),
('1103', 'Setiawan', 'Pengirim'),
('1104', 'Bayu Septian', 'Pengirim'),
('1105', 'Azis Saputra', 'Pengirim'),
('1109', 'Bambang Hidayat', 'Kasir');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `IDProduk` varchar(10) NOT NULL,
  `Nama_Produk` varchar(25) NOT NULL,
  `Satuan_Produk` int(10) NOT NULL,
  `Satuan_Harga` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`IDProduk`, `Nama_Produk`, `Satuan_Produk`, `Satuan_Harga`) VALUES
('12001', 'Gradenza', 1, 1912000),
('12002', 'Nakaz', 1, 680000),
('12003', 'Wall Molding', 10, 1070000),
('12004', 'Meja Kerja', 10, 1300000),
('12005', 'Meja Receptionis', 5, 1680000);

-- --------------------------------------------------------

--
-- Table structure for table `surat_jalan`
--

CREATE TABLE `surat_jalan` (
  `NomorSJ` varchar(10) NOT NULL,
  `IDCustomer` varchar(10) NOT NULL,
  `IDPegawai` varchar(10) NOT NULL,
  `Tgl_Surat` date NOT NULL,
  `Tgl_Pengirim` date NOT NULL,
  `Jam_Pengirim` time NOT NULL,
  `Tgl_Menerima` date NOT NULL,
  `Jam_Menerima` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_jalan`
--

INSERT INTO `surat_jalan` (`NomorSJ`, `IDCustomer`, `IDPegawai`, `Tgl_Surat`, `Tgl_Pengirim`, `Jam_Pengirim`, `Tgl_Menerima`, `Jam_Menerima`) VALUES
('12341', '123006', '1103', '2025-06-04', '2025-06-07', '08:26:00', '2025-06-11', '13:22:00'),
('12342', '123005', '1105', '2025-06-04', '2025-06-07', '12:25:00', '2025-06-11', '17:25:00'),
('12343', '123001', '11001', '0000-00-00', '0000-00-00', '00:00:00', '0000-00-00', '00:00:00'),
('12344', '123004', '1103', '2025-06-06', '2025-06-07', '09:25:00', '2025-06-11', '15:32:00'),
('12345', '123002', '11001', '2025-05-01', '2025-05-02', '10:55:26', '2025-05-03', '10:55:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`IDCustomer`);

--
-- Indexes for table `detail_invoice`
--
ALTER TABLE `detail_invoice`
  ADD KEY `IDProduk` (`IDProduk`),
  ADD KEY `Nomor` (`Nomor`);

--
-- Indexes for table `detail_produk`
--
ALTER TABLE `detail_produk`
  ADD KEY `IDProduk` (`IDProduk`),
  ADD KEY `NomorSJ` (`NomorSJ`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`Nomor`),
  ADD KEY `IDPegawai` (`IDPegawai`),
  ADD KEY `IDCustomer` (`IDCustomer`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`IDPegawai`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`IDProduk`);

--
-- Indexes for table `surat_jalan`
--
ALTER TABLE `surat_jalan`
  ADD PRIMARY KEY (`NomorSJ`),
  ADD KEY `IDCustomer` (`IDCustomer`),
  ADD KEY `IDPegawai` (`IDPegawai`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detail_invoice`
--
ALTER TABLE `detail_invoice`
  ADD CONSTRAINT `detail_invoice_ibfk_1` FOREIGN KEY (`IDProduk`) REFERENCES `produk` (`IDProduk`),
  ADD CONSTRAINT `detail_invoice_ibfk_2` FOREIGN KEY (`Nomor`) REFERENCES `invoice` (`Nomor`);

--
-- Constraints for table `detail_produk`
--
ALTER TABLE `detail_produk`
  ADD CONSTRAINT `detail_produk_ibfk_1` FOREIGN KEY (`IDProduk`) REFERENCES `produk` (`IDProduk`),
  ADD CONSTRAINT `detail_produk_ibfk_2` FOREIGN KEY (`NomorSJ`) REFERENCES `surat_jalan` (`NomorSJ`);

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`IDPegawai`) REFERENCES `pegawai` (`IDPegawai`),
  ADD CONSTRAINT `invoice_ibfk_2` FOREIGN KEY (`IDCustomer`) REFERENCES `customer` (`IDCustomer`);

--
-- Constraints for table `surat_jalan`
--
ALTER TABLE `surat_jalan`
  ADD CONSTRAINT `surat_jalan_ibfk_1` FOREIGN KEY (`IDCustomer`) REFERENCES `customer` (`IDCustomer`),
  ADD CONSTRAINT `surat_jalan_ibfk_2` FOREIGN KEY (`IDPegawai`) REFERENCES `pegawai` (`IDPegawai`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
