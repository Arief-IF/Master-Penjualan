-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 27, 2020 at 11:45 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_penjualan`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `id_admin` varchar(15) NOT NULL,
  `nama_admin` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `username` varchar(15) NOT NULL,
  `password` varchar(15) NOT NULL,
  `status` varchar(15) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`id_admin`, `nama_admin`, `email`, `telepon`, `username`, `password`, `status`, `keterangan`) VALUES
('ADM01', 'Ridwan Kamil', 'ridwan@gmail.com', '089376120784', 'a', 'a', 'Aktif', '-');

-- --------------------------------------------------------

--
-- Table structure for table `tb_barang`
--

CREATE TABLE `tb_barang` (
  `id_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(25) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `harga` varchar(15) NOT NULL,
  `kategori` varchar(80) NOT NULL,
  `status` varchar(11) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_barang`
--

INSERT INTO `tb_barang` (`id_barang`, `nama_barang`, `deskripsi`, `gambar`, `harga`, `kategori`, `status`, `keterangan`) VALUES
('BRG2010001', 'Liquid ', '-', 'ic_liquid.png', '10000', 'Liquid', 'Tersedia', '-'),
('BRG2010002', 'Alat Hisap', '-', 'ic_vape.png', '10000', 'Alat', 'Tersedia', '-'),
('BRG2010003', 'strawberry cracker ', 'Nicotine : 3mg \r\nratio : 40pg\r\nbottle : 100ml', 'PHOTO-2020-10-22-15-24-17.jpg', '190000', 'Liquid', 'Tersedia', '-'),
('BRG2010004', 'manggo smothies ', 'ratio : 40pg/60pg Bottle : 60ml', 'PHOTO-2020-10-22-15-28-52 (1).jpg', '140000', 'Liquid', 'Tersedia', '-'),
('BRG2010005', 'avocado cocoa rocksalt', 'nicotine: 3mg \r\nratio: 40pg/60pg \r\nbottle : 100ml', 'PHOTO-2020-10-22-15-28-52 (2).jpg', '190000', 'Liquid', 'Tersedia', '-'),
('BRG2010006', 'oat meal ', 'nicotine : 3mg \r\nratio: 40pg/60pg\r\nbottle : 100ml\r\n', 'PHOTO-2020-10-22-15-28-52 (3).jpg', '190000', 'Liquid', 'Tersedia', '-'),
('BRG2010007', 'rocket man mod', 'Rocket man mod kit Specification : - Device Dimension: 88*54*25mm - RDA Dimension: diameter 24*30mm - Material: ABS+PC - RDA Material: Alumunium alloy+SS - Output Mode: KA/TC-SS316TC-Ni200/TC-Ti/TCR m', 'PHOTO-2020-10-22-15-30-56 (1).jpg', '650000', 'Alat', 'Tersedia', '-'),
('BRG2010008', 'smoant', 'Parameters  Ukuran: 90mm*45mm*27mm Baterai : Single baterai 18650 (dijual terpisah) Bahan: Paduan Seng Permukaan : Electroplating & CPR patch Layar : Layar OLED 0.96 inci Power output: 1-80W Kisaran K', 'PHOTO-2020-10-22-15-31-54 (1).jpg', '450000', 'Alat', 'Tersedia', '-'),
('BRG2010009', 'Oxva origin', 'Parameters: Size: 32.8x 23.5x 113.5mm Standby current: ï¼œ15ua Output power: 5- 40W Load resistance: 0.25ohm Limit resistance: 2.0ohm Single longest smoking time: 8S Battery low voltage prompt: 3.3V A', 'PHOTO-2020-10-22-15-35-01 (1).jpg', '400000', 'Alat', 'Tersedia', '-'),
('BRG2010010', 'Vapporeso targetPM80', 'Parameters: Size: 32.8x 23.5x 113.5mm Standby current: ï¼œ15ua Output power: 5- 40W Load resistance: 0.25ohm Limit resistance: 2.0ohm Single longest smoking time: 8S Battery low voltage prompt: 3.3V A', 'PHOTO-2020-10-22-15-36-14 (1).jpg', '550000', 'Alat', 'Tersedia', '-');

-- --------------------------------------------------------

--
-- Table structure for table `tb_customer`
--

CREATE TABLE `tb_customer` (
  `id_customer` varchar(15) NOT NULL,
  `nama_customer` varchar(25) NOT NULL,
  `email` varchar(25) NOT NULL,
  `telepon` varchar(12) NOT NULL,
  `alamat` text NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(15) NOT NULL,
  `status` text NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_customer`
