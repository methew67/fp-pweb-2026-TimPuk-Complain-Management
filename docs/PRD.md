# Product Requirements Document (PRD)

# ComplainTrack: Sistem Informasi Manajemen Pengaduan dan Aspirasi Berbasis Web

|                       |                                                                                              |
| --------------------- | -------------------------------------------------------------------------------------------- |
| **Versi**             | 1.0                                                                                          |
| **Tanggal**           | 10 Desember 2026                                                                             |
| **Mata kuliah**       | Pemrograman Web: Ujian Praktik Berbasis Project (Soal 9: Complaint Management)               |
| **Tim**               | TimPuk                                                                                       |
| **Repo**              | `methew67/fp-pweb-2026-TimPuk-Complain-Management`                                           |
| **Batas pengumpulan** | **Rabu, 16 Desember 2026, pukul 09.00** (termasuk video demo yang sudah diunggah ke YouTube) |
| **Status**            | Draft siap eksekusi                                                                          |

**Anggota tim**

| Peran     | Nama                 | Fokus                                         |
| --------- | -------------------- | --------------------------------------------- |
| Anggota 1 | Azka Fairus Syamsa   | Front end, UI/UX, dokumentasi                 |
| Anggota 2 | Matthew Adrian Putra | Modul pengaduan dan tindak lanjut, video demo |
| Anggota 3 | Irsyad Akbar         | Back end, database, integrasi, deploy         |

---

## Daftar Isi

1. Ringkasan Eksekutif
2. Latar Belakang dan Masalah
3. Tujuan dan Indikator Keberhasilan
4. Ruang Lingkup
5. Pengguna dan Hak Akses
6. Aturan Bisnis
7. Kebutuhan Fungsional per Modul
8. Kebutuhan Non-Fungsional
9. Arsitektur dan Struktur Proyek
10. Desain Database
11. Desain UI/UX dan Penerapan Template
12. Keamanan
13. Rencana Pengujian
14. Rencana Deploy
15. Pembagian Tugas dan Alur Git
16. Timeline
17. Deliverable dan Checklist Pengumpulan
18. Risiko dan Mitigasi
19. Asumsi dan Keputusan yang Perlu Dikonfirmasi
20. Lampiran

---

## 1. Ringkasan Eksekutif

ComplainTrack adalah aplikasi web untuk mencatat, mengelola, dan memantau pengaduan serta aspirasi secara tertib. Pelapor mendaftar akun, mengirim pengaduan (dengan lampiran bukti), dan memantau statusnya. Petugas dan admin menanggapi lewat tindak lanjut sehingga status bergerak dari **Menunggu → Diproses → Selesai**. Tujuannya adalah efisiensi, keteraturan, dan transparansi penanganan.

Teknologi: **HTML, CSS, JavaScript, Bootstrap 5, PHP Native, MySQL**. Tampilan memakai template **tdesk** yang sudah ada di folder `template/` repo.

PRD ini menjadi panduan tunggal dari persiapan sampai aplikasi siap deploy dan dikumpulkan.

---

## 2. Latar Belakang dan Masalah

| Masalah                                                    | Dampak                                                            |
| ---------------------------------------------------------- | ----------------------------------------------------------------- |
| Pengaduan tercatat tersebar (chat, kertas, lisan)          | Mudah hilang, sulit dilacak                                       |
| Pelapor tidak tahu pengaduannya sudah ditangani atau belum | Tidak ada transparansi, pengaduan diulang                         |
| Tidak ada riwayat penanganan                               | Sulit dievaluasi, tanggung jawab tidak jelas                      |
| Tidak ada ringkasan data                                   | Sulit menentukan prioritas dan kategori yang paling sering muncul |

ComplainTrack menjawabnya dengan satu tempat terpusat: pencatatan terstruktur, status yang jelas, riwayat tindak lanjut, dan dashboard ringkasan.

---

## 3. Tujuan dan Indikator Keberhasilan

### 3.1 Tujuan produk

1. Pelapor dapat mengirim pengaduan atau aspirasi secara mandiri dan memantau statusnya.
2. Petugas dapat menanggapi dan memperbarui status dengan riwayat yang tercatat.
3. Admin dapat mengelola data master (pelapor, kategori, akun petugas) dan melihat statistik.
4. Aplikasi memenuhi seluruh ketentuan ujian praktik dan siap dikumpulkan tepat waktu.

### 3.2 Tujuan proyek (ujian)

| Ketentuan ujian           | Cara dipenuhi                                                           |
| ------------------------- | ----------------------------------------------------------------------- |
| HTML, CSS, Bootstrap 5    | Template tdesk (Bootstrap 5) + `custom.css`                             |
| JavaScript, validasi form | Validasi client-side di semua form                                      |
| Back end PHP Native       | Seluruh logika di `modules/` dan `config/`                              |
| Database MySQL            | `db_complaintrack`, 5 tabel                                             |
| Login dan logout          | Modul `auth` dengan session                                             |
| CRUD                      | Pengaduan, pelapor, kategori, user (tindak lanjut: tambah, lihat, ubah) |
| Pencarian data            | Pencarian dan filter di daftar pengaduan, pelapor, kategori             |
| Dashboard                 | Statistik dan grafik, tampilan sesuai role                              |
| Responsif                 | Diuji di 360 px, 768 px, dan 1366 px                                    |
| `password_hash`           | Semua password disimpan sebagai hash                                    |
| Prepared statement        | Semua query yang memakai input pengguna                                 |

### 3.3 Indikator keberhasilan

- Semua user story berprioritas **Must** lulus uji (lihat bagian 13).
- Seluruh query yang membawa input memakai prepared statement (0 pengecualian).
- Semua halaman utama tampil benar di tiga ukuran layar.
- Aplikasi berjalan di XAMPP **dan** di hosting.
- Video demo 3 sampai 5 menit sudah diunggah ke YouTube sebelum batas waktu.

---

## 4. Ruang Lingkup

### 4.1 Di dalam lingkup (In Scope)

- Landing page publik dan halaman cek status pengaduan.
- Registrasi dan login pelapor; akun petugas dibuat admin.
- Pengaduan: kirim, daftar, detail, ubah, hapus, lampiran, pencarian, filter, pagination.
- Tindak lanjut: tanggapan, perubahan status, riwayat.
- Master data pelapor, kategori, dan akun pengguna.
- Dashboard dengan statistik dan grafik.
- Edit profil dan ganti password.
- Keamanan dasar (bagian 12), seed data, README, dan deploy.

### 4.2 Di luar lingkup (Out of Scope)

Notifikasi email atau WhatsApp, lupa password via email, export PDF/Excel, activity log, SLA dan otomasi, knowledge base, multi bahasa, pembayaran, REST API, framework (Laravel dan sejenisnya), serta soft delete.

Halaman template yang tidak dipakai (knowledge-base, automations, SLA, analytics, canned-responses, roles, settings, dan sebagainya) **tidak disalin** ke proyek.

---

## 5. Pengguna dan Hak Akses

### 5.1 Persona

| Persona        | Deskripsi                       | Kebutuhan utama                                                 |
| -------------- | ------------------------------- | --------------------------------------------------------------- |
| **Pengunjung** | Belum login                     | Memahami aplikasi, mendaftar, mengecek status dengan kode tiket |
| **Pelapor**    | Warga atau civitas yang melapor | Kirim pengaduan, pantau status, lihat tanggapan                 |
| **Petugas**    | Penangan pengaduan              | Melihat semua pengaduan, memberi tindak lanjut                  |
| **Admin**      | Pengelola sistem                | Kelola master data dan akun, hapus data, melihat statistik      |

### 5.2 Matriks hak akses

