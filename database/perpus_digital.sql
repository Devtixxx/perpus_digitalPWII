-- ============================================================
-- Database: perpus_digital
-- Aplikasi: Perpustakaan Buku Digital (CodeIgniter 3 + MySQL)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `perpus_digital` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `perpus_digital`;

-- ------------------------------------------------------------
-- Tabel: users  (untuk login / session admin)
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password default nya admin123 (sudah di-hash dengan password_hash / bcrypt)
-- Hash di bawah ini valid untuk 'admin123'
INSERT INTO `users` (`username`, `password`, `nama_lengkap`) VALUES
('admin', '$2y$10$iaFGoSq/DfoS3IYtNPisVOMzuIwH.g2EwSvNVpO4RE3ezPxNUaaWm', 'Administrator Perpustakaan');

-- ------------------------------------------------------------
-- Tabel: buku (data buku digital)
-- ------------------------------------------------------------
CREATE TABLE `buku` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(150) NOT NULL,
  `penulis` VARCHAR(100) NOT NULL,
  `penerbit` VARCHAR(100) DEFAULT NULL,
  `tahun_terbit` YEAR DEFAULT NULL,
  `kategori` VARCHAR(50) DEFAULT NULL,
  `stok` INT(11) NOT NULL DEFAULT 0,
  `sinopsis` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_judul` (`judul`),
  KEY `idx_kategori` (`kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data contoh (dummy) untuk pengujian fitur searching & pagination
INSERT INTO `buku` (`judul`, `penulis`, `penerbit`, `tahun_terbit`, `kategori`, `stok`, `sinopsis`) VALUES
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Fiksi', 5, 'Kisah perjuangan anak-anak Belitung meraih pendidikan.'),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 'Fiksi', 3, 'Novel sejarah tentang kehidupan pada masa kolonial Belanda.'),
('Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 'Pengembangan Diri', 7, 'Pengantar filsafat Stoa untuk kehidupan modern.'),
('Sapiens', 'Yuval Noah Harari', 'Pustaka Alvabet', 2017, 'Non-Fiksi', 4, 'Sejarah singkat umat manusia.'),
('Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika Bandung', 2016, 'Teknologi', 6, 'Buku ajar dasar algoritma dan struktur data.'),
('Basis Data', 'Fathansyah', 'Informatika Bandung', 2015, 'Teknologi', 8, 'Konsep dan implementasi sistem basis data.'),
('Pemrograman Web dengan PHP', 'Betha Sidik', 'Informatika Bandung', 2014, 'Teknologi', 5, 'Panduan pemrograman web menggunakan PHP.'),
('Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 'Fiksi', 2, 'Kisah santri di pondok pesantren Gontor.'),
('Atomic Habits', 'James Clear', 'Gramedia', 2019, 'Pengembangan Diri', 9, 'Cara membangun kebiasaan baik dan menghilangkan kebiasaan buruk.'),
('Jaringan Komputer', 'Andrew S. Tanenbaum', 'Prentice Hall', 2010, 'Teknologi', 3, 'Buku dasar tentang konsep jaringan komputer.'),
('Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', 2002, 'Fiksi', 4, 'Novel magis realis tentang sejarah Indonesia.'),
('Rekayasa Perangkat Lunak', 'Roger S. Pressman', 'Andi Offset', 2012, 'Teknologi', 5, 'Panduan lengkap rekayasa perangkat lunak.');
