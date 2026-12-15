-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: complaintrack
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kategori` (
  `id_kategori` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(80) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Fasilitas','Sarana dan prasarana: ruang kelas, AC, toilet, parkir.','2026-10-01 08:00:00'),(2,'Pelayanan','Layanan administrasi dan sikap petugas.','2026-10-01 08:00:00'),(3,'Akademik','Perkuliahan, jadwal, nilai, dan dosen.','2026-10-01 08:00:00'),(4,'Keamanan','Keamanan kampus dan aset.','2026-10-01 08:00:00'),(5,'Teknologi Informasi','Jaringan, Wi-Fi, dan sistem informasi kampus.','2026-10-01 08:00:00');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelapor`
--

DROP TABLE IF EXISTS `pelapor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pelapor` (
  `id_pelapor` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int(10) unsigned DEFAULT NULL,
  `nama_pelapor` varchar(100) NOT NULL,
  `no_identitas` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pelapor`),
  UNIQUE KEY `uq_pelapor_user` (`id_user`),
  UNIQUE KEY `uq_pelapor_no_identitas` (`no_identitas`),
  KEY `idx_pelapor_nama` (`nama_pelapor`),
  CONSTRAINT `fk_pelapor_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelapor`
--

LOCK TABLES `pelapor` WRITE;
/*!40000 ALTER TABLE `pelapor` DISABLE KEYS */;
INSERT INTO `pelapor` VALUES (1,4,'Budi Santoso','5025251001','budi@mail.com','081234567890','Jurusan Teknik Informatika, kelas 4A','2026-11-02 09:12:00'),(2,5,'Siti Aisyah',NULL,'siti@mail.com','081298765432','Jurusan Akuntansi, kelas 3B','2026-11-10 14:30:00'),(3,6,'Rizky Pratama','5025251033','rizky@mail.com','085711223344','Jurusan Teknik Elektro, kelas 2C','2026-11-21 08:05:00'),(4,NULL,'Dewi Lestari',NULL,'dewi@mail.com','082255667788','Jurusan D3 Kebidanan, kelas 1A','2026-12-01 16:45:00'),(5,NULL,'Andi Saputra','5025251077','andi@mail.com','081377889900','Jurusan Teknik Informatika, kelas 1D','2026-12-04 10:20:00');
/*!40000 ALTER TABLE `pelapor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaduan`
--

DROP TABLE IF EXISTS `pengaduan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengaduan` (
  `id_pengaduan` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kode_pengaduan` varchar(20) NOT NULL,
  `id_pelapor` int(10) unsigned NOT NULL,
  `id_kategori` int(10) unsigned NOT NULL,
  `jenis_laporan` enum('Pengaduan','Aspirasi') NOT NULL DEFAULT 'Pengaduan',
  `judul_pengaduan` varchar(150) NOT NULL,
  `isi_pengaduan` text NOT NULL,
  `lokasi` varchar(120) DEFAULT NULL,
  `tanggal_pengaduan` date NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `prioritas` enum('Rendah','Sedang','Tinggi') NOT NULL DEFAULT 'Sedang',
  `status` enum('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_pengaduan`),
  UNIQUE KEY `uq_pengaduan_kode` (`kode_pengaduan`),
  KEY `idx_pengaduan_pelapor` (`id_pelapor`),
  KEY `idx_pengaduan_kategori` (`id_kategori`),
  KEY `idx_pengaduan_status` (`status`),
  CONSTRAINT `fk_pengaduan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pengaduan_pelapor` FOREIGN KEY (`id_pelapor`) REFERENCES `pelapor` (`id_pelapor`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaduan`
--

LOCK TABLES `pengaduan` WRITE;
/*!40000 ALTER TABLE `pengaduan` DISABLE KEYS */;
INSERT INTO `pengaduan` VALUES (1,'CT-2026-0001',1,1,'Pengaduan','AC ruang kuliah IF-104 mati total','Unit AC di ruang IF-104 tidak menyala sejak minggu lalu. Ruangan panas dan perkuliahan berjalan dengan jendela terbuka.','Ruang IF-104, Lantai 3','2026-07-08',NULL,'Tinggi','Selesai','2026-07-08 10:15:00','2026-07-10 14:00:00'),(2,'CT-2026-0002',2,5,'Aspirasi','Wi-Fi perpustakaan sering terputus','Saat jam pelajaran berlangsung, Wi-Fi di area baca perpustakaan terputus-nyambung sehingga sulit mencari referensi.','Perpustakaan, Lantai 1','2026-08-14',NULL,'Sedang','Selesai','2026-08-14 09:05:00','2026-08-18 11:20:00'),(3,'CT-2026-0003',3,2,'Pengaduan','Antrean layanan administrasi terlalu lama','Antrean di loket servicing sudah hampir dua jam untuk satu berkas. Mohon jumlah loket ditambah pada jam sibuk.','Loket Servicing, Lantai 1','2026-09-02',NULL,'Sedang','Selesai','2026-09-02 08:40:00','2026-09-04 15:30:00'),(4,'CT-2026-0004',1,3,'Aspirasi','Jadwal perkuliahan berubah tanpa pemberitahuan','Jadwal mata kuliah berubah dua kali dalam seminggu tanpa pengumuman di grup kelas. Mohon informasi yang jelas.','Jurusan Teknik Informatika','2026-09-21',NULL,'Sedang','Diproses','2026-09-21 13:25:00','2026-09-25 10:10:00'),(5,'CT-2026-0005',4,1,'Pengaduan','Toilet lantai 2 tersumbat dan tidak ada air','Toilet dekat tangga lantai 2 sudah tersumbat sejak Jumat lalu dan tidak tersedia air bersih.','Toilet Lantai 2','2026-10-05',NULL,'Rendah','Diproses','2026-10-05 07:50:00','2026-10-07 09:30:00'),(6,'CT-2026-0006',5,4,'Pengaduan','Parkir motor di area kampus hilang','Motor saya parkir di area depan gedung pada hari Senin dan malam hari tidak ditemukan. Banyak motor hilang di area yang sama.','Area Parkir Depan Gedung A','2026-10-19',NULL,'Tinggi','Diproses','2026-10-19 16:35:00','2026-10-20 08:45:00'),(7,'CT-2026-0007',2,5,'Pengaduan','Server LMS lambat saat jam sibuk','Saat pukul 09.00 sampai 11.00 halaman LMS gagal dimuat dan selalu keluar timeout. Seluruh kelas terdampak.','Laboratorium Komputer','2026-11-03',NULL,'Sedang','Menunggu','2026-11-03 10:02:00','2026-11-03 10:02:00'),(8,'CT-2026-0008',3,1,'Aspirasi','Ruang tunggu sangat panas dan tidak ada kipas','Ruang tunggu menuju ruang kelas kosong dan panas, tidak ada kipas angin untuk mahasiswa yang menunggu.','Ruang Tunggu Lantai 2','2026-11-16',NULL,'Rendah','Menunggu','2026-11-16 11:18:00','2026-11-16 11:18:00'),(9,'CT-2026-0009',1,3,'Aspirasi','Judul Diubah Otomatis Uji','Uji otomatis: pelapor mengubah pengaduannya yang masih menunggu.','Lokasi Baru','2026-12-15',NULL,'Tinggi','Menunggu','2026-12-02 08:30:00','2026-12-15 12:50:57'),(10,'CT-2026-0010',4,3,'Pengaduan','Nilai tugas belum muncul di portal','Nilai tugas bulan lalu belum tampil di portal akademik sampai hari ini, sudah tiga kali dicek.','Portal Akademik','2026-12-09',NULL,'Tinggi','Menunggu','2026-12-09 19:05:00','2026-12-09 19:05:00'),(12,'CT-2026-0011',1,3,'Pengaduan','Paginated Uji Nomor 1','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','cc9ee03d7e11f3604a4a6d6a542bc6d8.png','Sedang','Menunggu','2026-12-15 12:51:00','2026-12-15 12:51:00'),(13,'CT-2026-0012',1,3,'Pengaduan','Paginated Uji Nomor 2','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','89f7e1c26ce7bd2764a395b624b14e28.png','Sedang','Menunggu','2026-12-15 12:51:00','2026-12-15 12:51:00'),(14,'CT-2026-0013',1,3,'Pengaduan','Paginated Uji Nomor 3','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','5624f17629d2999f34222c792a26d5d0.png','Sedang','Menunggu','2026-12-15 12:51:00','2026-12-15 12:51:00'),(28,'CT-2026-0014',1,3,'Pengaduan','Paginated Uji Nomor 1','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','ebf64ad6a0ac44e423e1578ba528ca6f.png','Sedang','Menunggu','2026-12-15 12:51:33','2026-12-15 12:51:33'),(29,'CT-2026-0015',1,3,'Pengaduan','Paginated Uji Nomor 2','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','a079b9a0e799b1da35c796651c3c0b74.png','Sedang','Menunggu','2026-12-15 12:51:33','2026-12-15 12:51:33'),(30,'CT-2026-0016',1,3,'Pengaduan','Paginated Uji Nomor 3','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','8c1aea8f10a299654856e02cc1a75f35.png','Sedang','Menunggu','2026-12-15 12:51:34','2026-12-15 12:51:34'),(44,'CT-2026-0017',1,3,'Pengaduan','Paginated Uji Nomor 1','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','f9c6d0096bc3847d2db3d4d5d126e7a1.png','Sedang','Menunggu','2026-12-15 12:52:03','2026-12-15 12:52:03'),(45,'CT-2026-0018',1,3,'Pengaduan','Paginated Uji Nomor 2','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','09957c00c76b181c3bb9d8cfaec2a994.png','Sedang','Menunggu','2026-12-15 12:52:03','2026-12-15 12:52:03'),(46,'CT-2026-0019',1,3,'Pengaduan','Paginated Uji Nomor 3','Uji otomatis: pengaduan sementara untuk mengecek pagination.','Uji','2026-12-15','435a9aef1018046001981df38aea9a9b.png','Sedang','Menunggu','2026-12-15 12:52:04','2026-12-15 12:52:04');
/*!40000 ALTER TABLE `pengaduan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tindak_lanjut`
--

DROP TABLE IF EXISTS `tindak_lanjut`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tindak_lanjut` (
  `id_tindak_lanjut` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_pengaduan` int(10) unsigned NOT NULL,
  `id_user` int(10) unsigned NOT NULL,
  `tanggapan` text NOT NULL,
  `status_progress` enum('Menunggu','Diproses','Selesai') NOT NULL,
  `tanggal_tindak_lanjut` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_tindak_lanjut`),
  KEY `idx_tl_pengaduan` (`id_pengaduan`),
  KEY `idx_tl_user` (`id_user`),
  CONSTRAINT `fk_tl_pengaduan` FOREIGN KEY (`id_pengaduan`) REFERENCES `pengaduan` (`id_pengaduan`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tl_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tindak_lanjut`
--

LOCK TABLES `tindak_lanjut` WRITE;
/*!40000 ALTER TABLE `tindak_lanjut` DISABLE KEYS */;
INSERT INTO `tindak_lanjut` VALUES (1,1,2,'Unit AC sudah kami periksa. Kompresor terlalu panas, penggantian unit sedang dipesan.','Diproses','2026-07-09 09:30:00'),(2,1,2,'AC pengganti sudah terpasang dan ruang IF-104 kembali normal.','Selesai','2026-07-10 14:00:00'),(3,2,3,'Access point kami set ulang, gangguan saat jam sibuk sudah berkurang.','Diproses','2026-08-16 10:10:00'),(4,2,3,'Penambahan access point selesai, jaringan di area baca sudah stabil.','Selesai','2026-08-18 11:20:00'),(5,3,2,'Kami menambah satu loket servicing pada jam sibuk dan informasinya dipajang di papan informasi.','Diproses','2026-09-04 15:30:00'),(6,4,3,'Jadwal sudah dikonfirmasi ke seluruh kelas dan akan diumumkan sebelum perubahan berikutnya.','Diproses','2026-09-25 10:10:00'),(7,5,2,'Perbaikan saluran air sedang berjalan, air bersih akan kembali pada hari ini.','Diproses','2026-10-07 09:30:00'),(8,6,3,'Kami sudah memeriksa area parkir dan menambah petugas ronda pada jam pulang.','Diproses','2026-10-20 08:45:00');
/*!40000 ALTER TABLE `tindak_lanjut` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id_user` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','pelapor') NOT NULL DEFAULT 'pelapor',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','Administrator Sistem','admin@complaintrack.test','$2y$12$h4ByJvTE/Yeco2DVnIPuhuE6EmV5RlqxQymA56WVTHBfCd34f70Du','admin','2026-10-01 08:00:00'),(2,'petugas1','Matthew Adrian','petugas1@complaintrack.test','$2y$12$ERtmpGh69FpuY/Ez70CkcOOYpyjL8nHPJ2dNcjheRW.AbNp4xphIO','petugas','2026-10-02 09:30:00'),(3,'petugas2','Irsyad Akbar','petugas2@complaintrack.test','$2y$12$ERtmpGh69FpuY/Ez70CkcOOYpyjL8nHPJ2dNcjheRW.AbNp4xphIO','petugas','2026-10-02 09:35:00'),(4,'pelapor1','Budi Santoso','pelapor1@complaintrack.test','$2y$12$hDI.PiHfuw6bYvzJpKu/1Orsgzg9cFcQfSJMa7Hi9E/08kgn4qDbK','pelapor','2026-11-02 09:12:00'),(5,'pelapor2','Siti Aisyah','pelapor2@complaintrack.test','$2y$12$hDI.PiHfuw6bYvzJpKu/1Orsgzg9cFcQfSJMa7Hi9E/08kgn4qDbK','pelapor','2026-11-10 14:30:00'),(6,'pelapor3','Rizky Pratama','pelapor3@complaintrack.test','$2y$12$hDI.PiHfuw6bYvzJpKu/1Orsgzg9cFcQfSJMa7Hi9E/08kgn4qDbK','pelapor','2026-11-21 08:05:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-15 14:37:09