| Fitur                              | Pengunjung |            Pelapor             |    Petugas    |        Admin         |
| ---------------------------------- | :--------: | :----------------------------: | :-----------: | :------------------: |
| Landing page dan cek status        |     ✔      |               ✔                |       ✔       |          ✔           |
| Registrasi                         |     ✔      |              n/a               |      n/a      |         n/a          |
| Login / logout                     |     ✔      |               ✔                |       ✔       |          ✔           |
| Dashboard                          |     ✘      |         Milik sendiri          | Seluruh data  |     Seluruh data     |
| Kirim pengaduan                    |     ✘      |               ✔                |       ✘       |          ✘           |
| Lihat pengaduan                    |     ✘      |         Milik sendiri          |     Semua     |        Semua         |
| Ubah pengaduan                     |     ✘      | Milik sendiri, status Menunggu |       ✘       | Status bukan Selesai |
| Hapus pengaduan                    |     ✘      | Milik sendiri, status Menunggu |       ✘       | Status bukan Selesai |
| Tambah tindak lanjut / ubah status |     ✘      |               ✘                |       ✔       |          ✔           |
| Ubah tanggapan tindak lanjut       |     ✘      |               ✘                | Milik sendiri |        Semua         |
| Data pelapor                       |     ✘      |               ✘                |     Lihat     |         CRUD         |
| Kategori                           |     ✘      |               ✘                |     Lihat     |         CRUD         |
| Kelola akun petugas/admin          |     ✘      |               ✘                |       ✘       |         CRUD         |
| Edit profil dan ganti password     |     ✘      |               ✔                |       ✔       |          ✔           |

> Setiap aturan "milik sendiri" wajib dicek di **server** (bukan hanya disembunyikan di menu), lihat bagian 12.

---

## 6. Aturan Bisnis

| ID        | Aturan                                                                                                                                                                       |
| --------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **BR-01** | Status pengaduan hanya: `Menunggu`, `Diproses`, `Selesai`. Pengaduan baru selalu `Menunggu`.                                                                                 |
| **BR-02** | Status **tidak boleh mundur**. Transisi yang diizinkan: Menunggu → Diproses, Menunggu → Selesai, Diproses → Diproses (catatan progres), Diproses → Selesai.                  |
| **BR-03** | Status **hanya berubah lewat tindak lanjut** oleh petugas/admin. Tidak ada tombol ubah status terpisah.                                                                      |
| **BR-04** | Tindak lanjut pertama pada pengaduan `Menunggu` wajib menetapkan status `Diproses` atau `Selesai` (tidak boleh tetap `Menunggu`).                                            |
| **BR-05** | Pengaduan `Selesai` bersifat **final**: tetap terlihat, tetapi tidak bisa diedit, dihapus, maupun diberi tindak lanjut baru.                                                 |
| **BR-06** | Pelapor hanya bisa mengubah atau menghapus pengaduannya sendiri selama status masih `Menunggu`.                                                                              |
| **BR-07** | Kode pengaduan berformat `CT-TAHUN-NNNN` (contoh `CT-2026-0001`), nomor urut **direset tiap tahun**, dan unik.                                                               |
| **BR-08** | Pelapor, kategori, atau akun yang masih punya data terkait **tidak boleh dihapus**; tampilkan pesan yang jelas. Tidak ada soft delete.                                       |
| **BR-09** | Menghapus pengaduan (oleh admin) ikut menghapus riwayat tindak lanjut dan file lampirannya.                                                                                  |
| **BR-10** | Lampiran wajib diisi. Format JPG, JPEG, PNG, atau PDF, **maksimal 5 MB**.                                                                                                    |
| **BR-11** | Akun petugas dan admin hanya dibuat oleh admin. Registrasi publik selalu menghasilkan role `pelapor`.                                                                        |
| **BR-12** | Tindak lanjut tidak dihapus (menjaga jejak riwayat). Hanya teks tanggapan yang boleh diubah, selama pengaduan belum `Selesai`. Satu-satunya penghapusan terjadi lewat BR-09. |

---

## 7. Kebutuhan Fungsional per Modul

Prioritas memakai **MoSCoW**: **M** = Must, **S** = Should, **C** = Could.

### 7.1 Publik (landing dan cek status)

| ID        | Kebutuhan                                                                                                                                                                                                           | Prio |
| --------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :--: |
| FR-PUB-01 | Landing page (`index.php`): penjelasan singkat, alur kerja, tombol Masuk dan Daftar, form cek status. Jika sudah login, langsung diarahkan ke dashboard.                                                            |  M   |
| FR-PUB-02 | Cek status: pengunjung memasukkan **kode pengaduan + nomor HP pelapor**; hasil menampilkan kode, judul, kategori, tanggal, status, dan riwayat tanggapan. Nama pelapor, kontak, dan lampiran **tidak** ditampilkan. |  M   |
| FR-PUB-03 | Jika kode atau nomor HP tidak cocok, tampilkan pesan umum "Data tidak ditemukan" (tidak membocorkan mana yang salah).                                                                                               |  M   |

**Acceptance criteria**

- Kode benar + HP benar → rincian status tampil.
- Kode benar + HP salah → pesan "Data tidak ditemukan".
- Hasil tidak memuat data pribadi pelapor.

### 7.2 Autentikasi (`modules/auth`)

| ID         | Kebutuhan                                                                                                                                                                            | Prio |
| ---------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | :--: |
| FR-AUTH-01 | Login memakai username dan password; tolak dengan pesan umum jika salah.                                                                                                             |  M   |
| FR-AUTH-02 | Registrasi pelapor: nama lengkap, username, email, no. HP, password, konfirmasi password. Membuat satu baris `users` (role `pelapor`) dan satu baris `pelapor` dalam satu transaksi. |  M   |
| FR-AUTH-03 | Logout menghancurkan session dan kembali ke halaman login.                                                                                                                           |  M   |
| FR-AUTH-04 | Halaman terproteksi: pengguna belum login diarahkan ke login; pengguna yang role-nya tidak berhak melihat halaman 403.                                                               |  M   |
| FR-AUTH-05 | Timeout session setelah 30 menit tidak aktif.                                                                                                                                        |  S   |
| FR-AUTH-06 | Setelah login, arahkan sesuai role ke dashboard.                                                                                                                                     |  M   |

**Acceptance criteria**

- Username atau email yang sudah dipakai ditolak saat registrasi dengan pesan jelas.
- Password minimal 8 karakter, disimpan dengan `password_hash()`.
- Setelah logout, tombol Back browser tidak membuka halaman terproteksi.

### 7.3 Dashboard (`modules/dashboard`)

| ID        | Kebutuhan                                                                                                                     | Prio |
| --------- | ----------------------------------------------------------------------------------------------------------------------------- | :--: |
| FR-DSH-01 | Kartu statistik: total, menunggu, diproses, selesai. **Admin/petugas** melihat seluruh data; **pelapor** hanya data miliknya. |  M   |
| FR-DSH-02 | Grafik batang: jumlah pengaduan per kategori.                                                                                 |  M   |
| FR-DSH-03 | Grafik garis: jumlah pengaduan per bulan (12 bulan terakhir).                                                                 |  S   |
| FR-DSH-04 | Tabel 5 pengaduan terbaru dengan tautan ke detail.                                                                            |  M   |

Catatan: grafik dibuat dengan **Chart.js** (lihat bagian 11.4); data dikirim dari PHP ke JavaScript sebagai JSON.

### 7.4 Pengaduan (`modules/pengaduan`)

