-- =============================================================================
-- seed-dummy.sql : ComplainTrack
--
-- Data dummy untuk demo dan uji coba lokal. Isinya sengaja made up.
-- Nama, nomor telepon, dan nomor identitas di bawah bukan data orang sungguhan.
--
-- Cara pakai (dari folder sistem-pengaduan):
--   mysql -u root complaintrack < database/seed-dummy.sql
--
-- Berkas ini aman dijalankan berulang kali. Id yang dipakai sengaja jauh di atas
-- rentang AUTO_INCREMENT saat ini, jadi tidak menimpa data lama dan tidak
-- bertabrakan dengan data yang dibuat lewat aplikasi.
-- =============================================================================

-- Akun petugas tambahan (password: Petugas#2026, sama seperti petugas1/2)
INSERT INTO `users` (`id_user`, `username`, `nama_lengkap`, `email`, `password`, `role`, `created_at`) VALUES
  (101, 'petugas3', 'Melinda Sari', 'petugas3@complaintrack.test', '$2y$12$ERtmpGh69FpuY/Ez70CkcOOYpyjL8nHPJ2dNcjheRW.AbNp4xphIO', 'petugas', '2026-11-20 08:00:00'),
  (102, 'petugas4', 'Yusuf Hamzah', 'petugas4@complaintrack.test', '$2y$12$ERtmpGh69FpuY/Ez70CkcOOYpyjL8nHPJ2dNcjheRW.AbNp4xphIO', 'petugas', '2026-11-20 08:05:00');

-- Pelapor tambahan (dicatat admin, tanpa akun login)
INSERT INTO `pelapor` (`id_pelapor`, `id_user`, `nama_pelapor`, `no_identitas`, `email`, `no_hp`, `alamat`, `created_at`) VALUES
  (101, NULL, 'Nabila Rahmawati', '5025251104', 'nabila@mail.com',  '081312450987', 'Jurusan Teknik Informatika, kelas 3C', '2026-11-20 09:00:00'),
  (102, NULL, 'Bagus Firmansyah', NULL,         'bagus@mail.com',   '085812341276', 'Jurusan D3 Kebidanan, kelas 2D',       '2026-11-20 09:05:00'),
  (103, NULL, 'Nadia Puspita',    '5025251162', 'nadia@mail.com',   '082212778845', 'Jurusan Akuntansi, kelas 2A',         '2026-11-20 09:10:00'),
  (104, NULL, 'Fajar Nugroho',    NULL,         'fajar@mail.com',   '081377445566', 'Jurusan Teknik Elektro, kelas 3D',    '2026-11-20 09:15:00'),
  (105, NULL, 'Ayu Lestari',     '5025251189', 'ayu@mail.com',     '087812304567', 'Jurusan Teknik Informatika, kelas 2A', '2026-11-20 09:20:00'),
  (106, NULL, 'Reza Maulana',    NULL,         'reza@mail.com',    '082133908877', 'Jurusan Teknik Elektro, kelas 1B',    '2026-11-20 09:25:00'),
  (107, NULL, 'Putri Anggraini', '5025251204', 'putri@mail.com',   '085778661234', 'Jurusan Akuntansi, kelas 3C',         '2026-11-20 09:30:00'),
  (108, NULL, 'Gilang Ramadhan',  NULL,         'gilang@mail.com',  '081299887766', 'Jurusan D3 Kebidanan, kelas 1C',       '2026-11-20 09:35:00');

-- Pengaduan dummy (lanjutan dari CT-2026-0011 yang sudah ada)
INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (101, 'CT-2026-0012', 101, 1, 'Pengaduan', 'Lampu koridor gedung rektor padam sejak malam',
   'Lampu koridor di sisi timur gedung rektor mati semua sejak Kamis malam. Yang lewat dari arah parkir belakang sampai-sampai menumpang cahaya ponsel karena gelap total. Saklar MCB di dekat tangga juga tidak menyala saat dicek.',
   'Koridor sisi Timur Gedung Rektor', '2026-11-19', NULL, 'Sedang', 'Menunggu', '2026-11-22 09:15:00', '2026-11-22 09:15:00'),
  (102, 'CT-2026-0013', 5, 5, 'Pengaduan', 'Wi-Fi lobby gedung utama putus-nyambung tiap jam pulang',
   'Wi-Fi di lobby gedung utama terputus sekitar 15 menit lalu tersambung lagi, paling sering antara pukul 16.00 dan 17.00. Jam segitu banyak yang mengirim tugas atau mengikuti kelas daring, hasilnya unggahan gagal dan harus diulang.',
   'Lobby Gedung Utama', '2026-11-20', NULL, 'Tinggi', 'Diproses', '2026-11-23 10:05:00', '2026-11-26 09:20:00'),
  (103, 'CT-2026-0014', 2, 2, 'Aspirasi', 'Saran: jam layanan admisi ditambah saat hari pendaftaran',
   'Jam layanan administrasi pada hari pendaftaran terasa cepat selesai, padahal antrean masih panjang. Usul kami jam layanan diperpanjang satu jam saja, atau dibuka satu loket tambahan di dekat pintu masuk agar antrean tidak menumpuk di dalam.',
   'Loket Admisi, Gedung Rektorat', '2026-11-21', NULL, 'Rendah', 'Menunggu', '2026-11-24 13:40:00', '2026-11-24 13:40:00'),
  (104, 'CT-2026-0015', 102, 1, 'Pengaduan', 'Air tidak keluar dari bak mandi perempuan lantai 2',
   'Air tidak keluar dari bak mandi perempuan di lantai 2 sejak akhir pekan lalu. Katup di dekat kran sudah dicek dan tidak macet, tapi tekanannya tetap lemah sampai tidak ada air sama sekali di jam-jam sibuk.',
   'Toilet Lantai 2, Gedung Kuliah', '2026-11-22', NULL, 'Sedang', 'Diproses', '2026-11-25 08:35:00', '2026-11-28 11:00:00'),
  (105, 'CT-2026-0016', 3, 3, 'Aspirasi', 'Nilai tugas praktikum belum masuk selama tiga minggu',
   'Hasil tugas praktikum tiga minggu terakhir belum muncul di portal, padahal tugas sudah dikumpulkan dan dinilai di kelas. Mohon informasi kapan nilainya akan dientry supaya tidak telat dianggap.',
   'Jurusan Teknik Informatika', '2026-11-23', NULL, 'Sedang', 'Diproses', '2026-11-26 14:10:00', '2026-11-29 10:05:00');

INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (106, 'CT-2026-0017', 103, 2, 'Pengaduan', 'Absensi kelas masih dicatat manual di buku',
   'Absensi kelas diisi manual di buku, sehingga sering ada selisih antara yang tercatat dan yang sebenarnya hadir. Mohon dipindahkan ke pencatatan digital supaya rekap tidak perlu dibandingkan satu per satu di akhir bulan.',
   'Ruang Kelas IF-201', '2026-11-24', NULL, 'Sedang', 'Menunggu', '2026-11-27 09:50:00', '2026-11-27 09:50:00'),
  (107, 'CT-2026-0018', 1, 1, 'Aspirasi', 'Saran: ditambah bangku di luar ruang tunggu gedung',
   'Ruang tunggu gedung hanya menyediakan dua baris bangku, jadi sebagian besar orang berdiri sambil menunggu loket. Usul kami ditambah bangku di teras sampai jam pulang, sekalian memberi tempat teduh waktu hujan.',
   'Ruang Tunggu Gedung Utama', '2026-11-25', NULL, 'Rendah', 'Diproses', '2026-11-28 15:25:00', '2026-12-01 08:30:00'),
  (108, 'CT-2026-0019', 104, 4, 'Pengaduan', 'Motor hilang dari area parkir depan gedung A',
   'Motor saya diparkir di area depan gedung A saat jam makan siang, dan saat kembali sudah tidak ada. Petugas satpam bilang area itu memang sering ada kehilangan, tapi tidak ada catatan maupun informasi yang bisa saya minta.',
   'Area Parkir Depan Gedung A', '2026-11-26', NULL, 'Tinggi', 'Menunggu', '2026-12-01 12:20:00', '2026-12-01 12:20:00'),
  (109, 'CT-2026-0020', 108, 5, 'Pengaduan', 'Server LMS gagal saat banyak mahasiswa mengakses bersamaan',
   'Saat kelas daring dimulai pukul 19.00, server LMS sering gagal memuat halaman soal dan mahasiswanya keluar dari sesi. Masalah ini hampir terjadi tiap malam, bukan cuma di hari tertentu.',
   'Laboratorium Komputer', '2026-11-27', NULL, 'Sedang', 'Diproses', '2026-12-02 19:45:00', '2026-12-04 09:15:00'),
  (110, 'CT-2026-0021', 5, 5, 'Pengaduan', 'Portal akademik tidak bisa dibuka dari ponsel',
   'Dari ponsel, portal akademik selalu gagal dimuat dan muncul pesan koneksi tidak aman. Di laptop masih bisa dibuka normal, jadi masalahnya tampaknya hanya tampilan di layar kecil.',
   'Portal Akademik', '2026-11-28', NULL, 'Tinggi', 'Selesai', '2026-12-03 11:05:00', '2026-12-06 13:40:00');

INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (111, 'CT-2026-0022', 105, 1, 'Pengaduan', 'Kursi di kelas BY-302 patah satu kakinya',
   'Salah satu kursi di kelas BY-302 patah satu kakinya sejak minggu lalu. Sekarang dipakai dengan satu kaki saja sehingga mudah goyah, dan berbahaya kalau berdiri terlalu cepat.',
   'Ruang Kelas BY-302', '2026-11-29', NULL, 'Sedang', 'Diproses', '2026-12-04 08:55:00', '2026-12-06 10:30:00'),
  (112, 'CT-2026-0023', 106, 3, 'Pengaduan', 'Kode mata kuliah tidak muncul di KRS online',
   'Saat membuka KRS online, beberapa kode mata kuliah yang tercantum di jadwal tidak muncul di daftar pilihan, sehingga harus menebak kode yang benar satu per satu. Akibatnya beberapa kelas pilihan kehabisan kuota hanya karena kode yang tidak muncul.',
   'Portal Akademik', '2026-11-30', NULL, 'Rendah', 'Menunggu', '2026-12-05 10:25:00', '2026-12-05 10:25:00'),
  (113, 'CT-2026-0024', 2, 2, 'Pengaduan', 'Proses surat kehilangan terlalu lama',
   'Berkas surat kehilangan saya sudah lengkap dua minggu lalu, tapi loket selalu bilang masih diproses. Setiap kali saya menanyakan, baru dijawab setelah menunggu hampir sejam. Mohon ada batas waktu yang jelas supaya pengaju tahu harus menunggu berapa lama.',
   'Loket Service Center', '2026-12-01', NULL, 'Sedang', 'Diproses', '2026-12-06 11:10:00', '2026-12-09 09:40:00'),
  (114, 'CT-2026-0025', 4, 1, 'Pengaduan', 'Pompa air minum di koridor sering tidak keluar airnya',
   'Pompa air minum di koridor lantai 1 sering keluar airnya pelan dan berbau, kadang tidak keluar sama sekali. Minum dari sana perlu dikhawatirkan karena tidak jelas airnya sudah dibersihkan atau belum.',
   'Koridor Lantai 1, Gedung Kuliah', '2026-12-02', NULL, 'Rendah', 'Selesai', '2026-12-07 09:05:00', '2026-12-10 14:20:00'),
  (115, 'CT-2026-0026', 107, 5, 'Aspirasi', 'Saran: tambahkan titik Wi-Fi di ruang baca perpustakaan',
   'Ruang baca perpustakaan hanya punya satu access point di pojok dekat pintu, jadi yang duduk di meja bagian dalam sulit terhubung. Usul kami ditambah satu titik Wi-Fi di sisi rak buku yang paling ramai.',
   'Perpustakaan, Lantai 1', '2026-12-03', NULL, 'Rendah', 'Menunggu', '2026-12-08 13:30:00', '2026-12-08 13:30:00');

INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (116, 'CT-2026-0027', 1, 4, 'Pengaduan', 'Jalan menuju gerbang timur gelap setelah pukul enam',
   'Jalan dari area parkir menuju gerbang timur gelap total setelah pukul 18.00, lampunya hanya menyala di bagian awal jalan. Beberapa kali saya hampir tersesat karena tidak ada penanda arah yang jelas.',
   'Jalan Menuju Gerbang Timur', '2026-12-04', NULL, 'Tinggi', 'Diproses', '2026-12-09 18:50:00', '2026-12-12 09:10:00'),
  (117, 'CT-2026-0028', 103, 3, 'Aspirasi', 'Saran: jadwal kelas dipublikasikan lebih awal',
   'Perubahan jadwal sering diumumkan hanya sehari sebelum perkuliahan, bahkan kadang pagi hari saat kelas sudah mulai. Usul kami perubahan jadwal diumumkan maksimal dua hari sebelumnya lewat portal dan pengumuman resmi.',
   'Jurusan Akuntansi', '2026-12-05', NULL, 'Sedang', 'Selesai', '2026-12-10 16:30:00', '2026-12-14 11:05:00'),
  (118, 'CT-2026-0029', 108, 1, 'Aspirasi', 'Saran: ruang baca di gedung lama',
   'Ruang kelas di gedung lama tidak punya tempat baca di luar jam pelajaran, jadi yang mau belajar harus membooking ruang laboratorium yang jauh lebih cepat penuh. Usul kami disediakan sudut baca sederhana dengan beberapa meja.',
   'Gedung Lama, Lantai 1', '2026-12-05', NULL, 'Rendah', 'Menunggu', '2026-12-11 09:25:00', '2026-12-11 09:25:00'),
  (119, 'CT-2026-0030', 105, 5, 'Pengaduan', 'Printer bersama di lantai 2 sering macet',
   'Printer bersama di lantai 2 macet paling sering kalau dipakai banyak orang sekaligus, dan kertasnya sering menumpuk di dalam. Antrean orang yang mau cetak laporan bisa sampai dua puluh menit.',
   'Ruang Baca Bersama, Lantai 2', '2026-12-06', NULL, 'Tinggi', 'Diproses', '2026-12-11 10:15:00', '2026-12-14 08:50:00'),
  (120, 'CT-2026-0031', 102, 2, 'Aspirasi', 'Saran: papan informasi pengaduan di tiap fakultas',
   'Belum semua tahu kalau pengaduan bisa dibuat lewat aplikasi. Usul kami dipasang satu papan informasi pengaduan di tiap fakultas, lengkap dengan cara akses dan nomor loket tempat melapor.',
   'Fakultas Teknik', '2026-12-07', NULL, 'Sedang', 'Selesai', '2026-12-12 08:45:00', '2026-12-15 13:15:00');

INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (121, 'CT-2026-0032', 4, 3, 'Pengaduan', 'Rekening mahasiswa masih memakai format lama',
   'Nomor rekening yang tertera di portal masih memakai format lama, sedangkan bank sudah melanjutkan ke nomor baru. Saat setor biaya kuliah, transfer pertama saya sempat masuk ke rekening lama dan uangnya tertahan hampir dua minggu.',
   'Portal Akademik', '2026-12-08', NULL, 'Sedang', 'Menunggu', '2026-12-13 10:40:00', '2026-12-13 10:40:00'),
  (122, 'CT-2026-0033', 106, 5, 'Aspirasi', 'Saran: jam pendampingan IT untuk mahasiswa baru',
   'Mahasiswa yang baru pertama kali memakai sistem kampus sering bingung dengan KRS dan portal. Usul kami ada jam pendampingan IT dua kali seminggu di awal semester saja, supaya tidak banyak yang mengulang kesalahan yang sama.',
   'Laboratorium Komputer', '2026-12-09', NULL, 'Sedang', 'Diproses', '2026-12-14 11:30:00', '2026-12-15 10:05:00'),
  (123, 'CT-2026-0034', 101, 1, 'Pengaduan', 'Papan pengaduan masih menampilkan pengaduan lama',
   'Papan pengaduan di dinding lobby masih menampilkan pengaduan yang sudah selesai lebih dari sebulan lalu. Kalau tidak dibersihkan, orang yang baru membaca bisa salah paham soal pengaduan yang masih berjalan.',
   'Lobby Gedung Utama', '2026-12-10', NULL, 'Rendah', 'Selesai', '2026-12-15 09:40:00', '2026-12-15 14:10:00'),
  (124, 'CT-2026-0035', 4, 4, 'Pengaduan', 'Lampu penerang jalan menuju gerbang barat mati semua',
   'Lampu jalan menuju gerbang barat mati semua sejak dua minggu lalu. Kalau malam, bagian jalan menuju mess itu benar-benar tidak terlihat, sehingga banyak yang memilih jalan lain dan terasa jauh lebih lama.',
   'Jalan Menuju Gerbang Barat', '2026-12-11', NULL, 'Sedang', 'Menunggu', '2026-12-15 15:20:00', '2026-12-15 15:20:00'),
  (125, 'CT-2026-0036', 5, 5, 'Pengaduan', 'Akun email kampus sering terkunci sendiri',
   'Akun email kampus terkunci sendiri beberapa kali dalam seminggu, padahal password sudah benar. Setiap terkunci harus mengisi formulir pemulihan lalu menunggu balasan, padahal tidak ada percobaan login yang gagal.',
   'Layanan Email Kampus', '2026-12-12', NULL, 'Tinggi', 'Diproses', '2026-12-15 20:05:00', '2026-12-15 21:30:00');

INSERT INTO `pengaduan` (`id_pengaduan`, `kode_pengaduan`, `id_pelapor`, `id_kategori`, `jenis_laporan`, `judul_pengaduan`, `isi_pengaduan`, `lokasi`, `tanggal_pengaduan`, `lampiran`, `prioritas`, `status`, `created_at`, `updated_at`) VALUES
  (126, 'CT-2026-0037', 104, 2, 'Aspirasi', 'Saran: dua petugas di loket saat pendaftaran ulang',
   'Pada hari pendaftaran ulang, loket hanya dibuka satu petugas padahal antrean masih panjang sekali. Kalau dibuka dua petugas, waktu tunggu bisa berkurang setengahnya dan mahasiswa tidak perlu menumpuk sejak pagi.',
   'Loket Admisi, Gedung Rektorat', '2026-12-12', NULL, 'Rendah', 'Selesai', '2026-12-15 09:20:00', '2026-12-15 17:35:00'),
  (127, 'CT-2026-0038', 107, 3, 'Aspirasi', 'Saran: rekaman perkuliahan tersedia untuk kelas besar',
   'Beberapa kelas yang sulit diakses karena jadwal bentrok tidak punya rekaman perkuliahan. Usul kami rekaman cukup tersedia untuk kelas besar, supaya yang telat tidak perlu menebak materi dari slide yang separuh jalan.',
   'Jurusan Akuntansi', '2026-12-13', NULL, 'Sedang', 'Menunggu', '2026-12-15 10:50:00', '2026-12-15 10:50:00'),
  (128, 'CT-2026-0039', 3, 5, 'Pengaduan', 'Unggah tugas besar gagal karena batas ukuran berkas',
   'Unggah tugas besar di portal selalu gagal di menit terakhir dengan pesan batas ukuran berkas. Padahal berkas masih di bawah ukuran yang tertulis di petunjuk, jadi tidak jelas batasnya sebenarnya berapa.',
   'Portal Akademik', '2026-12-13', NULL, 'Sedang', 'Selesai', '2026-12-15 12:00:00', '2026-12-15 18:25:00'),
  (129, 'CT-2026-0040', 2, 1, 'Pengaduan', 'Dinding ruang kelas IF-202 belum selesai dicat',
   'Dinding ruang kelas IF-202 dicat sebagian, sisanya masih ada noda cat lama. Bau catnya masih terasa sampai ke kelas sebelah, jadi sebagian orang memilih duduk di koridor.',
   'Ruang Kelas IF-202', '2026-12-14', NULL, 'Rendah', 'Selesai', '2026-12-15 16:45:00', '2026-12-15 20:50:00'),
  (130, 'CT-2026-0041', 108, 5, 'Aspirasi', 'Saran: ditambah titik cctv di bagian belakang perpustakaan',
   'Sudut rak buku bagian belakang perpustakaan tidak masuk area cctv yang ada, sehingga sering ada kehilangan dompet dan kunci motor tanpa ada yang melihat. Usul kami ditambah satu titik cctv di sisi rak tersebut.',
   'Perpustakaan, Lantai 2', '2026-12-14', NULL, 'Sedang', 'Selesai', '2026-12-15 19:15:00', '2026-12-15 21:05:00');

-- Tindak lanjut untuk pengaduan berstatus Diproses
INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (101, 102, 2,   'Access point di lobby sudah kami periksa dan memang kondisinya tidak stabil. Penggantian perangkat sedang kami ajukan. Untuk sementara bisa memakai access point di ruang ujian yang sinyalnya lebih kuat.', 'Diproses', '2026-11-24 09:30:00'),
  (102, 104, 101, 'Tekanan air di toilet perempuan lantai 2 ternyata rendah karena katup tangki air tertutup. Katupnya sudah kami buka dan alirannya sedang dipantau beberapa hari ke depan.', 'Diproses', '2026-11-26 10:15:00'),
  (103, 105, 3,   'Nilai tugas praktikum tiga minggu terakhir sudah dikonfirmasi ke dosen dan tinggal diinput. Kabar akan kami kirim lewat portal begitu nilai masuk.', 'Diproses', '2026-11-30 13:20:00');

INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (104, 107, 102, 'Penambahan bangku di teras depan gedung sudah kami usulkan ke bagian gedung. Saat ini masih menunggu persetujuan.', 'Diproses', '2026-12-01 08:30:00'),
  (105, 109, 2,   'Beban server LMS pada jam kelas malam melebihi kapasitas yang tersedia. Kapasitas server sudah kami tambah dan log pemonitorannya sedang diamati.', 'Diproses', '2026-12-04 09:15:00'),
  (106, 111, 101, 'Kursi yang rusak sudah dibawa ke bengkel untuk diperbaiki. Sambil menunggu suku cadang, satu kursi kami keluarkan dari kelas agar tidak dipakai.', 'Diproses', '2026-12-06 10:30:00'),
  (107, 113, 3,   'Berkas surat kehilangan sudah masuk tahap verifikasi dan tinggal ditandatangani. Tim akan menghubungi pelapor.', 'Diproses', '2026-12-09 09:40:00');

INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (108, 116, 102, 'Lampu mati di jalan menuju gerbang timur sedang diganti tim listrik.', 'Diproses', '2026-12-12 09:10:00'),
  (109, 119, 2,   'Roller printer sudah dibersihkan dan jalur kertasnya disetel ulang.', 'Diproses', '2026-12-14 08:50:00'),
  (110, 122, 101, 'Usulan jam pendampingan IT sedang dibahas dengan bagian akademik.', 'Diproses', '2026-12-15 10:05:00'),
  (111, 125, 3,   'Pengaturan batas percobaan login pada server email sedang ditinjau ulang.', 'Diproses', '2026-12-15 21:30:00');

-- Tindak lanjut untuk pengaduan yang sudah selesai
INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (112, 110, 2,   'Tampilan portal akademik di ponsel sedang disesuaikan.', 'Diproses', '2026-12-04 10:00:00'),
  (113, 110, 3,   'Tampilan portal akademik di ponsel sudah diperbarui dan pesan keamanan sudah hilang.', 'Selesai', '2026-12-06 13:40:00'),
  (114, 114, 101, 'Pompa air minum sudah diperiksa dan filternya sedang dibersihkan.', 'Diproses', '2026-12-08 09:15:00'),
  (115, 114, 102, 'Pompa air minum sudah dibersihkan dan sekarang airnya mengalir normal.', 'Selesai', '2026-12-10 14:20:00');

INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (116, 117, 3,   'Pengaturan pengumuman jadwal sedang disiapkan di portal dan papan informasi fakultas.', 'Diproses', '2026-12-12 10:05:00'),
  (117, 117, 102, 'Pengumuman jadwal sekarang selalu muncul di portal dan papan fakultas, minimal dua hari sebelum kelas.', 'Selesai', '2026-12-14 11:05:00'),
  (118, 120, 101, 'Papan informasi pengaduan sudah disiapkan untuk setiap fakultas.', 'Diproses', '2026-12-14 08:30:00'),
  (119, 120, 2,   'Papan informasi pengaduan sudah terpasang di empat fakultas, lengkap dengan cara akses aplikasinya.', 'Selesai', '2026-12-15 13:15:00');

INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (120, 123, 102, 'Papan pengaduan di lobby sedang dibersihkan dari laporan yang sudah selesai.', 'Diproses', '2026-12-15 10:00:00'),
  (121, 123, 3,   'Papan pengaduan di lobby sudah dibersihkan, laporan yang sedang berjalan dipisah ke papan tersendiri.', 'Selesai', '2026-12-15 14:10:00'),
  (122, 126, 101, 'Penambahan petugas loket admisi sedang disiapkan untuk hari pendaftaran ulang.', 'Diproses', '2026-12-15 10:30:00'),
  (123, 126, 2,   'Loket admisi kini dibuka dua petugas saat pendaftaran ulang dan antrean jadi jauh lebih singkat.', 'Selesai', '2026-12-15 17:35:00');

INSERT INTO `tindak_lanjut` (`id_tindak_lanjut`, `id_pengaduan`, `id_user`, `tanggapan`, `status_progress`, `tanggal_tindak_lanjut`) VALUES
  (124, 128, 3,   'Batas ukuran unggahan pada portal sedang ditinjau ulang.', 'Diproses', '2026-12-15 14:00:00'),
  (125, 128, 102, 'Batas ukuran unggahan sudah disesuaikan dengan petunjuk dan berkas yang tadi gagal sekarang bisa terkirim.', 'Selesai', '2026-12-15 18:25:00'),
  (126, 129, 101, 'Pengecatan ruang kelas IF-202 dijadwalkan ulang karena masih ada perkuliahan di kelas itu.', 'Diproses', '2026-12-15 17:10:00'),
  (127, 129, 102, 'Pengecatan ruang kelas IF-202 sudah selesai dan kelas bisa dipakai lagi.', 'Selesai', '2026-12-15 20:50:00'),
  (128, 130, 2,   'Penambahan titik cctv di belakang perpustakaan sedang disiapkan bersama bagian keamanan.', 'Diproses', '2026-12-15 19:00:00'),
  (129, 130, 3,   'Satu titik cctv sudah terpasang di bagian belakang perpustakaan.', 'Selesai', '2026-12-15 21:05:00');
