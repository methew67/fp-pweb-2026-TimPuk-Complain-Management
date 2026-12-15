# ComplainTrack: Aplikasi Pengaduan (PHP Native)

Folder ini berisi aplikasi ComplainTrack: backend PHP Native dengan MySQLi yang
terintegrasi dengan template tdesk (panel admin + landing page publik).

Dokumentasi tingkat repository ada di [`../README.md`](../README.md).

---

## 1. Deskripsi aplikasi

ComplainTrack dipakai tiga kelompok pengguna:

- **Pengunjung**: membaca landing page, mendaftar, dan melacak tiket lewat kode + nomor HP tanpa login.
- **Pelapor**: mengirim pengaduan atau aspirasi lengkap dengan lampiran bukti, memantau statusnya,
  dan mengubah laporannya selama status masih `Menunggu`.
- **Petugas & Admin**: menangani pengaduan lewat tindak lanjut (tanggapan + perubahan status),
  serta mengelola data master (kategori, pelapor, akun petugas).

Status pengaduan hanya tiga dan tidak pernah mundur: `Menunggu → Diproses → Selesai`.
Status `Selesai` bersifat final.

---

## 2. Teknologi

| Komponen | Versi / keterangan |
| --- | --- |
| PHP | 8.x (diuji pada 8.4.0), ekstensi wajib: `mysqli`, `fileinfo`, `mbstring`, `session` |
| Basis data | MySQL / MariaDB 10.4 (InnoDB, `utf8mb4_unicode_ci`) |
| Front end | Bootstrap 5, Chart.js 4.4.1 (CDN, hanya di dashboard), JS vanilla |
| Server | Apache (XAMPP) atau server bawaan PHP (`php -S`) |

Tidak ada dependensi npm, Composer, atau framework PHP.

---

## 3. Persyaratan instalasi

1. PHP 8.x dengan ekstensi `mysqli`, `fileinfo`, `mbstring`.
2. MySQL 5.7+ atau MariaDB 10.4+ yang sedang berjalan.
3. Web server Apache (XAMPP) atau server bawaan PHP.
4. Akses menulis ke `uploads/lampiran/` (folder sudah ada di repository).

---

## 4. Konfigurasi database

### 4.1 Membuat database dan mengimpor seed

```bash
mysql -u root < database/complaintrack.sql
```

Berkas tersebut membuat database `complaintrack`, lalu tabel dan data contoh.
**Berkas memakai `DROP TABLE IF EXISTS`.** Backup dulu bila database sudah
berisi data.

Untuk shared hosting, pakai `database/complaintrack-hosting.sql`. Isi tabelnya
sama, tapi berkas itu tidak memakai `CREATE DATABASE` dan `USE` karena hosting
tidak memberi hak membuat database. Panduan lengkapnya ada di
[`docs/DEPLOY.md`](../docs/DEPLOY.md).

Isi seed:

| Tabel | Jumlah | Isi |
| --- | --- | --- |
| `users` | 6 | 1 admin, 2 petugas, 3 pelapor (password di-hash bcrypt) |
| `pelapor` | 5 | 3 terikat akun login, 2 dicatat admin tanpa akun |
| `kategori` | 5 | Fasilitas, Pelayanan, Akademik, Keamanan, Teknologi Informasi |
| `pengaduan` | 10 | `CT-2026-0001` … `CT-2026-0010`, status campuran |
| `tindak_lanjut` | 8 | Mengikuti status tiap pengaduan |

### 4.2 Konfigurasi aplikasi

Salin `config/env.example.php` → `config/env.php`, lalu sesuaikan:

```php
return [
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => 3306,
    'DB_NAME' => 'complaintrack',
    'DB_USER' => 'root',
    'DB_PASS' => '',

    // BASE_URL kosong bila aplikasi berada di akar domain/folder web server.
    // Isi '/sistem-pengaduan' bila aplikasi diletakkan di subfolder.
    'BASE_URL' => '',
];
```

`config/env.php` sudah masuk `.gitignore` (tidak ikut ter-commit).

Untuk deployment, kredensial produksi ditulis ke `config/env.deploy.php`
(juga diabaikan Git), lalu `tools/siapkan_zip_deploy.php` menumpangkannya ke
`config/env.php` di dalam zip siap-deploy. Panduan lengkapnya ada di
[`docs/DEPLOY.md`](../docs/DEPLOY.md).

### 4.3 Data dummy tambahan

`database/seed-dummy.sql` menambah 30 pengaduan (`CT-2026-0012` sampai `CT-2026-0041`),
8 pelapor, 2 akun petugas (`petugas3`, `petugas4`), dan 29 tindak lanjut. Isinya
dibuat-buat untuk demo, bukan data orang sungguhan.

```bash
mysql -u root complaintrack < database/seed-dummy.sql
```