| ID        | Kebutuhan                                                                                                                                                                         | Prio |
| --------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :--: |
| FR-PGD-01 | **Daftar**: tabel (kode, judul, kategori, pelapor, tanggal, prioritas, status), pagination **10 data/halaman**. Pelapor hanya melihat miliknya.                                   |  M   |
| FR-PGD-02 | **Pencarian** (kode, judul, nama pelapor) dan **filter** (status, kategori, prioritas, jenis laporan, rentang tanggal). Filter bisa digabung dan tetap aktif saat pindah halaman. |  M   |
| FR-PGD-03 | **Tambah** (pelapor): jenis laporan, kategori, judul, isi, lokasi (opsional), tanggal, prioritas, lampiran wajib. Kode dibuat otomatis (BR-07).                                   |  M   |
| FR-PGD-04 | **Detail**: seluruh informasi, lampiran, dan **linimasa riwayat tindak lanjut**. Petugas/admin melihat formulir tindak lanjut di halaman ini.                                     |  M   |
| FR-PGD-05 | **Ubah** sesuai matriks hak akses dan BR-05/BR-06. Mengganti lampiran menghapus file lama.                                                                                        |  M   |
| FR-PGD-06 | **Hapus** via POST + konfirmasi, sesuai BR-05, BR-06, BR-09.                                                                                                                      |  M   |
| FR-PGD-07 | Lencana warna status: Menunggu (kuning), Diproses (biru), Selesai (hijau).                                                                                                        |  M   |

**Acceptance criteria**

- Pelapor A tidak bisa membuka `detail.php?id=` milik pelapor B (hasil 403/404).
- Upload ditolak jika bukan JPG/PNG/PDF atau lebih dari 5 MB, dengan pesan jelas.
- Pengaduan `Selesai` tidak menampilkan tombol Ubah, Hapus, maupun formulir tindak lanjut, dan permintaan langsung ke URL-nya juga ditolak server.
- Pengaduan yang dihapus admin juga hilang filenya dari `uploads/`.

### 7.5 Tindak Lanjut (`modules/tindak-lanjut`)

| ID       | Kebutuhan                                                                                                   | Prio |
| -------- | ----------------------------------------------------------------------------------------------------------- | :--: |
| FR-TL-01 | Petugas/admin menambah tanggapan + memilih status baru (hanya pilihan yang sah menurut BR-02/BR-04).        |  M   |
| FR-TL-02 | Saat disimpan, tabel `tindak_lanjut` terisi **dan** `pengaduan.status` diperbarui dalam **satu transaksi**. |  M   |
| FR-TL-03 | Riwayat tampil sebagai linimasa (tanggal, petugas, tanggapan, status) di halaman detail.                    |  M   |
| FR-TL-04 | Ubah teks tanggapan (bukan status) oleh pembuatnya atau admin selama belum `Selesai`.                       |  S   |

### 7.6 Pelapor (`modules/pelapor`)

| ID        | Kebutuhan                                                                            | Prio |
| --------- | ------------------------------------------------------------------------------------ | :--: |
| FR-PLP-01 | Daftar dengan pencarian (nama, no. identitas, email, no. HP) dan pagination 10 data. |  M   |
| FR-PLP-02 | Admin: tambah, ubah, hapus pelapor (BR-08). Petugas: hanya lihat.                    |  M   |
| FR-PLP-03 | Halaman detail pelapor menampilkan jumlah dan daftar pengaduannya.                   |  C   |

### 7.7 Kategori (`modules/kategori`)

| ID        | Kebutuhan                                                       | Prio |
| --------- | --------------------------------------------------------------- | :--: |
| FR-KTG-01 | Admin: CRUD kategori, nama kategori unik. Petugas: hanya lihat. |  M   |
| FR-KTG-02 | Pencarian nama kategori.                                        |  S   |
| FR-KTG-03 | Hapus ditolak bila kategori dipakai pengaduan (BR-08).          |  M   |

### 7.8 Pengguna (`modules/users`), khusus admin

| ID        | Kebutuhan                                                                                                   | Prio |
| --------- | ----------------------------------------------------------------------------------------------------------- | :--: |
| FR-USR-01 | Admin membuat, melihat, mengubah, dan menghapus akun **petugas/admin**.                                     |  M   |
| FR-USR-02 | Admin tidak bisa menghapus akunnya sendiri; akun yang sudah punya tindak lanjut tidak bisa dihapus (BR-08). |  M   |
| FR-USR-03 | Admin dapat mengatur ulang password pengguna.                                                               |  S   |

### 7.9 Profil (`modules/profil`)

| ID        | Kebutuhan                                                                                                    | Prio |
| --------- | ------------------------------------------------------------------------------------------------------------ | :--: |
| FR-PRF-01 | Semua pengguna login dapat mengubah nama, email, dan no. HP (untuk pelapor, data `pelapor` ikut diperbarui). |  S   |
| FR-PRF-02 | Ganti password (wajib isi password lama).                                                                    |  S   |

---

## 8. Kebutuhan Non-Fungsional

| ID     | Kategori         | Kebutuhan                                                                                                                                                                |
| ------ | ---------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| NFR-01 | Kompatibilitas   | Chrome, Edge, Firefox versi terbaru; PHP 8.x; MySQL/MariaDB.                                                                                                             |
| NFR-02 | Responsif        | Layout benar di 360 px (HP), 768 px (tablet), 1366 px (desktop); tabel lebar bisa digeser horizontal.                                                                    |
| NFR-03 | Kinerja          | Halaman daftar memakai `LIMIT/OFFSET`; tidak ada query dalam perulangan (hindari N+1); halaman utama termuat di bawah 3 detik di jaringan biasa.                         |
| NFR-04 | Usability        | Bahasa Indonesia; pesan error dan sukses jelas; konfirmasi sebelum hapus; kondisi data kosong punya pesan.                                                               |
| NFR-05 | Keandalan        | Operasi multi-tabel memakai transaksi; error database tidak menampilkan detail query ke pengguna.                                                                        |
| NFR-06 | Konsistensi data | Zona waktu `Asia/Jakarta`; format tanggal tampil `dd MMM yyyy`; karakter `utf8mb4`.                                                                                      |
| NFR-07 | Keterawatan      | Penamaan konsisten (snake_case untuk database/variabel PHP, kebab-case untuk folder), komentar singkat di logika penting, tidak ada kode yang di-comment-out tertinggal. |
| NFR-08 | Portabilitas     | Berjalan di folder XAMPP maupun di akar hosting tanpa mengubah kode (hanya `config/env.php`).                                                                            |

---

## 9. Arsitektur dan Struktur Proyek

### 9.1 Arsitektur

Arsitektur 3 lapis berbasis modul, tanpa framework:

```text
┌──────────────────────────────────────────────┐
│ PRESENTASI : HTML, CSS, JS, Bootstrap 5      │
│ (template tdesk → layout/ + assets/)         │
├──────────────────────────────────────────────┤
│ APLIKASI   : PHP Native (modules/*)          │
│ auth, validasi, session, CRUD, upload        │
├──────────────────────────────────────────────┤
│ DATA       : MySQL via MySQLi                │
│ (config/koneksi.php, prepared statement)     │
└──────────────────────────────────────────────┘
```

**Alur request umum**

```text
Browser → modules/<modul>/<halaman>.php
        → config/koneksi.php + config/helpers.php (session, guard, CSRF)
        → cek login & role → proses (validasi → query → flash message)
        → render: layout/header + sidebar + navbar + konten + footer
```

### 9.2 Struktur direktori final

