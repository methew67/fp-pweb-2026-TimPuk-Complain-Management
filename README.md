# ComplainTrack: Sistem Informasi Pengaduan dan Aspirasi

Aplikasi web untuk mencatat, mengelola, dan memantau pengaduan serta aspirasi.
Pelapor mendaftar akun, mengirim pengaduan beserta lampiran bukti, lalu memantau
statusnya. Petugas dan admin menanggapi lewat tindak lanjut sehingga status bergerak
dari **Menunggu** ke **Diproses** lalu **Selesai**.

| | |
| --- | --- |
| **Mata kuliah** | Pemrograman Web: Ujian Praktik Berbasis Project (Soal 9: Complaint Management) |
| **Tim** | TimPuk (Anggota 1: front end, Anggota 2: modul pengaduan dan tindak lanjut, Anggota 3: back end, database, integrasi) |
| **PRD** | [`docs/PRD.md`](docs/PRD.md) |
| **Desain back end** | [`docs/superpowers/specs/2026-12-15-backend-complaintrack-design.md`](docs/superpowers/specs/2026-12-15-backend-complaintrack-design.md) |
| **Panduan deploy** | [`docs/DEPLOY.md`](docs/DEPLOY.md) |
| **Dokumentasi aplikasi** | [`sistem-pengaduan/README.md`](sistem-pengaduan/README.md) |

---

## 1. Isi repository

```text
FP-PWEB/
├── template/            # Template tdesk asli (Anggota 1), acuan tampilan
│   ├── admin/           #   panel admin (login, tabel, form, grafik, halaman error)
│   └── front/           #   landing page publik
├── sistem-pengaduan/    # Aplikasi PHP Native (back end dan integrasi template)
├── tools/               # Skrip penyusun zip siap-deploy
├── docs/                # PRD, dokumen desain, panduan deploy
└── history/             # Catatan dan artefak kerja sesi pengembangan, tidak ikut deploy
```

Semua aset template sudah disalin ke `sistem-pengaduan/assets/` (`admin/`, `front/`,
`css/`, `js/`, `img/`) sehingga aplikasi tidak bergantung pada folder `template/`
saat dijalankan.

---

## 2. Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Back end | PHP Native 8.x tanpa framework, MySQLi |
| Basis data | MySQL atau MariaDB 10.4, InnoDB, `utf8mb4_unicode_ci` |
| Front end | HTML5, CSS, JavaScript, Bootstrap 5, Chart.js 4.4.1 dari CDN |
| Tampilan | Template tdesk, folio `template/admin` dan `template/front` |
| Server lokal | XAMPP (Apache, MariaDB, PHP) atau server bawaan PHP |

Tidak ada dependensi npm, Composer, atau framework PHP. Seluruh aset sudah berada
di dalam repository, jadi tidak perlu proses build.

---

## 3. Menjalankan aplikasi

### 3.1 XAMPP

1. Salin folder `sistem-pengaduan/` ke `C:\xampp\htdocs\complaintrack`, atau ke folder
   web server Anda.

   ```bash
   cp -r sistem-pengaduan /c/xampp/htdocs/complaintrack
   ```

   Di PowerShell: `Copy-Item -Recurse sistem-pengaduan C:\xampp\htdocs\complaintrack`

   Cek: folder `C:\xampp\htdocs\complaintrack\config\koneksi.php` ada.

2. Jalankan Apache dan MySQL dari XAMPP.

   Cek: `http://localhost/phpmyadmin/` terbuka dan daftar database menampilkan
   `complaintrack` setelah langkah 3.

3. Buat database lalu impor skema dan data contoh.

   ```bash
   mysql -u root < sistem-pengaduan/database/complaintrack.sql
   ```

   Berkas ini memakai `DROP TABLE IF EXISTS`, jadi isinya hilang. Backup dulu
   bila database Anda sudah berisi data.

   Cek: `mysql -u root complaintrack -e "SELECT COUNT(*) FROM pengaduan;"` keluar
   angka `10` pada database yang baru dibuat.

