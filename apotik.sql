-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Bulan Mei 2024 pada 04.34
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `apotik`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `id_barang` int(11) NOT NULL,
  `kode_barang` varchar(50) NOT NULL,
  `nama_barang` varchar(50) NOT NULL,
  `expired_date` varchar(50) NOT NULL,
  `jumlah_barang` varchar(50) NOT NULL,
  `satuan` varchar(50) NOT NULL,
  `harga_satuan` bigint(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_barang`
--

INSERT INTO `tbl_barang` (`id_barang`, `kode_barang`, `nama_barang`, `expired_date`, `jumlah_barang`, `satuan`, `harga_satuan`) VALUES
(1, '433', 'amoxcilin', '15-04-2007', '3', 'pcs', 2000),
(2, 'k9', 'diama', '09-09-2030', '09', 'pcs', 29000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_log`
--

CREATE TABLE `tbl_log` (
  `id_log` int(11) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `aktivitas` varchar(50) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_log`
--

INSERT INTO `tbl_log` (`id_log`, `waktu`, `aktivitas`, `id_user`) VALUES
(1, '0000-00-00 00:00:00', 'Login', 1),
(2, '0000-00-00 00:00:00', 'Login', 1),
(3, '0000-00-00 00:00:00', 'Login', 1),
(4, '0000-00-00 00:00:00', 'Login', 2),
(5, '2024-04-29 04:38:20', 'Login', 2),
(6, '2024-04-29 04:39:45', 'Login', 3),
(7, '2024-04-29 04:44:59', 'Login', 1),
(8, '2024-04-29 04:50:01', 'Log Out', 0),
(9, '2024-04-29 04:50:30', 'Login', 1),
(10, '2024-04-29 04:50:37', 'Log Out', 1),
(11, '2024-04-29 10:23:53', 'Login', 1),
(12, '2024-04-29 10:29:00', 'Log Out', 1),
(13, '2024-04-29 10:29:08', 'Login', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_transaksi`
--

CREATE TABLE `tbl_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `no_transaksi` bigint(50) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `jumlah_beli` bigint(50) NOT NULL,
  `total_bayar` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_transaksi`
--

INSERT INTO `tbl_transaksi` (`id_transaksi`, `no_transaksi`, `id_barang`, `tgl_transaksi`, `jumlah_beli`, `total_bayar`) VALUES
(1, 0, 0, '0000-00-00', 0, 0),
(2, 1, 1, '0000-00-00', 0, 9),
(3, 2, 0, '0000-00-00', 0, 0),
(4, 3, 0, '0000-00-00', 0, 0),
(5, 4, 2, '0000-00-00', 0, 0),
(6, 5, 1, '0000-00-00', 1, 0),
(7, 6, 2, '0000-00-00', 1, 0),
(8, 7, 1, '2024-04-29', 1, 0),
(9, 8, 1, '2024-04-29', 1, 0),
(10, 9, 1, '2024-04-29', 3, 0),
(11, 10, 1, '2024-04-29', 5, 0),
(12, 11, 1, '2024-04-29', 4, 0),
(13, 12, 1, '2024-04-29', 14, 0),
(14, 13, 1, '2024-04-29', 22, 0),
(15, 14, 1, '2024-04-29', 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `tipe_user` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `telepon` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `tipe_user`, `nama`, `alamat`, `telepon`, `username`, `password`) VALUES
(1, 'Admin', 'arief', 'tasik', '0999', 'arief', 'arief123'),
(2, 'Kasir', 'rasha', 'tasik', '0998', 'rasha', 'rasha123'),
(3, 'Gudang', 'nanda', 'tasik', '099', 'nanada', 'nanda123');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`id_barang`);

--
-- Indeks untuk tabel `tbl_log`
--
ALTER TABLE `tbl_log`
  ADD PRIMARY KEY (`id_log`);

--
-- Indeks untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tbl_log`
--
ALTER TABLE `tbl_log`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