```text
sistem-pengaduan/
├── assets/
│   ├── admin/                 # salinan template/admin (css, js, fonts, images, vendor)
│   ├── front/                 # salinan template/front untuk landing page
│   ├── css/custom.css         # [A1] penyesuaian kecil di atas template
│   ├── js/app.js              # [A1] validasi form, konfirmasi hapus, inisialisasi grafik
│   └── img/
├── config/
│   ├── env.example.php        # [A3] contoh konfigurasi (BOLEH di-commit)
│   ├── env.php                # [A3] konfigurasi asli (JANGAN di-commit, ada di .gitignore)
│   ├── koneksi.php            # [A3] koneksi MySQLi + BASE_URL + timezone
│   └── helpers.php            # [A3] session, guard role, CSRF, flash, escape, pagination
├── database/
│   └── complaintrack.sql      # [A3] struktur + data dummy
├── layout/                    # [A1] header.php, sidebar.php (menu per role), navbar.php, footer.php
├── modules/
│   ├── auth/                  # login.php, register.php, logout.php
│   ├── dashboard/             # index.php
│   ├── pelapor/               # index.php, tambah.php, edit.php, hapus.php
│   ├── kategori/              # index.php, tambah.php, edit.php, hapus.php
│   ├── pengaduan/             # index.php, tambah.php, detail.php, edit.php, hapus.php
│   ├── tindak-lanjut/         # simpan.php, edit.php (dipakai dari detail pengaduan)
│   ├── users/                 # index.php, tambah.php, edit.php, hapus.php (admin)
│   ├── profil/                # index.php (profil + ganti password)
│   └── publik/                # cek-status.php
├── uploads/
│   └── lampiran/              # file bukti pengaduan (+ .htaccess blokir eksekusi PHP)
├── index.php                  # landing page publik (redirect ke dashboard jika sudah login)
├── .gitignore
└── README.md
```

Perubahan dari struktur di brief: ditambah `users/`, `profil/`, `publik/`, `uploads/`, serta `env.php` dan `helpers.php` di `config/`. Pembagian tanggung jawab per folder tetap sesuai brief.

### 9.3 Konvensi kode

- Satu halaman = satu file yang menangani tampilan dan POST-nya sendiri (self-posting) untuk menjaga jumlah file tetap sedikit. Hapus selalu lewat file `hapus.php` yang hanya menerima POST.
- Setiap file PHP diawali: `require_once` koneksi dan helpers, lalu guard (`wajib_login()`, `wajib_role([...])`).
- Output selalu lewat fungsi `e()` (pembungkus `htmlspecialchars`).
- Setelah POST sukses: simpan _flash message_ lalu `header('Location: ...')` (pola Post/Redirect/Get).
- Link internal memakai `BASE_URL` (jangan menulis path absolut manual).

---

## 10. Desain Database

Basis: dokumen _Desain Tabel_ (`db_complaintrack`, InnoDB, `utf8mb4_unicode_ci`). Karena **pelapor punya akun sendiri**, ada dua perubahan kecil pada skema:

| Perubahan                                                                                     | Alasan                                                                                                      |
| --------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| `users.role` menjadi `ENUM('admin','petugas','pelapor')` dengan default `'pelapor'`           | Pelapor login lewat tabel yang sama dengan petugas                                                          |
| Tambah `pelapor.id_user INT UNSIGNED NULL UNIQUE`, FK → `users(id_user)` `ON DELETE SET NULL` | Menghubungkan akun login dengan data pelapor. `NULL` dibolehkan untuk pelapor yang dicatat admin tanpa akun |

Seluruh tabel, kolom, dan relasi lain **tidak berubah** (lihat berkas Desain Tabel). Cuplikan perubahan:

```sql
-- users: tambahkan role pelapor
`role` ENUM('admin','petugas','pelapor') NOT NULL DEFAULT 'pelapor',

-- pelapor: tautan ke akun login
`id_user` INT UNSIGNED DEFAULT NULL,
UNIQUE KEY `uq_pelapor_user` (`id_user`),
CONSTRAINT `fk_pelapor_user`
  FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`)
  ON DELETE SET NULL ON UPDATE CASCADE
```

> Urutan pembuatan tabel: `users` → `pelapor` → `kategori` → `pengaduan` → `tindak_lanjut`.

### 10.1 Relasi

```text
users 1 ── 0..1 pelapor 1 ── N pengaduan N ── 1 kategori
users 1 ── N tindak_lanjut N ── 1 pengaduan
```

### 10.2 Ringkasan penanganan relasi

| Relasi                    | Aturan hapus | Perilaku di aplikasi                                                     |
| ------------------------- | ------------ | ------------------------------------------------------------------------ |
| pelapor → pengaduan       | RESTRICT     | Pelapor yang punya pengaduan tidak bisa dihapus                          |
| kategori → pengaduan      | RESTRICT     | Kategori terpakai tidak bisa dihapus                                     |
| pengaduan → tindak_lanjut | CASCADE      | Hapus pengaduan menghapus riwayatnya (+ file lampiran dihapus lewat PHP) |
| users → tindak_lanjut     | RESTRICT     | Akun yang pernah menanggapi tidak bisa dihapus                           |
| users → pelapor           | SET NULL     | Data pelapor tetap ada walau akunnya dihapus                             |

### 10.3 Data dummy (seed) di `complaintrack.sql`

| Tabel           |   Jumlah   | Isi                                                                                |
| --------------- | :--------: | ---------------------------------------------------------------------------------- |
| `users`         |     6      | 1 admin, 2 petugas, 3 pelapor (password di-hash)                                   |
| `pelapor`       |     5      | 3 punya akun, 2 tanpa akun                                                         |
| `kategori`      |     5      | Fasilitas, Pelayanan, Akademik, Keamanan, Teknologi Informasi                      |
| `pengaduan`     |     10     | Campuran status (±4 Menunggu, 3 Diproses, 3 Selesai), campuran jenis dan prioritas |
| `tindak_lanjut` | 6 sampai 8 | Mengikuti status pengaduan di atas                                                 |

Akun demo (didokumentasikan di README, **ganti password setelah penilaian bila hosting masih aktif**):

| Role    | Username   | Password demo  |
| ------- | ---------- | -------------- |
| Admin   | `admin`    | `Admin#2026`   |
| Petugas | `petugas1` | `Petugas#2026` |
| Pelapor | `pelapor1` | `Pelapor#2026` |

---

## 11. Desain UI/UX dan Penerapan Template

### 11.1 Template

Template **tdesk** sudah ada di `template/admin/` (panel) dan `template/front/` (publik). **Warna, font, dan nuansa tampilan dipertahankan**; **nama dan logo diganti menjadi ComplainTrack** (tile biru dengan ikon clipboard-check, favicon `assets/img/favicon.svg`), dan teks diterjemahkan ke Bahasa Indonesia.

### 11.2 Satu cangkang, menu berbeda per role

Semua pengguna login memakai **satu layout panel** (`template/admin`). Isi sidebar ditentukan role di `layout/sidebar.php`:

| Role    | Menu                                                      |
| ------- | --------------------------------------------------------- |
| Pelapor | Dashboard, Pengaduan Saya, Buat Pengaduan, Profil         |
| Petugas | Dashboard, Pengaduan, Pelapor, Kategori, Profil           |
| Admin   | Dashboard, Pengaduan, Pelapor, Kategori, Pengguna, Profil |

### 11.3 Pemetaan halaman template → halaman aplikasi

| Halaman aplikasi                  | Sumber template                                            | Catatan                                        |
| --------------------------------- | ---------------------------------------------------------- | ---------------------------------------------- |
| Landing `index.php`               | `front/index.html`                                         | Tambah kartu form cek status                   |
| Cek status                        | bagian `front/` (kartu/form)                               | Hasil berbentuk linimasa                       |
| Login                             | `admin/login.html`                                         |                                                |
| Registrasi                        | `admin/signup.html`                                        | Field sesuai FR-AUTH-02                        |
| Dashboard                         | `admin/index.html`                                         | Kartu statistik dari template, grafik Chart.js |
| Daftar pengaduan                  | `admin/tickets.html`                                       | Tambah pencarian + filter                      |
| Detail pengaduan + tindak lanjut  | `admin/ticket-detail.html`                                 | Linimasa + form tanggapan                      |
| Form pengaduan                    | `admin/ticket-create.html`                                 | Tambah input lampiran                          |
| Daftar/form pelapor               | `admin/customers.html`, `admin/forms.html`                 |                                                |
| Daftar/form kategori dan pengguna | `admin/tables.html`, `admin/forms.html`, `admin/team.html` |                                                |
| Profil                            | `front/profile.html` atau `admin/forms.html`               |                                                |
| Error 403/404                     | `admin/error-403.html`, `error-404.html`                   |                                                |

