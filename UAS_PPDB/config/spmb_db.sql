-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2025 at 02:30 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.4.5

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spmb_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `jurusan`
--

CREATE TABLE `jurusan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(50) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `tingkat` enum('SMA','SMK') NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jurusan`
--

INSERT INTO `jurusan` (`id`, `kode`, `nama`, `tingkat`, `kategori`) VALUES
(1, 'SMA_IPA', 'SMA - IPA', 'SMA', 'IPA'),
(2, 'SMA_IPS', 'SMA - IPS', 'SMA', 'IPS'),
(3, 'SMA_BAHASA', 'SMA - Bahasa', 'SMA', 'Bahasa'),
(4, 'SMK_RPL', 'SMK - Rekayasa Perangkat Lunak (RPL)', 'SMK', 'Teknologi Informasi'),
(5, 'SMK_TKJ', 'SMK - Teknik Komputer dan Jaringan (TKJ)', 'SMK', 'Teknologi Informasi'),
(6, 'SMK_MULTIMEDIA', 'SMK - Multimedia', 'SMK', 'Seni & Media'),
(7, 'SMK_OTOMOTIF', 'SMK - Teknik Otomotif', 'SMK', 'Teknik'),
(8, 'SMK_AKUNTANSI', 'SMK - Akuntansi dan Keuangan Lembaga', 'SMK', 'Bisnis'),
(9, 'SMK_PERHOTELAN', 'SMK - Perhotelan', 'SMK', 'Pariwisata'),
(10, 'SMK_BISNIS_DIGITAL', 'SMK - Bisnis Digital & Pemasaran', 'SMK', 'Bisnis'),
(11, 'SMK_ENERGI_TERBARUKA', 'SMK - Teknologi Energi Terbarukan', 'SMK', 'Teknik'),
(12, 'SMK_IOT', 'SMK - Internet of Things & Embedded Systems', 'SMK', 'Teknologi Informasi'),
(13, 'SMK_DESAIN_GRAFIS', 'SMK - Desain Grafis', 'SMK', 'Seni & Media'),
(70, 'SMK_ENERGI_TERBARUKAN', 'SMK - Teknologi Energi Terbarukan', 'SMK', 'Teknik');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_reg` varchar(50) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `jurusan_id` int(11) NOT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Menunggu','Verifikasi','Lulus','Tidak Lulus') DEFAULT 'Menunggu',
  `transkrip_filename` varchar(255) DEFAULT NULL,
  `transkrip_mime` varchar(100) DEFAULT NULL,
  `transkrip_size` int(11) DEFAULT NULL,
  `transkrip_uploaded_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_reg` (`no_reg`),
  KEY `jurusan_id` (`jurusan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `no_reg`, `nama`, `email`, `phone`, `alamat`, `jurusan_id`, `tanggal_daftar`, `status`, `transkrip_filename`, `transkrip_mime`, `transkrip_size`, `transkrip_uploaded_at`) VALUES
(1, 'REG202500A26F', 'Erlangga', 'erlangga@gmail.com', '12312312', 'SMK ANU', 7, '2025-12-21 12:35:15', 'Menunggu', 'REG202500A26F_1766320515.pdf', 'application/pdf', 198418, '2025-12-21 12:35:15');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`, `created_at`) VALUES
(1, 'Pengumuman Hasil Seleksi', 'Pengumuman hasil akan di sampaikan pada tanggal 6 Juli', '2025-12-21 13:11:31');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;