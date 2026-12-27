-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Sep 2021 pada 12.45
-- Versi server: 10.4.20-MariaDB
-- Versi PHP: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` varchar(40) NOT NULL,
  UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tbl_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Pelayanan'), (2, 'Antrean'), (3, 'Obat'), (4, 'Kebersihan'), (5, 'Fasilitas'), (6, 'Petugas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_masyarakat`
--

CREATE TABLE `tbl_masyarakat` (
  `id_masyarakat` int(11) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `nama` varchar(90) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_masyarakat`
--

INSERT INTO `tbl_masyarakat` (`id_masyarakat`, `nik`, `nama`, `email`, `password`) VALUES
(1, '3500000000000001', 'Warga Satu', 'warga1@example.com', 'd9a8c6c010a37fdc9850fe6d8c064880'),
(2, '3500000000000002', 'Warga Dua', 'warga2@example.com', 'e518fe30d1041b71415a3a943e970cc7'),
(4, '3500000000000003', 'Warga Tiga', 'warga3@example.com', '30abec4656e3c3a99100e255cac389c6');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengaduan`
--

CREATE TABLE `tbl_pengaduan` (
  `id_pengaduan` int(10) NOT NULL,
  `subjek_pengaduan` varchar(150) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `poli_unit` varchar(100) DEFAULT NULL,
  `tgl_pengaduan` date NOT NULL,
  `tanggal_kejadian` date DEFAULT NULL,
  `isi_pengaduan` text NOT NULL,
  `bukti_pengaduan` varchar(100) DEFAULT NULL,
  `anonim` tinyint(1) NOT NULL DEFAULT 0,
  `nomor_tiket` varchar(24) NOT NULL,
  `prioritas` enum('Rendah','Sedang','Tinggi') NOT NULL DEFAULT 'Sedang',
  `balasan_pengaduan` enum('Belum','Proses','Selesai') NOT NULL DEFAULT 'Belum',
  `id_masyarakat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_pengaduan`
--

INSERT INTO `tbl_pengaduan` (`id_pengaduan`, `subjek_pengaduan`, `id_kategori`, `poli_unit`, `tgl_pengaduan`, `tanggal_kejadian`, `isi_pengaduan`, `bukti_pengaduan`, `anonim`, `nomor_tiket`, `prioritas`, `balasan_pengaduan`, `id_masyarakat`) VALUES
(46, 'Pelayanan Dokter', 1, 'Poli Umum', '2021-04-03', NULL, 'Dokter kurang sopan ketika melayani pasien lansia. Tolong tindak tegas oknum seperti ini. Terimakasih', NULL, 0, 'SP-OLD-000046', 'Tinggi', 'Selesai', 1),
(47, 'Sarana dan Prasarana', 5, NULL, '2021-04-03', NULL, 'Sarana dan prasarana yang ada di puskesmas ini kurang memadai', NULL, 0, 'SP-OLD-000047', 'Sedang', 'Belum', 1),
(48, 'Antrian yang Lama', 2, NULL, '2021-04-03', NULL, 'Tolong perbaiki sistem antrian yang ada di puskesmas ini karena dengan sistem yang sekarang membuat pasien mengantre lebih lama dari biasanya. Mohon tanggapi secepatnya. Terimakasih', NULL, 0, 'SP-OLD-000048', 'Tinggi', 'Belum', 2),
(49, 'Pelayanan Petugas', 6, NULL, '2021-04-03', NULL, 'Petugas kurang cepat tanggap terhadap pasien yang sangat membutuhkan bantuan', NULL, 0, 'SP-OLD-000049', 'Sedang', 'Belum', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_petugas`
--

CREATE TABLE `tbl_petugas` (
  `id_petugas` int(10) NOT NULL,
  `nama` varchar(90) NOT NULL,
  `email` varchar(50) NOT NULL,
  `telepon` varchar(16) NOT NULL,
  `password` varchar(150) NOT NULL,
  `level` enum('Admin','Petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_petugas`
--

INSERT INTO `tbl_petugas` (`id_petugas`, `nama`, `email`, `telepon`, `password`, `level`) VALUES
(1, 'Admin Demo', 'admin@gmail.com', '080000000001', '21232f297a57a5a743894a0e4a801fc3', 'Admin'),
(2, 'Petugas Demo', 'petugas@gmail.com', '080000000002', 'afb91ef692fd08c445e8cb1bab2ccf9c', 'Petugas'),
(3, 'Petugas Demo 2', 'petugas2@gmail.com', '080000000003', 'afb91ef692fd08c445e8cb1bab2ccf9c', 'Petugas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_tanggapan`
--

CREATE TABLE `tbl_tanggapan` (
  `id_tanggapan` int(10) NOT NULL,
  `tgl_balas_tanggapan` date NOT NULL,
  `status_tanggapan` enum('Proses','Selesai') NOT NULL,
  `isi_tanggapan` text NOT NULL,
  `id_petugas` int(10) DEFAULT NULL,
  `id_pengaduan` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_tanggapan`
--

INSERT INTO `tbl_tanggapan` (`id_tanggapan`, `tgl_balas_tanggapan`, `status_tanggapan`, `isi_tanggapan`, `id_petugas`, `id_pengaduan`) VALUES
(6, '2021-04-03', 'Selesai', 'Sudah disampaikan kepada pihak terkait', 2, 46);

--
-- Trigger `tbl_tanggapan`
--
DELIMITER $$
CREATE TRIGGER `update_balasan` AFTER INSERT ON `tbl_tanggapan` FOR EACH ROW UPDATE tbl_pengaduan SET
balasan_pengaduan = NEW.status_tanggapan
WHERE id_pengaduan = NEW.id_pengaduan
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_masyarakat`
--
ALTER TABLE `tbl_masyarakat`
  ADD PRIMARY KEY (`id_masyarakat`);

--
-- Indeks untuk tabel `tbl_pengaduan`
--
ALTER TABLE `tbl_pengaduan`
  ADD PRIMARY KEY (`id_pengaduan`),
  ADD UNIQUE KEY `uq_tbl_pengaduan_nomor_tiket` (`nomor_tiket`);

--
-- Indeks untuk tabel `tbl_petugas`
--
ALTER TABLE `tbl_petugas`
  ADD PRIMARY KEY (`id_petugas`);

--
-- Indeks untuk tabel `tbl_tanggapan`
--
ALTER TABLE `tbl_tanggapan`
  ADD PRIMARY KEY (`id_tanggapan`);

--
-- Struktur dari tabel `tbl_password_reset`
--

CREATE TABLE `tbl_password_reset` (
  `id_reset` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `tbl_password_reset`
  ADD PRIMARY KEY (`id_reset`),
  ADD KEY `idx_password_reset_email` (`email`),
  ADD UNIQUE KEY `uq_password_reset_token` (`token_hash`);

ALTER TABLE `tbl_password_reset`
  MODIFY `id_reset` int(11) NOT NULL AUTO_INCREMENT;

--
-- Struktur dari tabel `tbl_notifikasi`
--

CREATE TABLE `tbl_notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_pengaduan` int(10) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `sudah_dibaca` tinyint(1) NOT NULL DEFAULT 0,
  `dibuat_pada` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `tbl_notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `idx_notifikasi_pengaduan` (`id_pengaduan`,`sudah_dibaca`);

ALTER TABLE `tbl_notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_masyarakat`
--
ALTER TABLE `tbl_masyarakat`
  MODIFY `id_masyarakat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengaduan`
--
ALTER TABLE `tbl_pengaduan`
  MODIFY `id_pengaduan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT untuk tabel `tbl_petugas`
--
ALTER TABLE `tbl_petugas`
  MODIFY `id_petugas` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_tanggapan`
--
ALTER TABLE `tbl_tanggapan`
  MODIFY `id_tanggapan` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- UNIQUE dan FOREIGN KEY
--
ALTER TABLE `tbl_masyarakat`
  ADD UNIQUE KEY `uq_masyarakat_nik` (`nik`),
  ADD UNIQUE KEY `uq_masyarakat_email` (`email`);
ALTER TABLE `tbl_petugas`
  ADD UNIQUE KEY `uq_petugas_email` (`email`);
ALTER TABLE `tbl_pengaduan`
  ADD CONSTRAINT `fk_pengaduan_masyarakat` FOREIGN KEY (`id_masyarakat`) REFERENCES `tbl_masyarakat` (`id_masyarakat`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pengaduan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori` (`id_kategori`) ON DELETE RESTRICT;
ALTER TABLE `tbl_tanggapan`
  ADD CONSTRAINT `fk_tanggapan_pengaduan` FOREIGN KEY (`id_pengaduan`) REFERENCES `tbl_pengaduan` (`id_pengaduan`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tanggapan_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `tbl_petugas` (`id_petugas`) ON DELETE SET NULL;
ALTER TABLE `tbl_notifikasi`
  ADD CONSTRAINT `fk_notifikasi_pengaduan` FOREIGN KEY (`id_pengaduan`) REFERENCES `tbl_pengaduan` (`id_pengaduan`) ON DELETE CASCADE;
ALTER TABLE `tbl_password_reset`
  ADD CONSTRAINT `fk_reset_email` FOREIGN KEY (`email`) REFERENCES `tbl_masyarakat` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