### 11.4 Langkah konversi template (untuk Anggota 1)

1. Salin `template/admin/{assets,vendor}` ke `sistem-pengaduan/assets/admin/` dan `template/front/{assets,vendor}` ke `assets/front/`. Periksa path relatif di CSS/JS agar tetap valid.
2. Pecah halaman template menjadi `layout/header.php` (head + CSS), `sidebar.php`, `navbar.php`, `footer.php` (script). Tiap halaman aplikasi tinggal meng-_include_ keempatnya dan mengisi bagian konten.
3. **Buang data contoh bawaan template.** Skrip template seperti `helpdesk.js`, `overview.js`, dan `workspace.js` mengisi tabel dan angka dari data tiruan di `localStorage`. Jangan di-load di halaman aplikasi; pertahankan hanya skrip yang dibutuhkan untuk perilaku UI (misalnya `admin.js` untuk sidebar), dan periksa bahwa tidak ada ketergantungan ke skrip yang dibuang.
4. Ganti isi tabel/kartu statis dengan penanda yang nanti diisi PHP oleh Anggota 2 dan 3. Serahkan halaman ke back end sebagai `.html` terlebih dulu bila belum ada PHP, lalu dikonversi menjadi `.php` (sesuai brief).
5. Terjemahkan teks antarmuka ke Bahasa Indonesia.
6. Uji tiap halaman di 360 px, 768 px, dan 1366 px.

**Grafik:** grafik bawaan template berupa elemen CSS statis (`chart-simple`), sehingga tidak cocok untuk data dinamis. Gunakan **Chart.js** versi 4.x dari CDN dengan versi terkunci, misalnya `https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js`, hanya dimuat di halaman dashboard.

### 11.5 Komponen UI standar

- **Flash message** (sukses/gagal) memakai komponen alert Bootstrap di atas konten.
- **Konfirmasi hapus** memakai modal Bootstrap (tanpa library tambahan) yang mengirim form POST.
- **Tabel** dibungkus `.table-responsive`; pagination memakai komponen Bootstrap.
- **Lencana status dan prioritas** konsisten di seluruh halaman.
- **Validasi form**: atribut HTML5 (`required`, `type`, `pattern`, `minlength`) + pesan kustom dari `app.js`; server tetap memvalidasi ulang.

---

## 12. Keamanan

| Ancaman                                     | Penanganan                                                                                                    | Wajib |
| ------------------------------------------- | ------------------------------------------------------------------------------------------------------------- | :---: |
| SQL Injection                               | Prepared statement (`mysqli::prepare` + `bind_param`) untuk semua query berinput                              |   ✔   |
| Password bocor                              | `password_hash()` (default bcrypt) dan `password_verify()`                                                    |   ✔   |
| XSS                                         | Semua output lewat `e()` / `htmlspecialchars($x, ENT_QUOTES, 'UTF-8')`                                        |   ✔   |
| CSRF                                        | Token acak di session, disisipkan sebagai input tersembunyi di setiap form POST dan diverifikasi di server    |   ✔   |
| Session fixation                            | `session_regenerate_id(true)` saat login; cookie `HttpOnly`                                                   |   ✔   |
| Akses tanpa hak                             | Guard login + role di **setiap** halaman dan setiap aksi POST                                                 |   ✔   |
| IDOR (membuka data orang lain lewat `?id=`) | Query pelapor selalu ditambah `WHERE id_pelapor = <id milik sesi>`; cek kepemilikan sebelum tampil/ubah/hapus |   ✔   |
| Upload berbahaya                            | Cek ekstensi **dan** MIME (`finfo`), batas 5 MB, nama file diganti acak, folder upload memblokir eksekusi PHP |   ✔   |
| Hapus lewat link                            | Hapus hanya via POST + CSRF + konfirmasi                                                                      |   ✔   |
| Enumerasi kode tiket                        | Cek status mensyaratkan kode **dan** no. HP                                                                   |   ✔   |
| Kebocoran kredensial                        | `env.php` ada di `.gitignore` (repo publik), hanya `env.example.php` yang di-commit                           |   ✔   |
| Pesan error terlalu detail                  | Error database dicatat/ditampilkan generik; `display_errors` dimatikan di hosting                             |   ✔   |
| Session menggantung                         | Timeout idle 30 menit                                                                                         |   S   |

Contoh pola yang diseragamkan (disediakan Anggota 3 di `helpers.php`):

```php
wajib_login();                      // redirect ke login jika belum login
wajib_role(['admin', 'petugas']);   // 403 jika role tidak termasuk
verifikasi_csrf();                  // dipanggil di awal setiap blok POST
```

Aturan transisi status (BR-02) cukup satu fungsi bersama agar Anggota 2 dan 3 memakai logika yang sama:

```php
function transisi_status_valid(string $lama, string $baru): bool {
    $urutan = ['Menunggu' => 0, 'Diproses' => 1, 'Selesai' => 2];
    if ($lama === 'Selesai') return false;   // final (BR-05)
    return $urutan[$baru] >= $urutan[$lama]; // tidak boleh mundur (BR-02)
}
```

Pembuatan kode pengaduan (BR-07) dilakukan di dalam transaksi, dengan kolom `UNIQUE` sebagai pengaman terakhir:

```php
// Ambil nomor terbesar di tahun berjalan, lalu +1
// SELECT MAX(CAST(SUBSTRING_INDEX(kode_pengaduan,'-',-1) AS UNSIGNED))
//   FROM pengaduan WHERE kode_pengaduan LIKE 'CT-2026-%'
// kode = sprintf('CT-%s-%04d', date('Y'), $maks + 1);
```

---

## 13. Rencana Pengujian

### 13.1 Daftar uji fungsional (minimum)

