-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 10 Apr 2026 pada 04.32
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 7.3.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `parkir`
--
CREATE DATABASE IF NOT EXISTS `parkir` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `parkir`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `area_parkir`
--

CREATE TABLE `area_parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(50) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `area_parkir`
--

INSERT INTO `area_parkir` (`id_area`, `nama_area`, `kapasitas`, `keterangan`) VALUES
(1, 'gedung A', 2, 'motor'),
(2, 'gedung A', 2, 'mobil');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` text DEFAULT NULL,
  `waktu_aktivitas` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(1, 1, 'Menambah tarif baru: motor', '2026-03-13 12:31:29'),
(2, 1, 'Menambah Area Baru: gedung A', '2026-03-13 12:35:12'),
(3, 1, 'Menambah tarif baru: mobil', '2026-04-01 14:20:48'),
(4, 1, 'Menghapus tarif ID 2', '2026-04-01 14:20:58'),
(5, 1, 'Menambah tarif baru: mobil', '2026-04-10 06:23:22'),
(6, 1, 'Menambah Area Baru: gedung A', '2026-04-10 06:23:45'),
(7, 1, 'Menambah Area Baru: gedung A', '2026-04-10 07:17:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarif`
--

CREATE TABLE `tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') NOT NULL,
  `tarif_perjam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tarif`
--

INSERT INTO `tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_perjam`) VALUES
(1, 'mobil', 2000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_area_parkir`
--

CREATE TABLE `tb_area_parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(50) DEFAULT NULL,
  `kapasitas` int(5) DEFAULT NULL,
  `terisi` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_area_parkir`
--

INSERT INTO `tb_area_parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`) VALUES
(1, 'lapang b', 4, 1),
(2, 'gedung A', 3, 1),
(3, 'gedung B', 4, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `plat_nomor` varchar(15) DEFAULT NULL,
  `jenis_kendaraan` varchar(20) DEFAULT NULL,
  `warna` varchar(20) DEFAULT NULL,
  `pemilik` varchar(100) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `plat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`) VALUES