Berkas ini hanya berisi `INSERT`, tidak menghapus data yang sudah ada, dan aman
dijalankan berulang kali. Id yang dipakai sengaja di luar rentang `AUTO_INCREMENT`
saat ini, jadi tidak bertabrakan dengan data yang dibuat lewat aplikasi.

Cek: `mysql -u root complaintrack -e "SELECT COUNT(*) FROM pengaduan WHERE id_pengaduan BETWEEN 101 AND 130;"` keluar angka `30`. Jumlah per status berubah-ubah selama aplikasi dipakai, jadi yang dicek adalah jumlah baris dummy-nya.

---

## 5. Cara menjalankan

Langkah lengkap sudah ada di
[README.md repository §3](../README.md#3-menjalankan-aplikasi). Yang berikut hanya
bagian yang khusus menyangkut aplikasi ini.

### 5.1 Server bawaan PHP

```bash
cd sistem-pengaduan
php -S localhost:8080 -t .
```

Buka `http://localhost:8080/`.

> `php -S` mengabaikan `.htaccess`. Kontrol "folder unggahan tidak boleh mengeksekusi PHP"
> hanya berlaku di Apache/XAMPP. Daftar putih ekstensi, pemeriksaan MIME, dan nama
> berkas acak tetap berlaku di keduanya.

### 5.2 Lokasi di subfolder

Bila aplikasi diletakkan di subfolder (mis. `http://localhost/proyek/complaintrack/`),
isi `BASE_URL` dengan `/proyek/complaintrack` supaya seluruh tautan dan aset benar.

Cek: `curl -s http://localhost:8080/ | grep assets/` menampilkan tag `<link>`
dengan awalan `/proyek/complaintrack/assets/`.

---

## 6. Akun demo

| Peran | Username | Password | Nama lengkap |
| --- | --- | --- | --- |
| Admin | `admin` | `Admin#2026` | Administrator Sistem |
| Petugas | `petugas1` | `Petugas#2026` | Matthew Adrian |
| Petugas | `petugas2` | `Petugas#2026` | Irsyad Akbar |
| Petugas | `petugas3` | `Petugas#2026` | Melinda Sari |
| Petugas | `petugas4` | `Petugas#2026` | Yusuf Hamzah |
| Pelapor | `pelapor1` | `Pelapor#2026` | Budi Santoso |
| Pelapor | `pelapor2` | `Pelapor#2026` | Siti Aisyah |
| Pelapor | `pelapor3` | `Pelapor#2026` | Rizky Pratama |

`petugas3` dan `petugas4` dibuat oleh `database/seed-dummy.sql`, jadi keduanya
hanya ada setelah berkas itu diimpor.

Ganti password akun demo sebelum aplikasi dipublikasikan.

---

## 7. Struktur folder

```text
sistem-pengaduan/
├── assets/
│   ├── admin/            # Salinan template/admin: css, js, font, gambar, vendor
│   ├── front/            # Salinan template/front (landing page)
│   ├── css/custom.css    # Penyesuaian kecil di atas template
│   ├── js/app.js         # Toggle password, konfirmasi password, modal hapus, menu mobile
│   └── img/              # Favicon aplikasi
├── config/
│   ├── .htaccess          # Menolak akses HTTP langsung ke folder ini
│   ├── env.example.php   # Contoh konfigurasi (di-commit)
│   ├── env.deploy.example.php # Contoh konfigurasi produksi (di-commit)
│   ├── env.php           # Konfigurasi lokal (di-.gitignore)
│   ├── env.deploy.php    # Kredensial produksi (di-.gitignore, lokal saja)
│   ├── koneksi.php       # Koneksi MySQLi, timezone Asia/Jakarta
│   └── helpers.php       # Session, guard, CSRF, flash, escape, transisi status, statistik
├── database/
│   ├── .htaccess          # Menolak akses HTTP langsung ke folder ini
│   ├── complaintrack.sql # Skema + seed demo (MySQL lokal, ada CREATE DATABASE)
│   ├── complaintrack-hosting.sql # Skema + seed demo untuk shared hosting
│   └── seed-dummy.sql    # Data dummy tambahan (opsional)
├── layout/               # Cangkang tampilan
│   ├── header.php        # <head>, sidebar pemicu, navbar
│   ├── sidebar.php       # Menu per role
│   ├── navbar.php        # Topbar
│   ├── footer.php        # Footer + pemuat skrip
│   ├── auth_header.php   # Cangkang halaman login/registrasi
│   ├── auth_footer.php
│   ├── publik_header.php # Cangkang halaman publik
│   ├── publik_footer.php
│   └── modal_hapus.php   # Modal konfirmasi hapus (POST + CSRF)
├── modules/
│   ├── auth/             # login.php, register.php, logout.php
│   ├── dashboard/        # index.php
│   ├── pengaduan/        # index.php, tambah.php, detail.php, edit.php, hapus.php
│   ├── tindak-lanjut/    # simpan.php, edit.php
│   ├── pelapor/          # index.php, tambah.php, edit.php, hapus.php, _form.php
│   ├── kategori/         # index.php, tambah.php, edit.php, hapus.php, _form.php
│   ├── users/            # index.php, tambah.php, edit.php, hapus.php, _form.php
│   ├── profil/           # index.php (data diri + ganti password)
│   └── publik/           # cek-status.php
├── uploads/lampiran/     # Bukti pengaduan + .htaccess (blokir eksekusi PHP)
├── index.php             # Landing page publik
├── error-403.php         # Halaman akses ditolak (standalone)
├── error-404.php         # Halaman tidak ditemukan (standalone)
├── .htaccess             # DirectoryIndex, ErrorDocument, blokir .sql/.md/.log
└── .gitignore
```

---

## 8. Penjelasan modul

### 8.1 `config/helpers.php`: seluruh pembantu yang dipakai bersama

| Fungsi | Perilaku |
| --- | --- |
| `e($teks)` | `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`: dipakai untuk semua output |
| `tanggal_indo($tanggal)` | `2026-12-10` → `10 Des 2026` |
| `wajib_login()` | Belum login → arahkan ke login. Sekalian memeriksa idle timeout 30 menit |
| `wajib_role([...])` | Role tidak diizinkan → HTTP 403 + `error-403.php` |
| `csrf_token()` / `csrf_field()` | Token stabil per sesi, dirotasi saat login/logout |
| `verifikasi_csrf()` | Token POST tidak cocok → HTTP 419 dan berhenti |
| `set_flash($tipe, $pesan)` / `render_flash()` | Pesan sekali pakai (alert Bootstrap) untuk request berikutnya |
| `redirect($url)` | `header('Location: ...'); exit;` |
| `transisi_status_valid($dari, $ke)` | Menegakkan aturan "status tidak mundur" dan "Selesai final" |
| `statistik_pengaduan($id_pelapor = null)` | Hitung total per status; dipakai dashboard dan landing page |

### 8.2 Autentikasi (`modules/auth/`)

- `login.php`: memakai **username** (bukan email). Pesan galat dibuat sama untuk username
  tidak terdaftar maupun password salah. `session_regenerate_id(true)` setelah berhasil.
- `register.php`: membuat satu baris `users` (role selalu `pelapor`) dan satu baris `pelapor`
  dalam satu transaksi. Username/email ganda, password < 8 karakter, dan konfirmasi yang
  tidak cocok ditolak.
- `logout.php`: mengosongkan sesi dan mengembalikan ke halaman login.

### 8.3 Dashboard (`modules/dashboard/index.php`)

Empat kartu statistik, grafik batang per kategori, grafik garis 12 bulan terakhir, dan tabel
5 pengaduan terbaru. Untuk role `pelapor`, seluruh angka dibatasi ke pengaduannya sendiri.
Grafik memakai Chart.js dari CDN; bila CDN tidak terjangkau, halaman tetap berfungsi tanpa grafik.

### 8.4 Pengaduan (`modules/pengaduan/`)

- `index.php`: daftar dengan pencarian (kode/judul/nama pelapor) dan filter yang bisa digabung
  (status, kategori, prioritas, jenis laporan, rentang tanggal), 10 baris per halaman.
  Filter tetap aktif saat berpindah halaman.
- `tambah.php`: hanya pelapor. Kode `CT-TAHUN-NNNN` dibuat di dalam transaksi.
  Lampiran wajib (JPG/JPEG/PNG/PDF, maks. 5 MB, MIME dicek dengan `finfo`).
- `detail.php`: seluruh data + linimasa riwayat tindak lanjut + formulir tindak lanjut
  untuk petugas/admin. Pemeriksaan kepemilikan (IDOR) dilakukan di server.
- `edit.php`: pelapor hanya boleh mengubah laporannya yang masih `Menunggu`;
  admin boleh mengubah yang belum `Selesai`. Mengganti lampiran menghapus berkas lama.
- `hapus.php`: hanya POST + CSRF. Menghapus riwayat tindak lanjut (CASCADE) dan berkas lampiran.

### 8.5 Tindak lanjut (`modules/tindak-lanjut/`)

- `simpan.php`: menyimpan tanggapan dan memperbarui `pengaduan.status` dalam satu transaksi.
  Status hanya boleh maju; pengaduan `Selesai` ditolak.
- `edit.php`: hanya teks tanggapan yang diubah (tidak mengubah riwayat status),
  oleh pembuatnya atau admin, selama pengaduan belum `Selesai`.

### 8.6 Pelapor, Kategori, Pengguna

| Modul | Admin | Petugas |
| --- | --- | --- |
| Pelapor | CRUD | Lihat saja |
| Kategori | CRUD | Lihat saja |
| Pengguna | CRUD (akun admin/petugas) | Tidak punya akses |

Penghapusan ditolak bila datanya masih dipakai (BR-08): kategori yang dipakai pengaduan,
pelapor yang punya pengaduan, akun yang pernah men.autoconfigure, dan admin tidak boleh
menghapus akunnya sendiri.

### 8.7 Profil (`modules/profil/index.php`)

Dua formulir: ubah data diri (nama, email, dan nomor HP untuk pelapor) dan ganti password
(wajib mengisi password lama). Sesi ikut diperbarui agar sidebar langsung menampilkan nama baru.

### 8.8 Publik (`index.php`, `modules/publik/cek-status.php`)

Landing page memuat ringkasan jumlah pengaduan per status.
Cek status mensyaratkan **kode pengaduan + nomor HP pelapor**; bila tidak cocok, pesan yang
ditampilkan selalu "Data tidak ditemukan" (tidak membocorkan mana yang salah) dan data
pribadi pelapor tidak pernah ditampilkan.

### 8.9 Rute, parameter, dan respons

Semua rute adalah berkas PHP yang dipanggil lewat peramban, bukan endpoint API.
Aturannya: `GET` untuk membaca, `POST` untuk menulis, dan setiap `POST` wajib
disertai `csrf_token` dari `csrf_field()`. Token dibaca dari formulir, bukan dari
URL.

| Rute | Metode | Akses | Parameter | Respons |
| --- | --- | --- | --- | --- |
| `/` | GET | Pengunjung | - | 200, landing page dengan ringkasan status pengaduan |
| `/modules/publik/cek-status.php` | GET, POST | Pengunjung | `kode_pengaduan`, `no_hp` | 200 dengan rincian tiket, atau 200 dengan pesan "Data tidak ditemukan" |
| `/modules/auth/login.php` | GET, POST | Pengunjung | `username`, `password` | 302 ke dashboard bila benar, 200 dengan pesan galat bila salah |
| `/modules/auth/register.php` | GET, POST | Pengunjung | `nama_lengkap`, `username`, `email`, `no_hp`, `password`, `konfirmasi_password` | 302 ke login bila berhasil, 200 dengan pesan validasi bila gagal |
| `/modules/auth/logout.php` | GET | Semua | - | 302 ke login, sesi dihapus |
| `/modules/dashboard/index.php` | GET | Semua | - | 200 setelah login, 302 ke login bila belum masuk |
| `/modules/pengaduan/index.php` | GET | Semua | `q`, `status`, `id_kategori`, `jenis_laporan`, `prioritas`, `tgl_mulai`, `tgl_selesai`, `page` | 200 daftar pengaduan, 302 ke login bila belum masuk |
| `/modules/pengaduan/tambah.php` | GET, POST | Pelapor | `judul_pengaduan`, `isi_pengaduan`, `id_kategori`, `jenis_laporan`, `lokasi`, `tanggal_pengaduan`, `prioritas`, berkas `lampiran` | 302 ke detail tiket bila tersimpan, 200 dengan pesan validasi bila ditolak |
| `/modules/pengaduan/detail.php` | GET | Semua | `id` | 200 untuk pengaduan yang boleh dilihat, 403 untuk pengaduan orang lain, 404 bila id tidak ada |
| `/modules/pengaduan/edit.php` | GET, POST | Semua | `id` dan sama seperti `tambah.php` | 200 formulir, 302 setelah simpan, 403 bila pengaduan milik orang lain atau statusnya `Selesai` |
| `/modules/pengaduan/hapus.php` | POST | Semua | `id_pengaduan` | 302 ke daftar setelah dihapus, 403 bila bukan pemilik |
| `/modules/tindak-lanjut/simpan.php` | POST | Petugas, Admin | `id_pengaduan`, `status_progress`, `tanggapan` | 302 ke detail, 403 bila transisi status tidak sah |
| `/modules/tindak-lanjut/edit.php` | POST | Petugas, Admin | `id_pengaduan`, `id_tindak_lanjut`, `tanggapan` | 302 ke detail |
| `/modules/pelapor/` | GET, POST | Admin, Petugas | `nama_pelapor`, `no_identitas`, `email`, `no_hp`, `alamat` | 200 daftar, 302 setelah simpan |
| `/modules/kategori/` | GET, POST | Admin, Petugas | `nama_kategori`, `deskripsi` | 200 daftar, 302 setelah simpan |
| `/modules/users/` | GET, POST | Admin | `username`, `nama_lengkap`, `email`, `password`, `konfirmasi_password`, `role` | 200 daftar, 302 setelah simpan |
| `/modules/profil/index.php` | GET, POST | Semua | `aksi` (`profil` atau `password`), `nama_lengkap`, `email`, `no_hp`, `password_lama`, `password_baru`, `konfirmasi_baru` | 200 formulir, 302 setelah simpan |

Contoh yang benar-benar dipakai, dari isi database lokal:

```bash
curl -s -c jar.txt http://127.0.0.1:8080/modules/publik/cek-status.php \
  | grep -o 'name="csrf_token" value="[^"]*"'
# name="csrf_token" value="ec9b710e1a0f..."

curl -s -b jar.txt -X POST http://127.0.0.1:8080/modules/publik/cek-status.php \
  -d "csrf_token=ec9b710e1a0f..." \
  -d "kode_pengaduan=CT-2026-0012" \
  -d "no_hp=081312450987"
```

```text
Tiket: CT-2026-0012
Lampu koridor gedung rektor padam sejak malam
Kategori: Fasilitas
Status: Menunggu
```

Kode dan nomor HP harus berpasangan. Nomor HP yang salah tidak menghasilkan
tanggapan berbeda, halaman tetap menjawab "Data tidak ditemukan".

Kode status yang dipakai aplikasi:

| Kode | Arti | Pemicu |
| --- | --- | --- |
| 200 | Berhasil | Halaman dirender |
| 302 | Pengalihan | Sudah login, atau proses selesai lalu diarahkan |
| 403 | Akses ditolak | Role tidak sesuai, atau pengaduan milik orang lain |
| 404 | Tidak ditemukan | Id pengaduan tidak ada |
| 405 | Metode tidak diizinkan | Endpoint yang hanya menerima POST dipanggil dengan GET |
| 419 | Token CSRF tidak cocok | Formulir dimuat lama lalu dikirim ulang |

---

## 9. Keamanan yang diterapkan

| Ancaman | Penanganan |
| --- | --- |
| SQL injection | Prepared statement untuk seluruh query berinput |
| Password bocor | `password_hash()` / `password_verify()`, panjang minimal 8 karakter |
| XSS | Semua output lewat `e()` |
| CSRF | Token acak per sesi, diverifikasi di server pada setiap POST |
| Session fixation | `session_regenerate_id(true)` saat login; cookie `HttpOnly` + `SameSite=Lax` |
| Akses tanpa hak | `wajib_login()` + `wajib_role()` di setiap halaman dan setiap aksi POST |
| IDOR | Cek kepemilikan via `pelapor.id_user` sebelum tampil/ubah/hapus |
| Upload berbahaya | Cek MIME + ekstensi + 5 MB, nama file acak, `.htaccess` blokir eksekusi PHP |
| Hapus lewat URL | Hanya POST + CSRF + konfirmasi |
| Enumerasi tiket | Cek status butuh kode **dan** nomor HP |
| Sesi menggantung | Timeout idle 30 menit |

---

## 10. Status pengujian

### 10.1 Hasil

Pengujian dijalankan pada **2026-12-15** terhadap server `php -S 127.0.0.1:8080` dengan
MariaDB 10.4.32 dan PHP 8.4.0. Database `complaintrack` saat itu berisi data seed saja
(5 kategori, 5 pelapor, 10 pengaduan, 8 tindak lanjut, 6 pengguna). Setiap skrip mengubah
data pengujian sementara lalu membersihkannya kembali, dan isi database setelah pengujian
diverifikasi identik dengan data seed.

| Kelompok | Jumlah PASS | Jumlah FAIL |
| --- | --- | --- |
| `history/test/smoke.sh`: guard, role, IDOR, CSRF, transisi status, metode HTTP | 52 | 0 |
| `history/test/fungsional.sh`: registrasi, unggah, tindak lanjut, CRUD, cek status, XSS, SQLi, profil | 37 | 0 |
| `history/test/fungsional2.sh`: skenario PRD §13 (TC-03, TC-08, TC-10, TC-16, TC-20, TC-21, TC-23) | 21 | 0 |
| `history/test/keamanan.sh`: SQLi, XSS, CSRF, matriks role, IDOR, session, upload, transisi status, hapus berelasi | 157 | 0 |
| `history/test/visual.js`: layout 360/768/1366 px, elemen penting, grafik, modal, error JavaScript | 310 | 0 |
| `php -l` seluruh berkas PHP | 0 error sintaks | |
| Pemeriksa statis `bind_param` | 68 pemanggilan, 0 bermasalah | |

Total: **577 pemeriksaan PASS, 0 FAIL**.

Angka di atas berasal dari berkas hasil di `history/test/*_out.txt`. Pengujian ini
belum dijalankan ulang setelah `database/seed-dummy.sql` diimpor, jadi angkanya
menggambarkan kondisi database yang hanya berisi data seed.

Menjalankan seluruh pengujian sekaligus:

```bash
bash history/test/jalankan_semua.sh            # semuanya
bash history/test/jalankan_semua.sh --tanpa-visual   # tanpa pengujian visual
```

Skrip uji butuh server yang berjalan (`php -S 127.0.0.1:8080 -t sistem-pengaduan`) dan
database `complaintrack` yang sudah berisi data seed. Pengujian visual juga
memerlukan Chrome yang listening di `--remote-debugging-port=9222`.

### 10.2 Yang sudah diuji

- Landing page, cek status, login, registrasi: HTTP 200.
- Semua halaman terproteksi mengarah ke login bila belum masuk.
- Matriks hak akses PRD §5.2 per role (admin / petugas / pelapor), termasuk 403 pada akses lintas role.
- IDOR: pelapor A tidak dapat membuka, mengubah, atau menghapus pengaduan pelapor B (403).
- CSRF ditolak dengan HTTP 419 pada setiap endpoint POST yang diuji.
- Transisi status: `Selesai` tidak bisa dimundurkan, tidak bisa diedit, tidak bisa dihapus,
  dan tidak bisa diberi tindak lanjut baru.
- Unggah: PNG valid diterima; `.php`, `.txt`, dan berkas > 5 MB ditolak tanpa menyimpan baris baru.
- Hapus pengaduan ikut menghapus riwayat tindak lanjut dan berkas lampiran.
- Hapus kategori terpakai, pelapor berpengaduan, akun yang pernah meniautentik, dan akun sendiri ditolak.
- CRUD kategori, pelapor, dan pengguna; atur ulang password pengguna.
- Cek status publik: kode + HP benar menampilkan rincian, HP salah menampilkan pesan umum.
- XSS: payload `<script>` tersimpan apa adanya dan selalu di-escape saat ditampilkan.
- SQL injection pada login dan kotak pencarian tidak menimbulkan galat maupun perubahan hasil.
- Timeout sesi idle 30 menit (diuji dengan menggeser `last_activity` pada berkas sesi):
  permintaan dialihkan ke halaman login dengan flash "Sesi Anda berakhir karena tidak
  aktif selama 30 menit".
- Cookie sesi memakai flag `HttpOnly` dan `SameSite`; id sesi berganti setelah login
  (anti session fixation); logout memutus akses.
- Password di database disimpan sebagai hash bcrypt (`$2y$`), bukan teks polos.
- Unggah wajib menyertakan lampiran (BR-10); berkas `.php`, `.png.php`, `.png` berisi
  kode PHP, `.txt`, dan berkas > 5 MB semuanya ditolak tanpa menambah baris pengaduan.
  Nama berkas di server berupa hex acak, bukan nama unggahan.
- Setiap respons halaman tidak memuat galat JavaScript dan tidak ada sumber daya
  (CSS/JS/gambar) yang gagal dimuat.
- Halaman 403 dan 404 tampil utuh pada ketiga lebar layar, tanpa overflow horizontal.
- Profil: ubah data diri, ganti password (password lama salah ditolak), logout memutus akses.
- Tampilan pada 360 px, 768 px, dan 1366 px (landing, login, registrasi, cek status, dashboard,
  daftar pengaduan, detail pengaduan, form pengaduan, kategori, pengguna, profil, halaman 404).
- Grafik dashboard benar-benar ter-render (Chart.js termuat dari CDN, kanvas berisi piksel).
- Tabel dan pagination: halaman terfilter menampilkan tepat 10 baris dan tautan halaman 2
  tetap membawa parameter filter.
- Modal konfirmasi hapus: modal terbuka pada 360 / 768 / 1366 px, judul tampil utuh,
  dialog memiliki nama aksesibel (`aria-labelledby`), dan tidak ada overflow horizontal.

### 10.3 Yang belum / belum bisa diverifikasi

- Kontrol `.htaccess` pada `uploads/lampiran/` hanya berlaku di Apache/XAMPP;
  `php -S` mengabaikannya, jadi aturan "folder unggahan tidak boleh mengeksekusi PHP"
  **belum diuji end-to-end di lingkungan ini**. Lapisan perlindungan di dalam aplikasi
  (daftar putih ekstensi + MIME + nama berkas acak) sudah diuji dan menolak berkas berbahaya.
- Penampilan visual pada perangkat sungguhan (iOS/Android) belum diuji, hanya simulasi
  lebar layar lewat Chrome DevTools Protocol.
- Tidak ada uji beban (load test) maupun uji kompatibilitas lintas browser selain Chrome.
- Timeout sesi idle 30 menit sudah diuji dengan menggeser `last_activity` pada berkas sesi,
  tetapi belum diuji secara otomatis di dalam skrip uji.
- Notifikasi email/WhatsApp, ekspor PDF/Excel, dan LAPORAN AKTIVITAS tidak ada (di luar lingkup PRD).
- Halaman detail pelapor (FR-PLP-03, prioritas C) sengaja tidak dibuat.
- Saat verifikasi, database `complaintrack` berisi 9 baris sisa pengujian dari sesi yang
  terputus (judul "Paginated Uji Nomor N"). Baris tersebut dibersihkan, dan database
  dipulihkan ke isi persis `database/complaintrack.sql`.
- Setelah pengujian, `database/seed-dummy.sql` diimpor ke database yang sama, jadi isi
  database sekarang adalah data seed ditambah 30 pengaduan dummy, 8 pelapor, 2 akun
  petugas, dan 29 tindak lanjut. Angka 577 PASS pada §10.1 belum dihitung ulang setelah
  impor tersebut.

Catatan audit desain: pemeriksaan `impeccable detect` terhadap server yang berjalan
menemukan beberapa catatan yang **berasal dari template tdesk**, bukan dari kode
aplikasi. Teks 10 px pada label peran di sidebar (`.sidebar-user small` di
`admin.css`), font Plus Jakarta Sans, kontras warna pasangan biru template
(4,4:1 terhadap syarat 4,5:1), dan dekorasi `.question-bubble` pada landing page.
Ke-39 berkas CSS/JS di `assets/` sudah diverifikasi identik dengan `template/`
(kecuali `admin.js` yang dilokalkan ke Bahasa Indonesia). Perbaikan catatan
tersebut berarti mengubah template, sehingga dibiarkan apa adanya.

---

## 11. Riwayat perbaikan

### 11.1 Sesi terakhir (backend)

| Berkas | Masalah | Perbaikan |
| --- | --- | --- |
| `modules/auth/register.php` | `bind_param('iss', …)` untuk 4 nilai menyebabkan `ArgumentCountError`: **seluruh pendaftaran gagal** | Tipe diubah menjadi `isss`; `catch` diubah ke `Throwable` supaya transaksi tetap di-*rollback* |
| `modules/pengaduan/edit.php`, `modules/pengaduan/hapus.php` | Cek status `Selesai` dijalankan sebelum cek kepemilikan, sehingga pelapor orang lain menerima 302 (membocorkan status) alih-alih 403 | Cek IDOR didahulukan |
| `modules/pengaduan/index.php`, `modules/dashboard/index.php`, `modules/profil/index.php` | `fetch_assoc()['kolom']` menimbulkan warning "null array offset" saat baris tidak ada | Hasil query disimpan di variabel lebih dulu |
| `modules/auth/login.php`, `modules/auth/register.php` | Pesan flash (sesi habis, keluar, daftar berhasil) tidak pernah ditampilkan karena `render_flash()` tidak dipanggil | Flash kini dirender di kedua halaman |
| `modules/dashboard/index.php` | Grafik garis hanya 6 bulan (PRD §7.3 FR-DSH-03 meminta 12 bulan) | Diganti 12 bulan |
| `error-403.php`, `error-404.php` | Halaman error masih berupa panel di dalam layout, berbeda dari rencana desain §4a/§6 | Dibuat halaman mandiri mengikuti `template/admin/error-403.html` dan `error-404.html` |

### 11.2 Sesi ini (pengujian & dokumentasi)

Tidak ada perubahan pada logika backend. Seluruh perbaikan ada pada perkakas uji,
dokumentasi, dan dua perbaikan semantik di markup. Kode backend lolos PHP lint, lolos
pemeriksaan `bind_param`, dan seluruh 577 pemeriksaan otomatis berhasil.

| Berkas | Masalah | Perbaikan |
| --- | --- | --- |
| `history/test/fungsional2.sh` | TC-10 mengedit pengaduan demo milik `pelapor1` secara permanen (judul & prioritas tertimpa, tidak pernah dikembalikan) | Skrip membuat pengaduan uji sendiri lalu menghapusnya kembali |
| `history/test/fungsional.sh`, `fungsional2.sh` | Data uji (user, pelapor, pengaduan) tidak pernah dibersihkan, menumpuk di database | Pembersihan berbasis pencatatan ID (`history/test/bersihkan.sh`), hanya data uji yang dihapus |
| `history/test/fungsional.sh` | Variabel salah ketik `$KCODE` membuat pemeriksaan status pengaduan selalu kosong | Diperbaiki menjadi `$KODE` |
| `history/test/fungsional.sh` | Pengunggahan lampiran tanpa berkas `.png` membuat skrip mengira pengaduan gagal dibuat | Perbaikan pada skrip uji: lampiran diwajibkan (sesuai aturan aplikasi) |
| `history/test/keamanan.sh` (baru) | Keamanan belum diuji otomatis | 157 pemeriksaan: SQLi, XSS, CSRF, matriks role, IDOR, session, upload, transisi status, hapus berelasi |
| `history/test/visual.js` (baru) | Tangkapan layar lama hanya menyimpan gambar tanpa memeriksa apa pun | Ditambah pemeriksaan layout, elemen penting, galat JavaScript, dan piksel grafik |
| `history/test/bersihkan.sh` (baru) | Tidak ada mekanisme pembersihan data uji | Dibuat; dipakai bersama oleh seluruh skrip uji |
| `history/test/jalankan_semua.sh` (baru) | Setiap skrip harus dijalankan manual satu per satu | Runner menjalankan lint + seluruh skrip berurutan dan memverifikasi keadaan database |
| `.gitignore` (baru, root) | `history/test/` memuat cookie jar berisi token sesi aktif yang bisa ikut ter-commit | Artefak sementara dikecualikan; skrip uji dan ringkasan hasil tetap disimpan |
| `README.md` | Tautan ke status pengujian menunjuk ke `#7-status-pengujian` (sebenarnya §10) | Tautan diperbaiki |
| `README.md` | Skrip `keamanan.sh`, `visual.js`, dan `bersihkan.sh` belum terdaftar | Ditambahkan ke tabel skrip uji |
| `sistem-pengaduan/README.md` | Kalimat memuat Bahasa asing ("改成", "pelaporforeign receives") dan angka PASS sudah usang | Teks dibetulkan, angka diperbarui ke 577 PASS / 0 FAIL |
| `modules/pengaduan/index.php`, `modules/pengaduan/detail.php` | Judul modal memakai `<h5>` sehingga hierarki heading melompat dari `<h1>` ke `<h5>` (ditemukan audit desain), dan dialog tidak punya `aria-labelledby` | Judul modal menjadi `<h2 class="modal-title fs-5">` + `aria-labelledby`, mengikuti pola `layout/modal_hapus.php` yang sudah ada. Ukuran huruf tetap 20 px |
| `history/test/visual.js` | Pengujian visual tidak pernah membuka modal | Ditambah pemeriksaan buka modal, tag judul, nama aksesibel, dan overflow pada 3 lebar layar |

### 11.3 Sesi data dummy dan penulisan ulang dokumentasi

Tidak ada perubahan pada kode aplikasi. Sesi ini menambah data contoh dan merapikan
kedua berkas README.

| Berkas | Masalah | Perbaikan |
| --- | --- | --- |
| `database/seed-dummy.sql` (baru) | Data seed hanya 10 pengaduan, jadi filter, grafik, dan pagination belum bisa dicoba dengan benar | Ditambah 30 pengaduan (`CT-2026-0012` sampai `CT-2026-0041`), 8 pelapor, 2 akun petugas, dan 29 tindak lanjut. Hanya `INSERT`, id di luar rentang `AUTO_INCREMENT`, aman diulang |
| `database/seed-dummy.sql` | Dua baris awal menunjuk `id_pelapor` 23 yang hanya ada di database lokal, jadi impor ke database bersih gagal | Kedua baris diarahkan ke pelapor hasil seed (`id_pelapor` 5 dan 4) |
| `README.md` (root) dan `README.md` (aplikasi) | Isi yang sama muncul di dua berkas dan sudah berbeda satu sama lain: akun `petugas3` dan `petugas4` hanya ada di tabel root, padahal tabel aplikasi yang menyebut keduanya | Bagian yang tumpang tindih dipisah. Tabel konfigurasi, struktur folder, dan cara menjalankan pindah ke satu sumber: root jadi pintu masuk dengan quick start, aplikasi jadi referensi rinci |
| `README.md` (root) | Langkah menjalankan tidak punya cara memastikan berhasil, sehingga kesalahan baru ketahuan setelah halaman dibuka | Tiap langkah diberi satu baris "Cek:" dengan perintah atau hasil yang harus terlihat |
| `README.md` (aplikasi) | Tabel akun demo tidak menyebut `petugas3` dan `petugas4` | Ditambah, beserta kolom nama lengkap |
| `README.md` (root) | Bagian "Modul aplikasi" hanya menyebut nama berkas | Ringkasan peran per modul, rincian rute ada di §8 README aplikasi |
| `README.md` (aplikasi) | Tidak ada daftar rute, parameter, dan kode status | Ditambah §8.9 berisi tabel rute, contoh permintaan nyata, dan tabel kode status 200, 302, 403, 404, 405, 419 |
| `README.md` (aplikasi) | Paragraf pengantar §10 terulang di §10.1 | Paragraf ganda dihapus |
| `README.md` (aplikasi) | Klaim "database dipulihkan ke isi persis `complaintrack.sql`" tidak lagi benar setelah impor data dummy | Disesuaikan: isi database sekarang seed ditambah data dummy, dan angka 577 PASS dinyatakan belum dihitung ulang setelah impor itu |
| Kedua README | Tanda pisah em dash dipakai di 33 titik | Diganti titik dua, koma, atau tanda kurung |

---

## 12. Pemecahan masalah

| Gejala | Penyebab & solusi |
| --- | --- |
| "Database tidak tersedia" | `config/env.php` salah atau database belum di-import. Periksa juga ekstensi `mysqli` aktif |
| Halaman kosong / putih | Aktifkan `display_errors` sementara di PHP untuk melihat galat, atau periksa `error_log` Apache |
| Grafik dashboard kosong | CDN Chart.js tidak terjangkau. Halaman tetap berfungsi; grafik butuh koneksi internet |
| Tautan atau aset rusak | `BASE_URL` di `config/env.php` belum sesuai lokasi aplikasi |
| Unggahan ditolak | Format harus JPG/JPEG/PNG/PDF dan maksimal 5 MB. Pesan galat tampil di formulir |
| "Sesi formulir sudah kedaluwarsa" (419) | Token CSRF tidak cocok. muat ulang halaman lalu ulangi |
| Admin tidak bisa menghapus akun | Akun sendiri atau akun yang sudah pernah meniautentik tidak boleh dihapus (BR-08) |