| ID    | Skenario                                                   | Hasil yang diharapkan                                          |
| ----- | ---------------------------------------------------------- | -------------------------------------------------------------- |
| TC-01 | Registrasi pelapor valid                                   | Akun dibuat, bisa login, role pelapor                          |
| TC-02 | Registrasi dengan username/email sudah ada                 | Ditolak, pesan jelas                                           |
| TC-03 | Login benar / salah                                        | Masuk ke dashboard / pesan umum "username atau password salah" |
| TC-04 | Akses halaman terproteksi tanpa login                      | Diarahkan ke login                                             |
| TC-05 | Pelapor membuka halaman khusus admin lewat URL             | Halaman 403                                                    |
| TC-06 | Logout lalu tekan Back                                     | Tidak bisa melihat halaman terproteksi                         |
| TC-07 | Pelapor kirim pengaduan valid + lampiran JPG               | Tersimpan, kode `CT-2026-NNNN`, status Menunggu                |
| TC-08 | Upload file .exe atau > 5 MB                               | Ditolak                                                        |
| TC-09 | Pelapor A membuka detail pengaduan pelapor B (ubah `?id=`) | 403/404                                                        |
| TC-10 | Pelapor ubah pengaduan berstatus Menunggu                  | Berhasil                                                       |
| TC-11 | Pelapor ubah pengaduan berstatus Diproses                  | Ditolak                                                        |
| TC-12 | Petugas beri tindak lanjut (Menunggu → Diproses)           | Riwayat tercatat, status berubah                               |
| TC-13 | Petugas coba mengembalikan status ke Menunggu              | Ditolak                                                        |
| TC-14 | Petugas beri tindak lanjut Selesai                         | Status Selesai, tombol ubah/hapus/tindak lanjut hilang         |
| TC-15 | Akses langsung URL edit/hapus pengaduan Selesai            | Ditolak oleh server                                            |
| TC-16 | Admin hapus pengaduan berstatus Diproses                   | Terhapus beserta riwayat dan file lampiran                     |
| TC-17 | Hapus kategori yang dipakai pengaduan                      | Ditolak dengan pesan                                           |
| TC-18 | Hapus pelapor yang punya pengaduan                         | Ditolak dengan pesan                                           |
| TC-19 | Admin tambah akun petugas lalu petugas login               | Berhasil                                                       |
| TC-20 | Cari "judul" dan filter status + kategori digabung         | Hasil sesuai, filter tetap aktif saat pindah halaman           |
| TC-21 | Pagination dengan data > 10                                | 10 data per halaman, navigasi benar                            |
| TC-22 | Cek status: kode + HP benar / HP salah                     | Tampil rincian / "Data tidak ditemukan"                        |
| TC-23 | Dashboard pelapor vs admin                                 | Angka sesuai ruang lingkup masing-masing role                  |
| TC-24 | Kirim form POST tanpa token CSRF                           | Ditolak                                                        |
| TC-25 | Input `<script>alert(1)</script>` pada judul               | Tampil sebagai teks, tidak dijalankan                          |
| TC-26 | Input `' OR '1'='1` pada login/pencarian                   | Tidak berpengaruh                                              |
| TC-27 | Semua halaman di 360 / 768 / 1366 px                       | Tata letak rapi, tidak ada scroll horizontal pada halaman      |
| TC-28 | Jalankan di XAMPP dan di hosting                           | Fungsi sama                                                    |

### 13.2 Pembagian pengujian

- Anggota 1: TC-27 dan uji tampilan serta validasi form di sisi client.
- Anggota 2: TC-07 sampai TC-16, TC-20, TC-21, TC-22 (setelah integrasi).
- Anggota 3: TC-01 sampai TC-06, TC-17 sampai TC-19, TC-23 sampai TC-26, TC-28.
- Pengujian silang (siapa pun menguji modul orang lain) dilakukan pada tahap integrasi.

---

## 14. Rencana Deploy

### 14.1 Keputusan platform

**Vercel tidak cocok** untuk aplikasi ini. Vercel tidak menjalankan PHP secara bawaan, tidak menyediakan MySQL, dan sistem berkasnya tidak menyimpan file upload secara permanen, padahal ComplainTrack membutuhkan ketiganya (PHP Native, MySQL, upload lampiran).

**Rekomendasi: InfinityFree**, hosting gratis dengan PHP dan MySQL. Dari sumber yang saya periksa, layanan ini menawarkan PHP 8.3, penyimpanan 5 GB, batas sekitar 50.000 hit per hari, database MySQL/MariaDB, dan SSL gratis pada subdomain bawaan. Batas hit itu jauh di atas kebutuhan demo. Syarat dan batasnya bisa berubah, jadi periksa lagi saat mendaftar.

**Rencana cadangan** jika hosting bermasalah (akun ditolak, error, atau lambat): demonstrasikan aplikasi lewat XAMPP di video demo dan lampirkan seluruh file proyek; kode tetap valid sebagai deliverable.

### 14.2 Langkah deploy (Anggota 3)

1. Buat akun dan hosting baru, pilih subdomain (contoh `complaintrack-timpuk.infinityfreeapp.com`).
2. Di panel, buat database MySQL; catat host, nama database, user, dan password.
3. Impor `database/complaintrack.sql` lewat phpMyAdmin hosting.
4. Salin `config/env.example.php` menjadi `config/env.php`, isi kredensial hosting dan `BASE_URL` (kosong atau `/` jika di akar domain).
5. Unggah isi folder `sistem-pengaduan/` ke direktori publik (`htdocs`) lewat File Manager atau FTP, termasuk folder `uploads/lampiran/` yang dapat ditulis.
6. Pastikan `display_errors` mati, uji login dengan akun demo, uji upload lampiran, dan uji alur lengkap (TC-28).
7. Catat URL akhir untuk README dan video.

### 14.3 Daftar periksa kesiapan deploy

- [ ] Tidak ada kredensial di repo (`env.php` ter-ignore).
- [ ] Semua tautan memakai `BASE_URL`.
- [ ] Folder `uploads/lampiran/` dapat ditulis dan memblokir eksekusi PHP.
- [ ] Database terimpor tanpa error, data dummy muncul.
- [ ] Zona waktu dan karakter UTF-8 benar.
- [ ] Alur pelapor → petugas → selesai berjalan di hosting.

---

## 15. Pembagian Tugas dan Alur Git

### 15.1 Tugas per anggota

Tugas dasar mengikuti pembagian yang sudah disepakati; **huruf tebal** menandai tambahan akibat keputusan baru (akun pelapor, landing page, cek status, lampiran, deploy).

**Anggota 1: Azka Fairus Syamsa (Front End dan UI/UX, tanpa XAMPP)**

| No  | Tugas                           | Rincian                                                                                         |
| --- | ------------------------------- | ----------------------------------------------------------------------------------------------- |
| 1   | Desain UI/UX                    | Tema, warna, font, layout berbasis template tdesk                                               |
| 2   | Template website                | **Salin aset template ke `assets/`**, buat `layout/` (header, sidebar per role, navbar, footer) |
| 3   | Halaman login                   | Tampilan login; **tampilan registrasi pelapor**                                                 |
| 4   | **Landing page dan cek status** | `index.php` dari `front/index.html`, form dan hasil cek status                                  |
| 5   | Dashboard                       | Kartu statistik, tempat grafik, tabel terbaru (**Chart.js**)                                    |
| 6   | Data pelapor                    | Tabel, form tambah, form edit                                                                   |
| 7   | Kategori                        | Tabel, form tambah, form edit                                                                   |
| 8   | **Pengguna dan profil**         | Tampilan tabel/form akun petugas, halaman profil dan ganti password                             |
| 9   | Responsive design               | Seluruh halaman                                                                                 |
| 10  | JavaScript                      | Navigasi, validasi form modulnya, **modal konfirmasi hapus bersama (`app.js`)**                 |
| 11  | Dokumentasi                     | README dan panduan penggunaan                                                                   |
| 12  | Pengujian                       | Tampilan dan fungsi antarmuka (TC-27)                                                           |

Alat: Visual Studio Code, HTML, CSS, JavaScript, Bootstrap 5, browser (Live Server).

**Anggota 2: Matthew Adrian Putra (Modul Pengaduan dan Functionality, tanpa XAMPP)**

| No  | Tugas                 | Rincian                                                                                                                                   |
| --- | --------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| 1   | Halaman pengaduan     | Tabel daftar pengaduan (**tampilan berbeda untuk pelapor dan petugas/admin**)                                                             |
| 2   | Formulir pengaduan    | Tambah dan edit, **termasuk upload lampiran (5 MB)**                                                                                      |
| 3   | Detail pengaduan      | Informasi lengkap + **linimasa riwayat tindak lanjut**                                                                                    |
| 4   | Halaman tindak lanjut | Formulir tanggapan + pilihan status sesuai BR-02/BR-04                                                                                    |
| 5   | Status pengaduan      | Lencana status; penguncian saat Selesai                                                                                                   |
| 6   | Pencarian dan filter  | Antarmuka dan query pencarian + filter + pagination                                                                                       |
| 7   | JavaScript            | Validasi form, konfirmasi hapus, interaksi                                                                                                |
| 8   | Kode PHP              | CRUD pengaduan dan tindak lanjut sesuai skema, **cek kepemilikan (anti-IDOR)**, **kode pengaduan otomatis**, **logika cek status publik** |
| 9   | Responsive design     | Modul pengaduan                                                                                                                           |
| 10  | Video demonstrasi     | Edit video 3 sampai 5 menit                                                                                                               |

