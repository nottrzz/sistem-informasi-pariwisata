-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 02:48 AM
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
-- Database: `dbwisata`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_userr`
--

CREATE TABLE `tb_userr` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `level` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_userr`
--

INSERT INTO `tb_userr` (`id_user`, `nama`, `username`, `password`, `level`) VALUES
(18, 'chya', 'chya', '111', 0),
(19, 'chya', 'chy', '222', 1),
(20, 'chyaa', 'user', '1212', 0),
(21, 'aaaa', 'bbb', '111', 1),
(22, 'chyaa', 'chy', '1111', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_wisataa`
--

CREATE TABLE `tb_wisataa` (
  `id_wisata` int(11) NOT NULL,
  `nama_wisata` varchar(200) NOT NULL,
  `keterangan` text NOT NULL,
  `gambar` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_wisataa`
--

INSERT INTO `tb_wisataa` (`id_wisata`, `nama_wisata`, `keterangan`, `gambar`) VALUES
(2, 'bangdaaaa', 'php ez mas', 'Screenshot 2026-01-31 164432.png'),
(4, 'wisata 2', 'apa aja dah malasss', 'Screenshot 2026-01-27 100304.png'),
(5, 'website gallery foto gacha', 'benang kelambu adalah sebuah wisata di pulau lombok yang memiliki pengunjung yang lumayan ramai', 'Screenshot 2026-01-25 130004.png'),
(6, 'Wisata blablabla', 'ini adalah sebuah wiasta blabla yang pembuatnya tidak tau bagaimana memberinya nama jadi dia mengarang nya', 'Screenshot 2026-01-31 150045.png'),
(7, 'Wisata blablabla', 'ini adalah wisata yang ngetiknya pun bingung mau ketik apa jadi yasudah adalah namanya pokonya', 'Screenshot 2026-01-31 110542.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_userr`
--
ALTER TABLE `tb_userr`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `tb_wisataa`
--
ALTER TABLE `tb_wisataa`
  ADD PRIMARY KEY (`id_wisata`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_userr`
--
ALTER TABLE `tb_userr`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `tb_wisataa`
--
ALTER TABLE `tb_wisataa`
  MODIFY `id_wisata` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
