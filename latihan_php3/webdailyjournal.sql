-- Database: `webdailyjournal`

CREATE DATABASE IF NOT EXISTS `webdailyjournal`;
USE `webdailyjournal`;

-- --------------------------------------------------------
-- Struktur tabel `user`
-- --------------------------------------------------------

CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` text NOT NULL,
  `foto` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- username: admin, password: 123456 (md5)
INSERT INTO `user` (`id`, `username`, `password`, `foto`) VALUES
(1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', NULL);

-- --------------------------------------------------------
-- Struktur tabel `article`
-- --------------------------------------------------------

CREATE TABLE `article` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` text DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Kuliah Basis Data', 'Hari ini praktikum Basis Data membahas query SELECT dengan JOIN di MySQL.', '', '2026-12-15 19:00:00', 'admin'),
(2, 'Belajar PHP Session', 'Membuat halaman login yang tersambung ke database dan menyimpan data login di $_SESSION.', '', '2026-12-17 20:30:00', 'admin'),
(3, 'Update konten website BLOOM', 'Mengunggah data produk baru ke CMS untuk beberapa region sekaligus.', '', '2026-12-19 10:15:00', 'admin');