Alat: Visual Studio Code, HTML, CSS, JavaScript, Bootstrap 5, PHP, browser.

**Anggota 3: Irsyad Akbar (Back End dan Database, menggunakan XAMPP)**

| No  | Tugas                        | Rincian                                                                                      |
| --- | ---------------------------- | -------------------------------------------------------------------------------------------- |
| 1   | Setup XAMPP                  | Apache, MySQL, folder proyek                                                                 |
| 2   | Database                     | Lima tabel sesuai bagian 10 (**termasuk perubahan role pelapor dan `id_user`**) + data dummy |
| 3   | Koneksi database             | `koneksi.php`, **`env.php`/`env.example.php`**, **`helpers.php`**                            |
| 4   | Autentikasi                  | Login, logout, session, **registrasi pelapor**, guard role                                   |
| 5   | CRUD pelapor                 | Data pelapor                                                                                 |
| 6   | CRUD kategori                | Kategori pengaduan                                                                           |
| 7   | **CRUD pengguna dan profil** | Akun petugas/admin, edit profil, ganti password                                              |
| 8   | Dashboard dinamis            | Statistik dan data grafik, **per role**                                                      |
| 9   | Integrasi PHP                | Menggabungkan kode pengaduan dan tindak lanjut dari Anggota 2                                |
| 10  | Keamanan                     | Password hashing, prepared statement, validasi server, **CSRF, upload aman**                 |
| 11  | Testing dan debugging        | Uji di localhost, perbaikan bersama pemilik modul                                            |
| 12  | Finalisasi                   | **Deploy ke hosting**, ekspor SQL, siapkan ZIP proyek                                        |

Alat: Visual Studio Code, PHP Native, MySQL, phpMyAdmin, XAMPP.

### 15.2 Serah terima antar anggota (pengurang konflik)

- Anggota 1 menyerahkan halaman sebagai `.html` di folder modul, lalu Anggota 3 mengubahnya menjadi `.php` dan menyambungkan logikanya. Anggota 1 tidak mengedit file `.php` milik Anggota 3 (dan sebaliknya).
- Anggota 3 membagikan **skema final + file `helpers.php`** di Tahap 1 agar Anggota 2 memakai fungsi yang sama.
- Anggota 2 menulis PHP tanpa XAMPP, sehingga kode belum teruji sampai tahap integrasi. **Sangat disarankan** Anggota 2 tetap memasang XAMPP untuk menguji sendiri, atau minimal Anggota 3 mengintegrasikan dan menguji modul pengaduan **setiap hari**, tidak menunggu akhir.

### 15.3 Alur Git (sesuai brief)

| Branch                 | Pemilik                            |
| ---------------------- | ---------------------------------- |
| `main`                 | Kode final, stabil, jalan di XAMPP |
| `dev`                  | Penggabungan sementara (staging)   |
| `feat/frontend-ui`     | Anggota 1                          |
| `feat/modul-pengaduan` | Anggota 2                          |
| `feat/backend-db`      | Anggota 3                          |

- Dilarang push langsung ke `main`.
- Sebelum mulai: `git checkout dev && git pull origin dev`, lalu `git checkout <branch-kamu> && git merge dev`.
- Setelah selesai: `git add . && git commit -m "feat: ..."` lalu `git push origin <branch-kamu>` dan buat Pull Request ke `dev`.
- Anggota 3 meninjau dan menggabungkan ke `dev`; setelah lulus uji, `dev` digabung ke `main`.
- Format pesan commit: `feat:`, `fix:`, `docs:`, `style:`, `chore:`.
- **Langkah pertama:** Anggota 3 membuat branch `dev` dan ketiga branch fitur dari `main` di remote.

---

## 16. Timeline

Hari ini **Kamis, 10 Desember 2026**; batas pengumpulan **Rabu, 16 Desember 2026 pukul 09.00**. Waktu sempit, jadi urutan prioritas (Must dulu) sangat penting.

| Tanggal                           | Tahap                      | Target utama                                                                                                                                                                                        |
| --------------------------------- | -------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Kamis 10 Des**                  | Tahap 1: Pondasi           | A3: branch `dev` + `feat/*`, `complaintrack.sql`, `koneksi.php`, `helpers.php`. A1: salin aset template, `layout/`, tampilan login/registrasi. A2: baca skema, siapkan halaman pengaduan            |
| **Jumat 11 sampai Minggu 13 Des** | Tahap 2: Paralel           | A1: landing, dashboard, pelapor, kategori, pengguna, profil. A2: pengaduan, tindak lanjut, cek status. A3: auth, pelapor, kategori, pengguna, dashboard dinamis. **Setiap hari push + PR ke `dev`** |
| **Minggu 13 Des (malam)**         | **Fitur lengkap (Must)**   | Semua fitur Must sudah ada di `dev`                                                                                                                                                                 |
| **Senin 14 Des**                  | Tahap 3: Integrasi dan uji | Integrasi penuh di XAMPP, jalankan TC-01 sampai TC-28, perbaiki bug, README, seed final. **Code freeze Senin pukul 21.00** (hanya perbaikan bug kritis setelahnya)                                  |
| **Selasa 15 Des**                 | Deploy dan pengumpulan     | Pagi: deploy ke hosting + uji. Siang: screenshot dan rekam video demo. Sore: edit dan unggah video ke YouTube. Malam: rakit ZIP + file akhir dan **kumpulkan**                                      |
| **Rabu 16 Des (sebelum 09.00)**   | Cadangan                   | Hanya untuk cadangan. Jangan merencanakan pekerjaan baru di sini                                                                                                                                    |

**Pemangkasan jika waktu mepet** (urutan dibuang dari yang pertama): FR-DSH-03 (grafik bulanan), FR-PLP-03, FR-KTG-02, FR-AUTH-05, FR-USR-03, FR-PRF-01/02, FR-TL-04. Item **Must** tidak dipangkas.

---

## 17. Deliverable dan Checklist Pengumpulan

Sesuai ketentuan pengumpulan pada infografis ujian (periksa kembali nama berkas persisnya pada infografis):

| Deliverable                 | Keterangan                                                                                                                                          | Penanggung jawab              |
| --------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------- |
| Source code (ZIP)           | Seluruh folder `sistem-pengaduan/` tanpa `env.php` berisi kredensial asli                                                                           | A3                            |
| Database `.sql`             | `database/complaintrack.sql` dari ekspor akhir                                                                                                      | A3                            |
| Screenshot halaman          | Login, registrasi, dashboard (admin dan pelapor), daftar/detail/form pengaduan, tindak lanjut, pelapor, kategori, pengguna, cek status, tampilan HP | A1                            |
| README                      | Deskripsi, fitur, teknologi, cara instalasi di XAMPP, akun demo, URL deploy, anggota tim                                                            | A1                            |
| Video demo 3 sampai 5 menit | Diunggah ke YouTube; tautan dicantumkan di README dan pengumpulan                                                                                   | A2 (edit), semua (isi/narasi) |

**Isi video yang disarankan (±4 menit):** pengantar dan tujuan (20 dtk) → registrasi + login pelapor (30 dtk) → kirim pengaduan + lampiran (50 dtk) → login petugas, tindak lanjut Diproses lalu Selesai (60 dtk) → tampilan Selesai terkunci + cek status publik (30 dtk) → dashboard dan master data admin (40 dtk) → responsif di HP dan penutup (20 dtk).