--

INSERT INTO `tb_customer` (`id_customer`, `nama_customer`, `email`, `telepon`, `alamat`, `username`, `password`, `status`, `keterangan`) VALUES
('CTM2010002', 'Ahmad', 'ahmad@gmail.com', '123456', '', 'a', 'a', 'Aktif', ''),
('CTM2010001', 'Nico Marvels', 'nicoolpurnomo@gmail.com', '12345666', 'JL.Rayar ', 'nico', '123', 'Aktif', '');

-- --------------------------------------------------------

--
-- Table structure for table `tb_detail`
--

CREATE TABLE `tb_detail` (
  `id_detail` int(8) NOT NULL,
  `id_order` varchar(15) NOT NULL,
  `id_barang` varchar(15) NOT NULL,
  `harga` varchar(15) NOT NULL,
  `jumlah` varchar(100) NOT NULL,
  `subtotal` varchar(100) NOT NULL,
  `catatan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_detail`
--

INSERT INTO `tb_detail` (`id_detail`, `id_order`, `id_barang`, `harga`, `jumlah`, `subtotal`, `catatan`) VALUES
(2, '', 'BRG2010001', '10000', '5', '50000', '-');

-- --------------------------------------------------------

--
-- Table structure for table `tb_konfirmasi`
--

CREATE TABLE `tb_konfirmasi` (
  `id_konfirmasi` varchar(15) NOT NULL,
  `tanggal_konfirmasi` date NOT NULL,
  `jam_konfirmasi` time NOT NULL,
  `id_order` varchar(15) NOT NULL,
  `nomor_rekening` varchar(15) NOT NULL,
  `pesan` text NOT NULL,
  `nominal` varchar(100) NOT NULL,
  `status` text NOT NULL,
  `catatan` text NOT NULL,
  `bukti_bayar` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_konfirmasi`
--

INSERT INTO `tb_konfirmasi` (`id_konfirmasi`, `tanggal_konfirmasi`, `jam_konfirmasi`, `id_order`, `nomor_rekening`, `pesan`, `nominal`, `status`, `catatan`, `bukti_bayar`) VALUES
('KFM2010001', '2020-10-21', '14:27:11', 'ORD2010001', 'BRI - 12121212', 'Sudah Saya TF', '400000', 'Valid', '-', 'ic_serch.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_order`
--

CREATE TABLE `tb_order` (
  `id_order` varchar(15) NOT NULL,
  `id_customer` varchar(15) NOT NULL,
  `tanggal_order` date NOT NULL,
  `jam_order` time NOT NULL,
  `status` text NOT NULL,
  `id_admin` varchar(15) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_order`
--

INSERT INTO `tb_order` (`id_order`, `id_customer`, `tanggal_order`, `jam_order`, `status`, `id_admin`, `keterangan`) VALUES
('ORD2010001', 'CTM2010001', '2020-10-27', '10:23:21', 'Konfirmasi', 'ADM01', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `tb_barang`
--
ALTER TABLE `tb_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indexes for table `tb_customer`
--
ALTER TABLE `tb_customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indexes for table `tb_detail`
--
ALTER TABLE `tb_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `tb_konfirmasi`
--
ALTER TABLE `tb_konfirmasi`
  ADD PRIMARY KEY (`id_konfirmasi`);

--
-- Indexes for table `tb_order`
--
ALTER TABLE `tb_order`
  ADD PRIMARY KEY (`id_order`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_detail`
--
ALTER TABLE `tb_detail`
  MODIFY `id_detail` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
