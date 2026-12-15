-- ComplainTrack: struktur tabel dan data contoh untuk shared hosting
--
-- Impor lewat phpMyAdmin: pilih database hosting, lalu Impor berkas ini.
-- Berbeda dari complaintrack.sql, berkas ini tidak memakai CREATE DATABASE
-- dan USE, karena di shared hosting pengguna tidak punya hak membuat database.


DROP TABLE IF EXISTS `tindak_lanjut`;
DROP TABLE IF EXISTS `pengaduan`;
DROP TABLE IF EXISTS `kategori`;
DROP TABLE IF EXISTS `pelapor`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id_user`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`     VARCHAR(50)  NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `email`        VARCHAR(120) NOT NULL,
  `password`     VARCHAR(255) NOT NULL,
  `role`         ENUM('admin','petugas','pelapor') NOT NULL DEFAULT 'pelapor',
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pelapor` (
  `id_pelapor`  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_user`     INT UNSIGNED DEFAULT NULL,
  `nama_pelapor` VARCHAR(100) NOT NULL,
  `no_identitas` VARCHAR(30)  DEFAULT NULL,
  `email`       VARCHAR(120) DEFAULT NULL,
  `no_hp`       VARCHAR(20)  NOT NULL,
  `alamat`      VARCHAR(500) DEFAULT NULL,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pelapor`),
  UNIQUE KEY `uq_pelapor_user` (`id_user`),
  UNIQUE KEY `uq_pelapor_no_identitas` (`no_identitas`),
  KEY `idx_pelapor_nama` (`nama_pelapor`),
  CONSTRAINT `fk_pelapor_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kategori` (
  `id_kategori`   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(80)  NOT NULL,
  `deskripsi`     VARCHAR(255) DEFAULT NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uq_kategori_nama` (`nama_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pengaduan` (
  `id_pengaduan`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_pengaduan`   VARCHAR(20)  NOT NULL,
  `id_pelapor`       INT UNSIGNED NOT NULL,
  `id_kategori`      INT UNSIGNED NOT NULL,
  `jenis_laporan`    ENUM('Pengaduan','Aspirasi') NOT NULL DEFAULT 'Pengaduan',
  `judul_pengaduan`  VARCHAR(150) NOT NULL,
  `isi_pengaduan`    TEXT         NOT NULL,
  `lokasi`           VARCHAR(120) DEFAULT NULL,
  `tanggal_pengaduan` DATE        NOT NULL,
  `lampiran`         VARCHAR(255) DEFAULT NULL,
  `prioritas`        ENUM('Rendah','Sedang','Tinggi') NOT NULL DEFAULT 'Sedang',
  `status`           ENUM('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengaduan`),
  UNIQUE KEY `uq_pengaduan_kode` (`kode_pengaduan`),
  KEY `idx_pengaduan_pelapor` (`id_pelapor`),
  KEY `idx_pengaduan_kategori` (`id_kategori`),
  KEY `idx_pengaduan_status` (`status`),
  CONSTRAINT `fk_pengaduan_pelapor` FOREIGN KEY (`id_pelapor`) REFERENCES `pelapor` (`id_pelapor`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_pengaduan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tindak_lanjut` (
  `id_tindak_lanjut`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengaduan`         INT UNSIGNED NOT NULL,
  `id_user`              INT UNSIGNED NOT NULL,
  `tanggapan`            TEXT         NOT NULL,
  `status_progress`      ENUM('Menunggu','Diproses','Selesai') NOT NULL,
  `tanggal_tindak_lanjut` DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tindak_lanjut`),
  KEY `idx_tl_pengaduan` (`id_pengaduan`),
  KEY `idx_tl_user` (`id_user`),
  CONSTRAINT `fk_tl_pengaduan` FOREIGN KEY (`id_pengaduan`) REFERENCES `pengaduan` (`id_pengaduan`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tl_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh. Password: admin/Admin#2026, petugas1|petugas2/Petugas#2026, pelapor1..3/Pelapor#2026
INSERT INTO `users` (`id_user`, `username`, `nama_lengkap`, `email`, `password`, `role`, `created_at`) VALUES
  (1, 'admin',    'Administrator Sistem', 'admin@complaintrack.test',    '$2y$12$h4ByJvTE/Yeco2DVnIPuhuE6EmV5RlqxQymA56WVTHBfCd34f70Du', 'admin',   '2026-10-01 08:00:00'),
  (2, 'petugas1', 'Matthew Adrian',       'petugas1@complaintrack.test', '$2y$12$ERtmpGh69FpuY/Ez70CkcOOYpyjL8nHPJ2dNcjheRW.AbNp4xphIO', 'petugas', '2026-10-02 09:30:00'),
  (3, 'petugas2', 'Irsyad Akbar',         'petugas2@complaintrack.test', '$2y$12$ERtmpGh69FpuY/Ez70CkcOOYpyjL8nHPJ2dNcjheRW.AbNp4xphIO', 'petugas', '2026-10-02 09:35:00'),
  (4, 'pelapor1', 'Budi Santoso',         'pelapor1@complaintrack.test', '$2y$12$hDI.PiHfuw6bYvzJpKu/1Orsgzg9cFcQfSJMa7Hi9E/08kgn4qDbK', 'pelapor', '2026-11-02 09:12:00'),
  (5, 'pelapor2', 'Siti Aisyah',          'pelapor2@complaintrack.test', '$2y$12$hDI.PiHfuw6bYvzJpKu/1Orsgzg9cFcQfSJMa7Hi9E/08kgn4qDbK', 'pelapor', '2026-11-10 14:30:00'),
  (6, 'pelapor3', 'Rizky Pratama',        'pelapor3@complaintrack.test', '$2y$12$hDI.PiHfuw6bYvzJpKu/1Orsgzg9cFcQfSJMa7Hi9E/08kgn4qDbK', 'pelapor', '2026-11-21 08:05:00');

INSERT INTO `pelapor` (`id_pelapor`, `id_user`, `nama_pelapor`, `no_identitas`, `email`, `no_hp`, `alamat`, `created_at`) VALUES
  (1, 4,    'Budi Santoso',  '5025251001', 'budi@mail.com',  '081234567890', 'Jurusan Teknik Informatika, kelas 4A', '2026-11-02 09:12:00'),
  (2, 5,    'Siti Aisyah',   NULL,         'siti@mail.com',  '081298765432', 'Jurusan Akuntansi, kelas 3B',          '2026-11-10 14:30:00'),
  (3, 6,    'Rizky Pratama', '5025251033', 'rizky@mail.com', '085711223344', 'Jurusan Teknik Elektro, kelas 2C',     '2026-11-21 08:05:00'),
  (4, NULL, 'Dewi Lestari',  NULL,         'dewi@mail.com',  '082255667788', 'Jurusan D3 Kebidanan, kelas 1A',       '2026-12-01 16:45:00'),
  (5, NULL, 'Andi Saputra',  '5025251077', 'andi@mail.com',  '081377889900', 'Jurusan Teknik Informatika, kelas 1D', '2026-12-04 10:20:00');

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `deskripsi`, `created_at`) VALUES
  (1, 'Fasilitas',           'Sarana dan prasarana: ruang kelas, AC, toilet, parkir.', '2026-10-01 08:00:00'),
  (2, 'Pelayanan',           'Layanan administrasi dan sikap petugas.',                '2026-10-01 08:00:00'),
  (3, 'Akademik',            'Perkuliahan, jadwal, nilai, dan dosen.',                 '2026-10-01 08:00:00'),
  (4, 'Keamanan',            'Keamanan kampus dan aset.',                              '2026-10-01 08:00:00'),
  (5, 'Teknologi Informasi', 'Jaringan, Wi-Fi, dan sistem informasi kampus.',          '2026-10-01 08:00:00');

INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (1,  'CT-2026-0001', 1, 1, 'Pengaduan', 'AC ruang kuliah IF-104 mati total',
   'Unit AC di ruang IF-104 tidak menyala sejak minggu lalu. Ruangan panas dan perkuliahan berjalan dengan jendela terbuka.',
   'Ruang IF-104, Lantai 3', '2026-07-08', NULL, 'Tinggi', 'Selesai',  '2026-07-08 10:15:00', '2026-07-10 14:00:00'),
  (2,  'CT-2026-0002', 2, 5, 'Aspirasi',  'Wi-Fi perpustakaan sering terputus',
   'Saat jam pelajaran berlangsung, Wi-Fi di area baca perpustakaan terputus-nyambung sehingga sulit mencari referensi.',
   'Perpustakaan, Lantai 1', '2026-08-14', NULL, 'Sedang', 'Selesai',  '2026-08-14 09:05:00', '2026-08-18 11:20:00'),
  (3,  'CT-2026-0003', 3, 2, 'Pengaduan', 'Antrean layanan administrasi terlalu lama',
   'Antrean di loket servicing sudah hampir dua jam untuk satu berkas. Mohon jumlah loket ditambah pada jam sibuk.',
   'Loket Servicing, Lantai 1', '2026-09-02', NULL, 'Sedang', 'Selesai',  '2026-09-02 08:40:00', '2026-09-04 15:30:00'),
  (4,  'CT-2026-0004', 1, 3, 'Aspirasi',  'Jadwal perkuliahan berubah tanpa pemberitahuan',
   'Jadwal mata kuliah berubah dua kali dalam seminggu tanpa pengumuman di grup kelas. Mohon informasi yang jelas.',
   'Jurusan Teknik Informatika', '2026-09-21', NULL, 'Sedang', 'Diproses', '2026-09-21 13:25:00', '2026-09-25 10:10:00'),
  (5,  'CT-2026-0005', 4, 1, 'Pengaduan', 'Toilet lantai 2 tersumbat dan tidak ada air',
   'Toilet dekat tangga lantai 2 sudah tersumbat sejak Jumat lalu dan tidak tersedia air bersih.',
   'Toilet Lantai 2', '2026-10-05', NULL, 'Rendah', 'Diproses', '2026-10-05 07:50:00', '2026-10-07 09:30:00'),
  (6,  'CT-2026-0006', 5, 4, 'Pengaduan', 'Parkir motor di area kampus hilang',
   'Motor saya parkir di area depan gedung pada hari Senin dan malam hari tidak ditemukan. Banyak motor hilang di area yang sama.',
   'Area Parkir Depan Gedung A', '2026-10-19', NULL, 'Tinggi', 'Diproses', '2026-10-19 16:35:00', '2026-10-20 08:45:00'),
  (7,  'CT-2026-0007', 2, 5, 'Pengaduan', 'Server LMS lambat saat jam sibuk',
   'Saat pukul 09.00 sampai 11.00 halaman LMS gagal dimuat dan selalu keluar timeout. Seluruh kelas terdampak.',
   'Laboratorium Komputer', '2026-11-03', NULL, 'Sedang', 'Menunggu', '2026-11-03 10:02:00', '2026-11-03 10:02:00'),
  (8,  'CT-2026-0008', 3, 1, 'Aspirasi',  'Ruang tunggu sangat panas dan tidak ada kipas',
   'Ruang tunggu menuju ruang kelas kosong dan panas, tidak ada kipas angin untuk mahasiswa yang menunggu.',
   'Ruang Tunggu Lantai 2', '2026-11-16', NULL, 'Rendah', 'Menunggu', '2026-11-16 11:18:00', '2026-11-16 11:18:00'),
  (9,  'CT-2026-0009', 1, 2, 'Pengaduan', 'Petugas loket lambat merespons pertanyaan',
   'Penanyakan berkas di loket pelayanan menunggu hampir setengah jam. Informasi sebaiknya diberikan lebih cepat.',
   'Loket Pelayanan Umum', '2026-12-02', NULL, 'Sedang', 'Menunggu', '2026-12-02 08:30:00', '2026-12-02 08:30:00'),
  (10, 'CT-2026-0010', 4, 3, 'Pengaduan', 'Nilai tugas belum muncul di portal',
   'Nilai tugas bulan lalu belum tampil di portal akademik sampai hari ini, sudah tiga kali dicek.',
   'Portal Akademik', '2026-12-09', NULL, 'Tinggi', 'Menunggu', '2026-12-09 19:05:00', '2026-12-09 19:05:00');

INSERT INTO `tindak_lanjut` (`id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (1, 2, 'Unit AC sudah kami periksa. Kompresor terlalu panas, penggantian unit sedang dipesan.', 'Diproses', '2026-07-09 09:30:00'),
  (1, 2, 'AC pengganti sudah terpasang dan ruang IF-104 kembali normal.', 'Selesai', '2026-07-10 14:00:00'),
  (2, 3, 'Access point kami set ulang, gangguan saat jam sibuk sudah berkurang.', 'Diproses', '2026-08-16 10:10:00'),
  (2, 3, 'Penambahan access point selesai, jaringan di area baca sudah stabil.', 'Selesai', '2026-08-18 11:20:00'),
  (3, 2, 'Kami menambah satu loket servicing pada jam sibuk dan informasinya dipajang di papan informasi.', 'Diproses', '2026-09-04 15:30:00'),
  (4, 3, 'Jadwal sudah dikonfirmasi ke seluruh kelas dan akan diumumkan sebelum perubahan berikutnya.', 'Diproses', '2026-09-25 10:10:00'),
  (5, 2, 'Perbaikan saluran air sedang berjalan, air bersih akan kembali pada hari ini.', 'Diproses', '2026-10-07 09:30:00'),
  (6, 3, 'Kami sudah memeriksa area parkir dan menambah petugas ronda pada jam pulang.', 'Diproses', '2026-10-20 08:45:00');