**Checklist akhir** (sejalan dengan "Checklist Mahasiswa" di infografis)

- [ ] Aplikasi dapat diakses dan berjalan
- [ ] Login dan logout berfungsi
- [ ] Dashboard menampilkan data
- [ ] CRUD (tambah, lihat, ubah, hapus) berfungsi
- [ ] Pencarian data berfungsi
- [ ] Validasi form berfungsi (client dan server)
- [ ] Tampilan responsif
- [ ] Password di-hash dan query memakai prepared statement
- [ ] Database dapat diimpor tanpa error
- [ ] File pengumpulan lengkap dan bernama sesuai ketentuan
- [ ] Video demo sudah di YouTube sebelum 16 Des 2026 pukul 09.00

---

## 18. Risiko dan Mitigasi

| Risiko                                                              | Dampak                                               | Mitigasi                                                                         |
| ------------------------------------------------------------------- | ---------------------------------------------------- | -------------------------------------------------------------------------------- |
| Waktu hanya 6 hari                                                  | Fitur tidak selesai                                  | Prioritas MoSCoW, pemangkasan terencana, fitur Must selesai paling lambat 13 Des |
| Anggota 2 menulis PHP tanpa XAMPP                                   | Bug baru ketahuan saat integrasi                     | XAMPP untuk Anggota 2, atau integrasi harian oleh Anggota 3                      |
| Template membawa data/JS contoh (localStorage)                      | Tampilan menampilkan data palsu atau error di konsol | Langkah konversi 11.4 butir 3, uji konsol browser                                |
| Konflik merge karena banyak file bersama (`layout/`, `helpers.php`) | Waktu terbuang                                       | Pemilik jelas, PR kecil dan sering, `dev` ditarik setiap hari                    |
| Hosting gratis bermasalah                                           | Tidak ada URL publik                                 | Siapkan XAMPP sebagai cadangan demo, deploy dicoba Selasa pagi (bukan malam)     |
| Upload gagal di hosting (izin folder, batas ukuran)                 | Fitur wajib tidak jalan                              | Uji upload segera setelah deploy; sesuaikan izin folder                          |
| Kredensial database ikut ter-commit di repo publik                  | Kebocoran                                            | `.gitignore` sejak commit pertama, hanya `env.example.php` yang di-commit        |
| Skema berubah di tengah jalan                                       | Kode Anggota 2 rusak                                 | Skema dibekukan setelah Kamis 10 Des; perubahan lewat persetujuan ketiganya      |

---

## 19. Asumsi dan Keputusan yang Perlu Dikonfirmasi

Ini hal yang belum dinyatakan eksplisit dan saya tetapkan sebagai default. Ubah bila perlu sebelum coding dimulai.

| No  | Asumsi                                                                                                                                                                                                                   | Bagian |
| --- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------ |
| 1   | **Cek status publik membutuhkan kode + no. HP** (bukan kode saja) agar data tidak mudah ditebak.                                                                                                                         | 7.1    |
| 2   | **Tindak lanjut tidak bisa dihapus**, hanya teks tanggapan yang bisa diubah (menjaga jejak riwayat). Jika dosen mensyaratkan CRUD penuh pada tindak lanjut, tambahkan hapus khusus admin selama pengaduan belum Selesai. | BR-12  |
| 3   | Transisi boleh melompat Menunggu → Selesai, tetapi tidak boleh mundur.                                                                                                                                                   | BR-02  |
| 4   | Hanya **pelapor** yang mengirim pengaduan; petugas/admin tidak membuat pengaduan atas nama pelapor.                                                                                                                      | 5.2    |
| 5   | Admin boleh mengubah/menghapus pengaduan yang belum Selesai; petugas tidak bisa menghapus.                                                                                                                               | 5.2    |
| 6   | Pelapor boleh mengubah/menghapus pengaduannya sendiri selama Menunggu.                                                                                                                                                   | BR-06  |
| 7   | Prioritas dipilih oleh pelapor saat mengirim; petugas/admin tidak mengubahnya.                                                                                                                                           | 7.4    |
| 8   | Akun tidak dapat dinonaktifkan, hanya dihapus bila belum punya data terkait.                                                                                                                                             | BR-08  |
| 9   | Hosting yang dipakai InfinityFree (bukan Vercel), cadangan XAMPP untuk demo.                                                                                                                                             | 14.1   |
| 10  | Lampiran tersimpan sebagai file di `uploads/lampiran/` dengan nama acak, dan tidak dilindungi login (cukup untuk skala tugas kuliah).                                                                                    | 12     |
| 11  | Satu layout panel dipakai semua role; `template/front` hanya untuk landing page.                                                                                                                                         | 11.2   |
| 12  | Nama berkas pengumpulan dan bobot rubrik mengikuti infografis ujian (perlu dicek langsung pada infografis).                                                                                                              | 17     |

---

## 20. Lampiran

### 20.1 Daftar URL (relatif terhadap `BASE_URL`)

| URL                                  | Akses                         | Fungsi                                |
| ------------------------------------ | ----------------------------- | ------------------------------------- |
| `index.php`                          | Publik                        | Landing page                          |
| `modules/publik/cek-status.php`      | Publik                        | Cek status                            |
| `modules/auth/login.php`             | Publik                        | Login                                 |
| `modules/auth/register.php`          | Publik                        | Registrasi pelapor                    |
| `modules/auth/logout.php`            | Login                         | Logout                                |
| `modules/dashboard/index.php`        | Login                         | Dashboard                             |
| `modules/pengaduan/index.php`        | Login                         | Daftar pengaduan                      |
| `modules/pengaduan/tambah.php`       | Pelapor                       | Kirim pengaduan                       |
| `modules/pengaduan/detail.php?id=`   | Login (sesuai hak)            | Detail + riwayat + form tindak lanjut |
| `modules/pengaduan/edit.php?id=`     | Sesuai matriks                | Ubah pengaduan                        |
| `modules/pengaduan/hapus.php`        | Sesuai matriks (POST)         | Hapus pengaduan                       |
| `modules/tindak-lanjut/simpan.php`   | Petugas, Admin (POST)         | Simpan tindak lanjut                  |
| `modules/tindak-lanjut/edit.php?id=` | Petugas, Admin                | Ubah teks tanggapan                   |
| `modules/pelapor/*`                  | Petugas (lihat), Admin (CRUD) | Data pelapor                          |
| `modules/kategori/*`                 | Petugas (lihat), Admin (CRUD) | Kategori                              |
| `modules/users/*`                    | Admin                         | Kelola akun                           |
| `modules/profil/index.php`           | Login                         | Profil dan ganti password             |

### 20.2 Definition of Done (per fitur)

Sebuah fitur dianggap selesai bila:

1. Berfungsi sesuai acceptance criteria dan aturan bisnis terkait.
2. Memakai prepared statement, `e()` untuk output, guard role, dan token CSRF (untuk POST).
3. Validasi ada di client **dan** server dengan pesan yang jelas.
4. Tampilan rapi di 360 px, 768 px, dan 1366 px; konsol browser bersih dari error.
5. Sudah di-push, di-PR ke `dev`, dan diuji oleh minimal satu anggota lain.

### 20.3 Daftar periksa README

Judul dan deskripsi, daftar fitur, teknologi, anggota tim dan peran, struktur folder, cara instalasi di XAMPP (salin ke `htdocs`, impor `.sql`, salin `env.example.php` ke `env.php`, atur `BASE_URL`), akun demo, tautan deploy, tautan video YouTube, dan tangkapan layar.

---

_Akhir dokumen PRD ComplainTrack v1.0_