4. Salin berkas konfigurasi lalu sesuaikan kredensialnya.

   ```bash
   cp sistem-pengaduan/config/env.example.php sistem-pengaduan/config/env.php
   ```

   Di PowerShell: `Copy-Item sistem-pengaduan\config\env.example.php sistem-pengaduan\config\env.php`

   Yang wajib diubah hanya `DB_USER`, `DB_PASS`, dan `DB_NAME`. `BASE_URL` dibiarkan
   kosong selama aplikasi berada di akar web server.

   Cek: `config/env.php` ada dan password MySQL Anda sudah tertulis di `DB_PASS`.

5. Buka `http://localhost/complaintrack/`.

   Cek: landing page menampilkan kartu "Total pengaduan" dan tombol "Cek Status".

### 3.2 Server bawaan PHP

Tanpa Apache, tapi MySQL tetap harus berjalan.

```bash
cd sistem-pengaduan
php -S localhost:8080 -t .
```

Buka `http://localhost:8080/`.

Cek: halaman `/modules/auth/login.php` membuka halaman login, dan `/modules/publik/cek-status.php`
membuka formulir pelacakan tiket.

Server bawaan PHP mengabaikan `.htaccess`, jadi aturan "folder unggahan tidak boleh
mengeksekusi PHP" hanya berlaku di Apache atau XAMPP. Lapisan lain (daftar putih
ekstensi, pemeriksaan MIME, nama berkas acak) tetap berlaku di keduanya.

### 3.3 Data contoh tambahan

Butuh lebih banyak data untuk mencoba filter, grafik, dan pagination. Berkas berikut
menambah 30 pengaduan, 8 pelapor, 2 akun petugas, dan 29 tindak lanjut.

```bash
mysql -u root complaintrack < sistem-pengaduan/database/seed-dummy.sql
```

