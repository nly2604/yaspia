-- ==============================================================
-- DATABASE: MODUL MANAJEMEN SISWA - YAYASAN YASPIA GROBOGAN
-- Sesuai Dokumen Perancangan Sistem Modul Manajemen Siswa
-- Dibuat untuk: MySQL / MariaDB (XAMPP phpMyAdmin)
-- ==============================================================

CREATE DATABASE IF NOT EXISTS `yaspia_data_diri` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `yaspia_data_diri`;

SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------------------------
-- 1. Tabel AKUN (Halaman 10)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `akun`;
CREATE TABLE `akun` (
  `id_akun` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL COMMENT 'siswa, guru, admin_yayasan, admin_mi, admin_mts, admin_ma',
  `status` VARCHAR(20) NOT NULL DEFAULT 'aktif' COMMENT 'aktif, nonaktif',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 2. Tabel YAYASAN (Halaman 9)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `yayasan`;
CREATE TABLE `yayasan` (
  `id_yayasan` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_yayasan` VARCHAR(100) NOT NULL,
  `alamat` TEXT NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `no_telepon` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 3. Tabel UNIT_PENDIDIKAN (Halaman 9)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `unit_pendidikan`;
CREATE TABLE `unit_pendidikan` (
  `id_unit` INT AUTO_INCREMENT PRIMARY KEY,
  `id_yayasan` INT NOT NULL,
  `nama_unit` VARCHAR(20) NOT NULL COMMENT 'MI, Mts, MA',
  `alamat_unit` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_unit_yayasan` FOREIGN KEY (`id_yayasan`) REFERENCES `yayasan` (`id_yayasan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 4. Tabel ADMIN (Halaman 9)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id_admin` INT AUTO_INCREMENT PRIMARY KEY,
  `id_unit` INT DEFAULT NULL UNIQUE,
  `id_akun` INT DEFAULT NULL,
  `nama_admin` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_admin_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit_pendidikan` (`id_unit`) ON DELETE SET NULL,
  CONSTRAINT `fk_admin_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 5. Tabel GURU (Halaman 10)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `guru`;
CREATE TABLE `guru` (
  `id_guru` INT AUTO_INCREMENT PRIMARY KEY,
  `id_unit` INT DEFAULT NULL,
  `id_akun` INT DEFAULT NULL,
  `NIP` VARCHAR(30) NOT NULL UNIQUE,
  `nama_guru` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `alamat` TEXT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_guru_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit_pendidikan` (`id_unit`) ON DELETE SET NULL,
  CONSTRAINT `fk_guru_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------------------
-- 6. Tabel SISWA (Halaman 9)
-- -------------------------------------------------------------
DROP TABLE IF EXISTS `siswa`;
CREATE TABLE `siswa` (
  `id_siswa` INT AUTO_INCREMENT PRIMARY KEY,
  `id_unit` INT NOT NULL,
  `id_akun` INT DEFAULT NULL,
  `NIS` VARCHAR(20) NOT NULL UNIQUE,
  `NISN` VARCHAR(20) NOT NULL UNIQUE,
  `NIK` VARCHAR(20) NOT NULL,
  `nama_siswa` VARCHAR(100) NOT NULL,
  `tempat_lahir` VARCHAR(50) NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `jenis_kelamin` VARCHAR(20) NOT NULL,
  `agama` VARCHAR(20) NOT NULL,
  `alamat` TEXT NOT NULL,
  `no_hp` VARCHAR(15) NOT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_siswa_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit_pendidikan` (`id_unit`) ON DELETE CASCADE,
  CONSTRAINT `fk_siswa_akun` FOREIGN KEY (`id_akun`) REFERENCES `akun` (`id_akun`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- -------------------------------------------------------------
-- DATA AWAL (SEED DATA)
-- Password untuk semua akun default adalah: password
-- Catatan: Hash menggunakan bcrypt standard Laravel
-- -------------------------------------------------------------

INSERT INTO `yayasan` (`id_yayasan`, `nama_yayasan`, `alamat`, `email`, `no_telepon`, `deskripsi`) VALUES
(1, 'Yayasan Pendidikan Islam Al-Hikmah (YASPIA) Grobogan', 'Jl. Raya Grobogan - Purwodadi No. 45, Kab. Grobogan, Jawa Tengah', 'sekretariat@yaspia-grobogan.sch.id', '(0292) 421589', 'Yayasan YASPIA Grobogan adalah lembaga pendidikan Islam terpadu yang menaungi jenjang MI, MTs, dan MA.');

INSERT INTO `unit_pendidikan` (`id_unit`, `id_yayasan`, `nama_unit`, `alamat_unit`) VALUES
(1, 1, 'MI', 'Kampus 1 YASPIA, Jl. KH. Hasyim Asy\'ari No. 12, Grobogan'),
(2, 1, 'MTs', 'Kampus 2 YASPIA, Jl. KH. Ahmad Dahlan No. 18, Grobogan'),
(3, 1, 'MA', 'Kampus Terpadu 3 YASPIA, Jl. Diponegoro No. 25, Grobogan');

INSERT INTO `akun` (`id_akun`, `username`, `password_hash`, `role`, `status`) VALUES
(1, 'admin_yayasan', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'admin_yayasan', 'aktif'),
(2, 'admin_mi', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'admin_mi', 'aktif'),
(3, 'admin_mts', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'admin_mts', 'aktif'),
(4, 'admin_ma', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'admin_ma', 'aktif'),
(5, 'guru_mi', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'guru', 'aktif'),
(6, 'guru_mts', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'guru', 'aktif'),
(7, 'guru_ma', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'guru', 'aktif'),
(8, 'siswa_mi', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'siswa', 'aktif'),
(9, 'siswa_mts', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'siswa', 'aktif'),
(10, 'siswa_ma', '$2y$12$WEKsjD/XTOQBWgT8cScy.e3rvASXuMoDQuiOWxEW0nU8cG0I1ImoS', 'siswa', 'aktif');

INSERT INTO `admin` (`id_admin`, `id_unit`, `id_akun`, `nama_admin`, `email`, `no_hp`) VALUES
(1, NULL, 1, 'Dr. H. Ahmad Fauzi, M.Pd.', 'fauzi.yayasan@yaspia.org', '081234567801'),
(2, 1, 2, 'Ustadzah Siti Aminah, S.Pd.I', 'admin.mi@yaspia.org', '081234567802'),
(3, 2, 3, 'Muhammad Ridwan, S.Kom.', 'admin.mts@yaspia.org', '081234567803'),
(4, 3, 4, 'Dra. Hj. Nurul Hidayati, M.Pd.', 'admin.ma@yaspia.org', '081234567804');

INSERT INTO `guru` (`id_guru`, `id_unit`, `id_akun`, `NIP`, `nama_guru`, `email`, `no_hp`, `alamat`) VALUES
(1, 1, 5, '198507152010011001', 'Ustadz Abdul Hakim, S.Pd.I', 'abdul.hakim@yaspia.org', '081298765401', 'Jl. Melati No. 5 RT 02/03, Kec. Grobogan'),
(2, 2, 6, '198811202014022002', 'Ustadzah Dewi Sartika, M.Pd.', 'dewi.sartika@yaspia.org', '081298765402', 'Jl. Kenanga No. 12 RT 01/04, Purwodadi'),
(3, 3, 7, '198203102008011003', 'Ustadz Drs. Mansyur Al-Baqir, M.Ag.', 'mansyur.baqir@yaspia.org', '081298765403', 'Jl. Mawar No. 08 RT 05/02, Kec. Toroh'),
(4, 1, NULL, '199207152017012005', 'Ustadzah Nur Aini, S.Pd.I', 'nur.aini.mi@yaspia.org', '081298765405', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan'),
(5, 2, NULL, '199305242018011006', 'Ahmad Rifa''i, S.Pd.', 'ahmad.rifai.mts@yaspia.org', '081298765406', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan'),
(6, 3, NULL, '199110172016012007', 'Ustadzah Dewi Kartika, M.Pd.', 'dewi.kartika.ma@yaspia.org', '081298765407', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan');

INSERT INTO `siswa` (`id_siswa`, `id_unit`, `id_akun`, `NIS`, `NISN`, `NIK`, `nama_siswa`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `alamat`, `no_hp`, `foto`) VALUES
(1, 1, 8, '202401001', '0123456781', '3315011203130001', 'Ahmad Zaki Pratama', 'Grobogan', '2013-05-14', 'Laki-laki', 'Islam', 'Dusun Krajan RT 02/RW 01, Desa Getasrejo, Grobogan', '082134567811', NULL),
(2, 2, 9, '202402001', '0098765432', '3315011506100002', 'Fatimah Azzahra', 'Semarang', '2010-09-21', 'Perempuan', 'Islam', 'Jl. KH. Dahlan No. 4, Kel. Purwodadi, Kab. Grobogan', '082134567822', NULL),
(3, 3, 10, '202403001', '0076543210', '3315012011070003', 'Muhammad Fajar Sidiq', 'Grobogan', '2007-11-10', 'Laki-laki', 'Islam', 'Jl. Veteran No. 30 RT 04/RW 05, Purwodadi, Grobogan', '082134567833', NULL),
(4, 1, NULL, '202401002', '1000000002', '9999999999990002', 'Alya Putri Ramadhani', 'Grobogan', '2014-04-12', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000002', NULL),
(5, 1, NULL, '202401003', '1000000003', '9999999999990003', 'Rizky Maulana', 'Purwodadi', '2014-07-23', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Purwodadi, Kab. Grobogan', '080000000003', NULL),
(6, 1, NULL, '202401004', '1000000004', '9999999999990004', 'Nabila Safitri', 'Toroh', '2014-02-08', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Toroh, Kab. Grobogan', '080000000004', NULL),
(7, 1, NULL, '202401005', '1000000005', '9999999999990005', 'Fahri Alfarizi', 'Grobogan', '2014-11-16', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000005', NULL),
(8, 1, NULL, '202401006', '1000000006', '9999999999990006', 'Zahra Amalia', 'Geyer', '2014-06-03', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Geyer, Kab. Grobogan', '080000000006', NULL),
(9, 1, NULL, '202401007', '1000000007', '9999999999990007', 'Rafi Akbar Maulana', 'Purwodadi', '2014-09-27', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Purwodadi, Kab. Grobogan', '080000000007', NULL),
(10, 1, NULL, '202401008', '1000000008', '9999999999990008', 'Salma Khairunnisa', 'Toroh', '2014-01-19', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Toroh, Kab. Grobogan', '080000000008', NULL),
(11, 1, NULL, '202401009', '1000000009', '9999999999990009', 'Dimas Arya Saputra', 'Grobogan', '2014-12-05', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000009', NULL),
(12, 1, NULL, '202401010', '1000000010', '9999999999990010', 'Intan Permata Sari', 'Geyer', '2014-03-30', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Geyer, Kab. Grobogan', '080000000010', NULL),
(13, 2, NULL, '202402002', '2000000002', '9999999999990002', 'Aditya Firmansyah', 'Grobogan', '2011-05-14', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000002', NULL),
(14, 2, NULL, '202402003', '2000000003', '9999999999990003', 'Putri Maharani', 'Purwodadi', '2011-08-21', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Purwodadi, Kab. Grobogan', '080000000003', NULL),
(15, 2, NULL, '202402004', '2000000004', '9999999999990004', 'Rangga Pratama', 'Toroh', '2011-03-09', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Toroh, Kab. Grobogan', '080000000004', NULL),
(16, 2, NULL, '202402005', '2000000005', '9999999999990005', 'Nurul Aini', 'Grobogan', '2011-12-17', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000005', NULL),
(17, 2, NULL, '202402006', '2000000006', '9999999999990006', 'Bagas Setiawan', 'Geyer', '2011-06-25', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Geyer, Kab. Grobogan', '080000000006', NULL),
(18, 2, NULL, '202402007', '2000000007', '9999999999990007', 'Dinda Lestari', 'Purwodadi', '2011-10-02', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Purwodadi, Kab. Grobogan', '080000000007', NULL),
(19, 2, NULL, '202402008', '2000000008', '9999999999990008', 'Ilham Ramadhan', 'Toroh', '2011-01-28', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Toroh, Kab. Grobogan', '080000000008', NULL),
(20, 2, NULL, '202402009', '2000000009', '9999999999990009', 'Siti Nurhaliza', 'Grobogan', '2011-04-11', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000009', NULL),
(21, 2, NULL, '202402010', '2000000010', '9999999999990010', 'Fikri Hidayat', 'Geyer', '2011-09-06', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Geyer, Kab. Grobogan', '080000000010', NULL),
(22, 3, NULL, '202403002', '0076543219', '3315012508070004', 'Aisyah Nur Aini', 'Kudus', '2007-08-25', 'Perempuan', 'Islam', 'Jl. Kartini No. 15, Kec. Grobogan, Kab. Grobogan', '082134567844', NULL),
(23, 3, NULL, '202403003', '3000000003', '9999999999990003', 'Rizka Aprilia', 'Grobogan', '2008-04-18', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000003', NULL),
(24, 3, NULL, '202403004', '3000000004', '9999999999990004', 'Ahmad Fauzan', 'Purwodadi', '2008-07-12', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Purwodadi, Kab. Grobogan', '080000000004', NULL),
(25, 3, NULL, '202403005', '3000000005', '9999999999990005', 'Nadia Safira', 'Toroh', '2008-02-24', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Toroh, Kab. Grobogan', '080000000005', NULL),
(26, 3, NULL, '202403006', '3000000006', '9999999999990006', 'Rizal Firmansyah', 'Grobogan', '2008-11-03', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000006', NULL),
(27, 3, NULL, '202403007', '3000000007', '9999999999990007', 'Aulia Rahmawati', 'Geyer', '2008-06-15', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Geyer, Kab. Grobogan', '080000000007', NULL),
(28, 3, NULL, '202403008', '3000000008', '9999999999990008', 'Daffa Alfarizi', 'Purwodadi', '2008-09-29', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Purwodadi, Kab. Grobogan', '080000000008', NULL),
(29, 3, NULL, '202403009', '3000000009', '9999999999990009', 'Maya Khairunnisa', 'Toroh', '2008-01-07', 'Perempuan', 'Islam', 'Alamat contoh, Kecamatan Toroh, Kab. Grobogan', '080000000009', NULL),
(30, 3, NULL, '202403010', '3000000010', '9999999999990010', 'Arif Setiawan', 'Grobogan', '2008-12-20', 'Laki-laki', 'Islam', 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan', '080000000010', NULL);
