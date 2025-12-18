-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2025 at 05:07 PM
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
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama`, `email`, `no_hp`, `alamat`, `tanggal_daftar`, `created_at`) VALUES
(1, 'Ahmad Rizki', 'rizki@example.com', '081234567890', 'Jl. Sudirman No. 1, Jakarta', '0000-00-00', '2025-12-17 12:55:35'),
(2, 'Siti Aminah', 'siti@example.com', '081298765432', 'Jl. Thamrin No. 2, Jakarta', '0000-00-00', '2025-12-17 12:55:35'),
(3, 'Budi Santoso', 'budi@example.com', '081345678901', 'Jl. Gatot Subroto No. 3, Jakarta', '0000-00-00', '2025-12-17 12:55:35'),
(4, 'Dewi Lestari', 'dewi@example.com', '081456789012', 'Jl. HR Rasuna Said No. 4, Jakarta', '0000-00-00', '2025-12-17 12:55:35'),
(5, 'Rian Hidayat', 'rian@example.com', '081567890123', 'Jl. Merdeka Barat No. 5, Jakarta', '0000-00-00', '2025-12-17 12:55:35'),
(6, 'Jono', 'jon@gmail.com', '6543223456543', 'Jl. Asia Afrika No. 6, Jakarta', '2025-12-17', '2025-12-17 13:04:34'),
(7, 'Hesti Purwadinata', 'hesti@mail.com', '0866666666', 'Jl. Gajah Mada No. 7, Jakarta', '0000-00-00', '2025-12-17 13:05:34'),
(8, 'Indra Bekti', 'indra@mail.com', '0877777777', 'Jl. Hayam Wuruk No. 8, Jakarta', '0000-00-00', '2025-12-17 13:05:34'),
(9, 'Joko Anwar', 'joko@mail.com', '0888888888', 'Jl. Diponegoro No. 9, Jakarta', '0000-00-00', '2025-12-17 13:05:34'),
(10, 'Kiki Saputri', 'kiki@mail.com', '0899999999', 'Jl. Imam Bonjol No. 10, Jakarta', '0000-00-00', '2025-12-17 13:05:34'),
(11, 'Luna Maya', 'luna@mail.com', '0800000000', 'Jl. Sudirman No. 45, Bandung', '0000-00-00', '2025-12-17 13:05:34'),
(12, 'Maudy Ayunda', 'maudy@mail.com', '0812121212', 'Jl. Braga No. 12, Bandung', '0000-00-00', '2025-12-17 13:05:34'),
(13, 'Nadiem Makarim', 'nadiem@mail.com', '0813131313', 'Jl. Dago No. 88, Bandung', '0000-00-00', '2025-12-17 13:05:34'),
(14, 'Opick', 'opick@mail.com', '0814141414', 'Jl. Malioboro No. 1, Yogyakarta', '0000-00-00', '2025-12-17 13:05:34'),
(15, 'Prilly Latuconsina', 'prilly@mail.com', '0815151515', 'Jl. Pahlawan No. 10, Surabaya', '0000-00-00', '2025-12-17 13:05:34');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `stok` int(11) NOT NULL,
  `stok_total` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `stok`, `stok_total`, `created_at`) VALUES
(1, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', '2005', 4, 5, '2025-12-17 12:55:35'),
(2, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', '1980', 2, 3, '2025-12-17 12:55:35'),
(3, 'Filosofi Kopi', 'Dee Lestari', 'Truedell', '2006', 4, 4, '2025-12-17 12:55:35'),
(4, 'Dilan 1990', 'Pidi Baiq', 'Pastel Books', '2014', 6, 6, '2025-12-17 12:55:35'),
(5, 'Harry Potter', 'J.K. Rowling', 'Gramedia', '2000', 2, 2, '2025-12-17 12:55:35'),
(6, 'Algoritma Pemrograman', 'Rinaldi Munir', 'Informatika', '2011', 10, 10, '2025-12-17 12:55:35'),
(7, 'Sistem Basis Data', 'Fathansyah', 'Informatika', '2012', 8, 8, '2025-12-17 12:55:35'),
(8, 'Atomic Habits', 'James Clear', 'Penguin', '2018', 12, 12, '2025-12-17 13:05:34'),
(9, 'The Psychology of Money', 'Morgan Housel', 'Harriman', '2020', 8, 8, '2025-12-17 13:05:34'),
(10, 'Rich Dad Poor Dad', 'Robert Kiyosaki', 'Plata', '1997', 15, 15, '2025-12-17 13:05:34'),
(11, 'Sapiens', 'Yuval Noah Harari', 'Harvill Secker', '2011', 6, 6, '2025-12-17 13:05:34'),
(12, 'Laut Bercerita', 'Leila S. Chudori', 'KPG', '2017', 5, 5, '2025-12-17 13:05:34'),
(13, 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', '2002', 4, 4, '2025-12-17 13:05:34'),
(14, 'Pulang', 'Tere Liye', 'Republika', '2015', 9, 9, '2025-12-17 13:05:34'),
(15, 'Hujan', 'Tere Liye', 'Gramedia', '2016', 7, 7, '2025-12-17 13:05:34'),
(16, 'Negeri 5 Menara', 'A. Fuadi', 'Gramedia', '2009', 10, 10, '2025-12-17 13:05:34'),
(17, 'Mariposa', 'Luluk HF', 'Coconut Books', '2018', 8, 8, '2025-12-17 13:05:34'),
(18, 'Madilog', 'Tan Malaka', 'Narasi', '1943', 3, 3, '2025-12-17 13:05:34'),
(19, 'Bicara Itu Ada Seninya', 'Oh Su Hyang', 'Bhuana', '2018', 11, 11, '2025-12-17 13:05:34'),
(20, 'Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', 'Grasindo', '2016', 14, 14, '2025-12-17 13:05:34'),
(21, '1984', 'George Orwell', 'George Orwell', '1984', 5, 5, '2025-12-17 13:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_pinjam` int(11) NOT NULL,
  `id_anggota` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `tgl_dikembalikan` date DEFAULT NULL,
  `status` enum('Dipinjam','Kembali') DEFAULT 'Dipinjam',
  `denda` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_pinjam`, `id_anggota`, `id_buku`, `tgl_pinjam`, `tgl_kembali`, `tgl_dikembalikan`, `status`, `denda`) VALUES
(1, 1, 1, '2025-12-12', '2025-12-15', NULL, 'Dipinjam', 0),
(2, 2, 2, '2025-12-17', '2025-12-20', NULL, 'Dipinjam', 0),
(3, 3, 4, '2025-12-07', '2025-12-10', '2025-12-10', 'Kembali', 0),
(4, 3, 3, '2025-12-17', '2025-12-20', '2025-12-17', 'Kembali', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$2RTiBXQU6Lnvh30a075gHOtb0RCxN7i18SGHRdCi/UifgOsdguBdG', '2025-12-17 12:55:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD KEY `id_anggota` (`id_anggota`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_pinjam` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