Berkas ini hanya berisi `INSERT`, tidak menghapus data yang sudah ada, dan aman
dijalankan berulang kali. Detailnya ada di
[§4.3 sistem-pengaduan/README.md](sistem-pengaduan/README.md#43-data-dummy-tambahan).

Cek: `mysql -u root complaintrack -e "SELECT COUNT(*) FROM pengaduan WHERE id_pengaduan BETWEEN 101 AND 130;"` keluar angka `30`. Total pengaduan setelah impor adalah `41` (10 dari seed dan 30 dari berkas ini), dan bertambah lagi setiap ada laporan baru.

### 3.4 Konfigurasi

Semua konfigurasi ada di `sistem-pengaduan/config/env.php`. `config/env.php` tidak
di-commit karena berisi kredensial; hanya `config/env.example.php` yang masuk
repository. Tabel lengkap seluruh kunci konfigurasi ada di
[§4.2 sistem-pengaduan/README.md](sistem-pengaduan/README.md#42-konfigurasi-aplikasi).

---

## 4. Akun demo

| Peran | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `Admin#2026` |
| Petugas | `petugas1`, `petugas2`, `petugas3`, `petugas4` | `Petugas#2026` |
| Pelapor | `pelapor1`, `pelapor2`, `pelapor3` | `Pelapor#2026` |

Masuk sebagai admin dengan `admin` / `Admin#2026`. Daftar lengkap beserta nama lengkap
ada di [§6 sistem-pengaduan/README.md](sistem-pengaduan/README.md#6-akun-demo).

Ganti password akun demo sebelum aplikasi dipasang di hosting publik.

---

## 5. Modul aplikasi

| Modul | Peran | Fungsi |
| --- | --- | --- |
| Publik | Pengunjung | Landing page, ringkasan status pengaduan, pelacakan tiket tanpa login |
| Auth | Semua | Login dengan username, registrasi pelapor, logout |
| Dashboard | Semua | Kartu statistik, grafik per kategori, grafik 12 bulan, pengaduan terbaru |
| Pengaduan | Semua | Daftar, pencarian, filter, pagination, tambah dengan lampiran, detail, ubah, hapus |
| Tindak lanjut | Petugas, Admin | Tanggapan dan perubahan status dalam satu transaksi, ubah teks tanggapan |
| Pelapor | Admin (CRUD), Petugas (lihat) | Data pelapor dengan pencarian dan pagination |
| Kategori | Admin (CRUD), Petugas (lihat) | Kategori pengaduan |
| Pengguna | Admin | Akun petugas dan admin, atur ulang password |
| Profil | Semua | Ubah data diri, ganti password |

Hak akses mengikuti matriks PRD §5.2 dan diverifikasi di server pada setiap halaman dan
setiap aksi POST, bukan hanya dengan menyembunyikan tombol. Rincian rute, parameter,
dan respons tiap modul ada di
[§8 sistem-pengaduan/README.md](sistem-pengaduan/README.md#8-penjelasan-modul).

---

## 6. Struktur folder aplikasi

Peta lengkap folder aplikasi, dengan keterangan tiap berkas, ada di
[§7 sistem-pengaduan/README.md](sistem-pengaduan/README.md#7-struktur-folder). Ringkasnya:
`assets/` (aset template), `config/` (koneksi dan konfigurasi), `database/` (skema dan
data contoh), `layout/` (cangkang tampilan), `modules/` (satu folder per modul),
`uploads/lampiran/` (berkas unggahan pengguna), dan `index.php` sebagai landing page.

---

## 7. Pengujian

Skrip uji ada di `history/test/` dan dijalankan terhadap server yang sedang berjalan.

| Skrip | Cakupan |
| --- | --- |
| `smoke.sh` | Halaman publik, guard login dan role per peran, IDOR, CSRF, transisi status, metode HTTP |
| `fungsional.sh` | Registrasi, unggah lampiran, tindak lanjut, CRUD data master, cek status publik, XSS, SQL injection, profil |
| `fungsional2.sh` | Skenario uji PRD §13 (TC-03, TC-08, TC-10, TC-16, TC-20, TC-21, TC-23) |
| `keamanan.sh` | SQL injection, XSS, CSRF, matriks role, IDOR, session, upload, transisi status, hapus berelasi |
| `visual.js` | Tangkapan layar plus pemeriksaan layout pada 360, 768, dan 1366 px memakai Chrome DevTools Protocol |
| `cek_bind_param.php` | Pemeriksa statis jumlah tipe `bind_param` versus jumlah argumen |
| `bersihkan.sh` | Pembersihan data uji, hanya data yang dicatat skrip uji |
| `jalankan_semua.sh` | Menjalankan lint dan seluruh skrip di atas berurutan |

```bash
bash history/test/jalankan_semua.sh
bash history/test/jalankan_semua.sh --tanpa-visual   # tanpa pengujian visual
```

Skrip uji mengubah isi database. `bersihkan.sh` dipanggil otomatis oleh setiap skrip,
dan salinan database sebelum pengujian ada di `history/backup/`.

Hasil pengujian terakhir, daftar skenario yang sudah dan belum diuji, ada di
[§10 sistem-pengaduan/README.md](sistem-pengaduan/README.md#10-status-pengujian).

---

## 8. Keamanan

- Prepared statement (`mysqli::prepare` dengan `bind_param`) untuk seluruh query berinput.
- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Seluruh output dari database dan formulir dicetak lewat `e()` (`htmlspecialchars` dengan `ENT_QUOTES`).
- Token CSRF pada setiap proses POST, diverifikasi di server lewat `verifikasi_csrf()`.
- `session_regenerate_id(true)` setelah login, `session_destroy()` saat keluar, cookie `HttpOnly` dan `SameSite=Lax`.
- Sesi idle diputus setelah 30 menit tanpa aktivitas.
- Unggahan divalidasi dengan MIME (`finfo`), ekstensi, dan batas 5 MB. Nama berkas diganti acak dan folder unggahan diblokir agar tidak mengeksekusi PHP.
- Otorisasi kepemilikan dicek di server untuk seluruh data pengaduan pelapor, jadi IDOR tidak cukup dengan menyembunyikan tombol.

Matriks ancaman dan penanganannya lengkap ada di
[§9 sistem-pengaduan/README.md](sistem-pengaduan/README.md#9-keamanan-yang-diterapkan).

---

## 9. Lisensi dan atribusi

Tampilan memakai template **tdesk** (folder `template/` dan `sistem-pengaduan/assets/`).
Font memakai Plus Jakarta Sans (SIL Open Font License, berkas lisensi disertakan).
Bootstrap, Font Awesome, Simple Line Icons, dan Jodit menyertakan berkas lisensi
masing-masing di dalam folder `vendor/`.