(1, 'D 4839 AB', 'mobil', 'putih', 'tifani', 8),
(2, 'D 444 AC', 'motor', 'pink', 'fani', 8),
(3, 'RQGS', 'mobil', 'merah', 'puple', 8),
(4, 'DRFSG', 'motor', 'oren', 'alika', 8),
(6, 'D 444 ACN', 'mobil', 'abu abu', 'luri', 8),
(8, 'DRFSG', 'mobil', 'merah', 'caca', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_log_aktivitas`
--

CREATE TABLE `tb_log_aktivitas` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `aktivitas` varchar(100) DEFAULT NULL,
  `waktu_aktivitas` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_log_aktivitas`
--

INSERT INTO `tb_log_aktivitas` (`id_log`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(2, 8, 'kendaraan masuk', '2026-02-03 13:16:33'),
(332, 8, 'login', '2026-02-03 13:16:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tansaksi`
--

CREATE TABLE `tb_tansaksi` (
  `id_transaksi` int(20) NOT NULL,
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime NOT NULL,
  `id_tarif` int(11) NOT NULL,
  `durasi_jam` int(5) NOT NULL,
  `biaya_total` decimal(10,0) NOT NULL,
  `status` enum('masuk','keluar') NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_area` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_tansaksi`
--

INSERT INTO `tb_tansaksi` (`id_transaksi`, `id_parkir`, `id_kendaraan`, `waktu_masuk`, `waktu_keluar`, `id_tarif`, `durasi_jam`, `biaya_total`, `status`, `id_user`, `id_area`) VALUES
(1, 3, 11, '2026-04-09 04:10:42', '2026-04-09 04:10:42', 21, 33, 10, 'keluar', 111, 222),
(2, 3, 23, '2026-04-09 04:10:42', '2026-04-09 04:10:42', 12, 2, 4000, 'masuk', 22, 32),
(3, 1, 1, '2026-04-09 05:06:08', '2026-04-09 06:06:08', 324, 1, 1000, 'masuk', 8, 1),
(4, 1, 2, '2026-04-09 05:10:16', '2026-04-09 06:10:16', 324, 1, 1000, 'masuk', 8, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tarif`
--

CREATE TABLE `tb_tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','lainnya') DEFAULT NULL,
  `tarif_per_jam` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_tarif`
--

INSERT INTO `tb_tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`) VALUES
(234, 'motor', 500),
(324, 'mobil', 1000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(50) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` enum('admin','petugas','owner') DEFAULT NULL,
  `status_aktif` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`) VALUES
(2, 'tifani', 'fani p', '111', 'petugas', 1),
(3, 'tifanii', 'faowr', '222', 'owner', 1),
(8, 'tivani aulia putri ', 'fani08', '12345', 'admin', 1),
(9, 'Tifani aulia ', 'bub_parkir', '$2y$10$sui0HJt65ng1KBvnUv.GOOUlBcP4Nia4dJ5B0rb0G3nGyUgM7MC1q', 'admin', NULL),
(10, 'Tifani aulia ', 'bub_parkir', '$2y$10$QcX20qF2onXmhFRau3W3du46lP4BKUL.h4KdxnihUntP.LRD1qbZG', 'admin', NULL),
(11, 'Tifani aulia ', 'bub_parkir', '$2y$10$wkurFZYdlut3Y.SMYBFHmubwZ16ycDaAh.C.dEf3tm9KBEaagC2x2', 'petugas', NULL),
(12, 'Tifani aulia ', 'bub_parkir', '$2y$10$FnGbA5luaV4ZLZ899LEYS.Siba7YFkvTniTNBd7j2y0f.ITVl4Bi.', 'owner', NULL),
(13, 'Tifani aulia ', 'bub_parkir', '$2y$10$CKz2GMCwx2hYTGm8hJy8WO4hSgs34vIQ2/O7583zWhERlBdrJaPZO', 'admin', NULL),
(14, 'Tifani aulia ', 'bub_parkir', '$2y$10$rYeqi.Uo1NpagIIajaAyJ.BiGjiTtf1JmJmVUWDQVXIDFHUUbrx9G', 'admin', NULL),
(15, 'tivani aulia putri', 'fani08', '$2y$10$6UCB/bC8OPcuZ47Gin8Fk.fGUY1sotsUVdfA4g4txRTJa3ezC//GW', 'admin', NULL),
(16, 'tifani', 'fani p', '$2y$10$b0VLLf3yHzPEVFnvkTbSJOTKVRXY2XZpWDTxJpqGD9SV6/A1oeNYe', 'petugas', NULL),
(17, 'Tifani aulia ', 'fani08', '$2y$10$Wb4bda1g2luIFxEs8WjqqeDNFs8I461MC4/Qwb1uYpYAQIQG35w.u', 'admin', NULL),
(18, 'tivani aulia putri', 'fani08', '$2y$10$BYRb3S5x6deKWc702jhw9OFemKiAwUMm6PyQZUEOigANL03XZLE6K', 'admin', NULL),
(19, 'tivani aulia putri', 'fani08', '$2y$10$HDZcGLjecM6e258PcHhIlODfUPEG9WlOKbFyLDY302BMs7mFsNPs6', 'admin', NULL),
(20, 'tivani aulia putri', 'fani08', '$2y$10$B.8IR3Kz5Pq7lE3olu95.uD56aOib0.dEu//YDYxWRxXtpNX/EStq', 'admin', NULL),
(21, 'tivani aulia putri', 'fani08', '$2y$10$NAFr.BEPZ3gsiA1UevjNVuahsy7fJrueJVLiru.HGpq/rqo.nEhKO', 'admin', NULL),
(22, 'tivani aulia putri', 'fani08', '$2y$10$u.WRa90cRYRK0wKAZ1nF2eR0IOv7/hpI952ou5aOFMthlWyytjivi', 'admin', NULL),
(23, 'tivani aulia putri', 'fani08', '$2y$10$w6cI3KC0./tow00TsMnkPe9XG8eBO61XgMae06hhKl9KlVWgsOuAi', 'admin', NULL),
(24, 'tivani aulia putri', 'fani08', '$2y$10$oNivtNnrs0KXXRGskAoMZud09Xt7mdRaRnC5RaoD2Ql7WazGyKJaC', 'admin', NULL),
(25, 'tivani aulia putri', 'fani08', '$2y$10$I2XOUVEHEKdWI3oWTQC6D.GyA0CeU5G6T9aQlm1R5uqPhRZgu0Ioy', 'admin', NULL),
(26, 'tivani aulia putri', 'fani08', '$2y$10$lAMiodNMiWBnsdb/xbYPieU/hb26rEa4L1CObXHf9KF7fI2y8v00.', 'admin', NULL),
(27, 'tivani aulia putri', 'fani08', '$2y$10$fywv8Y0YDJ6Se4/eNragKuGE9WKtiE2y0uh/pLebzllD2CXqT8ORG', 'admin', NULL),
(28, 'Tifani aulia ', 'fani08', '$2y$10$k0oPLF2kR91zMNqEhaCtX.zg9.XtXEwFylezkwtdUFvxZvyjtU7xG', 'admin', NULL),
(29, 'Tifani aulia ', 'fani08', '$2y$10$czXqpf2DgnjeHuPRfyIu1eCRZiSj1fiJc9nNSaQzUdDs4V89Pc47y', 'admin', NULL),
(30, 'Tifani aulia ', 'fani p', '$2y$10$rD/AdjLbTCtTDGWaWyUBZeuHcshbJTysg9mFzzXF/5oW57/KfPjCm', 'admin', NULL),
(31, 'tivani aulia putri', 'fani p', '$2y$10$NiQtAoNyWCA/aHL6L6JcAukoCRTvVDwiSEs86aVBmzO1QyBrHazWi', 'admin', NULL),
(32, 'tivani aulia putri', 'fani08', '$2y$10$x5XA3F6GaQH0cSQ4R/Pj.uUw21KLuN23iMUUX40NlKz.uIMaYFDUq', 'admin', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `area_parkir`
--
ALTER TABLE `area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id_log`);

--
-- Indeks untuk tabel `tarif`
--
ALTER TABLE `tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indeks untuk tabel `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indeks untuk tabel `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `tb_tansaksi`
--
ALTER TABLE `tb_tansaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- Indeks untuk tabel `tb_tarif`
--
ALTER TABLE `tb_tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `area_parkir`
--
ALTER TABLE `area_parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tarif`
--
ALTER TABLE `tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tb_area_parkir`
--
ALTER TABLE `tb_area_parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=333;

--
-- AUTO_INCREMENT untuk tabel `tb_tansaksi`
--
ALTER TABLE `tb_tansaksi`
  MODIFY `id_transaksi` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_tarif`
--
ALTER TABLE `tb_tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=325;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD CONSTRAINT `tb_kendaraan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`);

--
-- Ketidakleluasaan untuk tabel `tb_log_aktivitas`
--
ALTER TABLE `tb_log_aktivitas`
  ADD CONSTRAINT `tb_log_aktivitas_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `tb_user` (`id_user`);
--
-- Database: `parkir area`
--
CREATE DATABASE IF NOT EXISTS `parkir area` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `parkir area`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel area parkir`
--

CREATE TABLE `tabel area parkir` (
  `id_area` int(11) NOT NULL,
  `nama_area` varchar(50) NOT NULL,
  `kapasitas` int(5) NOT NULL,
  `terisi` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tabel area parkir`
--

INSERT INTO `tabel area parkir` (`id_area`, `nama_area`, `kapasitas`, `terisi`) VALUES
(1100, 'gedung B', 4, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel kendaraan`
--

CREATE TABLE `tabel kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `piat_nomor` varchar(15) NOT NULL,
  `jenis_kendaraan` varchar(20) NOT NULL,
  `warna` varchar(20) NOT NULL,
  `pemilik` varchar(100) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tabel kendaraan`
--

INSERT INTO `tabel kendaraan` (`id_kendaraan`, `piat_nomor`, `jenis_kendaraan`, `warna`, `pemilik`, `id_user`) VALUES
(808, 'D 251 SPL', 'toronton', 'pink', 'pani', 33660);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel login aktivita`
--

CREATE TABLE `tabel login aktivita` (
  `id_login` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `aktivitas` varchar(100) NOT NULL,
  `waktu_aktivitas` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tabel login aktivita`
--

INSERT INTO `tabel login aktivita` (`id_login`, `id_user`, `aktivitas`, `waktu_aktivitas`) VALUES
(22410, 33660, 'parkir', '2026-01-19 04:46:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel tarif`
--

CREATE TABLE `tabel tarif` (
  `id_tarif` int(11) NOT NULL,
  `jenis_kendaraan` enum('motor','mobil','bus') NOT NULL,
  `tarif_per_jam` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tabel tarif`
--

INSERT INTO `tabel tarif` (`id_tarif`, `jenis_kendaraan`, `tarif_per_jam`) VALUES
(234, 'mobil', 5000),
(324, 'motor', 2000),
(432, 'bus', 4000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel transaksi`
--

CREATE TABLE `tabel transaksi` (
  `id_parkir` int(11) NOT NULL,
  `id_kendaraan` int(11) NOT NULL,
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime NOT NULL,
  `id_tarif` int(11) NOT NULL,
  `durasi_jam` int(5) NOT NULL,
  `biaya_total` decimal(10,0) NOT NULL,
  `status` enum('masuk','keluar') NOT NULL,
  `id_use` int(11) NOT NULL,
  `id_area` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tabel transaksi`
--

INSERT INTO `tabel transaksi` (`id_parkir`, `id_kendaraan`, `waktu_masuk`, `waktu_keluar`, `id_tarif`, `durasi_jam`, `biaya_total`, `status`, `id_use`, `id_area`) VALUES
(97, 808, '2026-01-19 04:54:10', '2026-01-19 04:54:10', 324, 2, 4000, 'keluar', 3366, 1100);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel user`
--

CREATE TABLE `tabel user` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','petugas','owner') NOT NULL,
  `status_aktif` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tabel user`
--

INSERT INTO `tabel user` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `status_aktif`) VALUES
(33660, 'tivani aulia putri ', 'pani4401', 'putripani37', 'admin', 1);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tabel area parkir`
--
ALTER TABLE `tabel area parkir`
  ADD PRIMARY KEY (`id_area`);

--
-- Indeks untuk tabel `tabel kendaraan`
--
ALTER TABLE `tabel kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`);

--
-- Indeks untuk tabel `tabel login aktivita`
--
ALTER TABLE `tabel login aktivita`
  ADD PRIMARY KEY (`id_login`);

--
-- Indeks untuk tabel `tabel tarif`
--
ALTER TABLE `tabel tarif`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indeks untuk tabel `tabel transaksi`
--
ALTER TABLE `tabel transaksi`
  ADD PRIMARY KEY (`id_parkir`),
  ADD UNIQUE KEY `id_parkir` (`id_parkir`,`id_kendaraan`,`waktu_masuk`,`waktu_keluar`);

--
-- Indeks untuk tabel `tabel user`
--
ALTER TABLE `tabel user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tabel area parkir`
--
ALTER TABLE `tabel area parkir`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1101;

--
-- AUTO_INCREMENT untuk tabel `tabel kendaraan`
--
ALTER TABLE `tabel kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=809;

--
-- AUTO_INCREMENT untuk tabel `tabel login aktivita`
--
ALTER TABLE `tabel login aktivita`
  MODIFY `id_login` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22411;

--
-- AUTO_INCREMENT untuk tabel `tabel tarif`
--
ALTER TABLE `tabel tarif`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=433;

--
-- AUTO_INCREMENT untuk tabel `tabel transaksi`
--
ALTER TABLE `tabel transaksi`
  MODIFY `id_parkir` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT untuk tabel `tabel user`
--
ALTER TABLE `tabel user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33661;
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
