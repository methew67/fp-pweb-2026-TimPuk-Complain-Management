# Deploy ComplainTrack ke hosting

Panduan memasang ComplainTrack di shared hosting cPanel pada domain
`complaintracker.theicads.com`.

| | |
| --- | --- |
| **Domain** | `complaintracker.theicads.com` |
| **Folder web** | `public_html/complaintracker.theicads.com/` |
| **Isi folder** | Isi folder `sistem-pengaduan/` diletakkan **langsung** di sana, tanpa subfolder |
| **Basis data** | Nama database di panel cPanel, disimpan di `config/env.deploy.php` |
| **Akun basis data** | Username database di panel cPanel, disimpan di `config/env.deploy.php` |
| **PHP** | 8.0 atau lebih baru, ekstensi `mysqli`, `fileinfo`, `mbstring` aktif |
| **Zona waktu** | `Asia/Jakarta`, sudah ditetapkan di `config/koneksi.php` |

Nama database, username, dan password **tidak ditulis di dokumen ini** dan
tidak ada di berkas mana pun yang dipush ke Git. Semuanya dituangkan ke
`config/env.deploy.php`, berkas lokal yang sudah masuk `.gitignore`, lalu
dimasukkan ke paket deploy lewat `tools/siapkan_zip_deploy.php`. Lihat
[bagian 5](#5-menyiapkan-paket-aplikasi).
Aplikasi memakai tautan absolut ke root domain, jadi `BASE_URL` di
`config/env.php` harus **kosong**. Isi `BASE_URL` hanya kalau aplikasinya
diletakkan di subfolder, misalnya `https://domain/proyek/complaintracker/`.

Kredensial basis data tidak tersimpan di berkas mana pun yang dipush ke Git.
Password database yang pernah dibagikan lewat percakapan harus dirotasi
sebelum domain dipublikasikan. Cara menuliskannya ada di
[bagian 5](#5-menyiapkan-paket-aplikasi).

---

## 1. Alur deployment

Kerjakan berurutan. Setiap langkah sudah lewat pemeriksaan.

- [ ] 1. Domain terhubung ke hosting.
- [ ] 2. Document root domain menunjuk ke `public_html/complaintracker.theicads.com/`.
- [ ] 3. Database dan user basis data dibuat lewat cPanel.
- [ ] 4. Skema basis data diimpor ke database yang baru dibuat.
- [ ] 5. Kredensial produksi ditulis ke `config/env.deploy.php` di komputer lokal.
- [ ] 6. Zip siap-deploy disusun dengan `tools/siapkan_zip_deploy.php`.
- [ ] 7. Zip diunggah dan diekstrak langsung ke document root.
- [ ] 8. Izin folder disetel.
- [ ] 9. Koneksi basis data dipastikan jalan.
- [ ] 10. Landing page diperiksa.
- [ ] 11. Login tiap peran diuji.
- [ ] 12. Pembuatan dan pelacakan pengaduan diuji.
- [ ] 13. Unggah lampiran diperiksa.
- [ ] 14. Error log dibaca.
- [ ] 15. HTTPS dipastikan aktif.
- [ ] 16. Pemeriksaan keamanan akhir dijalankan.

---

## 2. Prasyarat

- [ ] Domain `complaintracker.theicads.com` sudah diarahkan ke hosting. Di
      cPanel, **Domains** → **Manage Domains**, lalu klik ikon roda gigi di
      baris domain dan pilih **Change Document Root**. Arahkan ke
      `public_html/complaintracker.theicads.com/`.
- [ ] Folder `public_html/complaintracker.theicads.com/` sudah ada.
- [ ] PHP 8.0 atau lebih baru terpasang untuk domain ini. Di cPanel, **Software**
      → **MultiPHP Manager**. Cek lewat `phpinfo.php` seperti dijelaskan di
      [bagian 9](#9-pengaturan-php-di-panel).

---

## 3. Membuat database dan user di cPanel

Di cPanel, buka **MySQL Databases**.

1. **Create New Database**. Isi kotak nama dengan bagian belakang nama
   database yang Anda inginkan. cPanel menambah prefiks akun hosting di
   depan, jadi nama lengkapnya jadi berbeda dari yang Anda ketik. Catat nama
   lengkap itu, dipakai di langkah 2 dan di `config/env.deploy.php`.
2. **Create New User**. Isi kotak nama dengan bagian belakang username yang
   Anda inginkan, lalu password baru. Password database berbeda dari
   password cPanel Anda.
3. **Add User To Database**. Pilih user dan database yang baru dibuat, lalu
   centang **ALL PRIVILEGES**.

Buka entri database itu lalu catat kolom **Host**. Pada sebagian akun cPanel
nilainya `localhost`, pada sebagian lain berupa nama host MySQL. Nilai inilah
yang jadi `DB_HOST` di [bagian 5](#5-menyiapkan-paket-aplikasi).

---

## 4. Mengimpor skema dan data contoh

Skema ada di dua berkas. Pilih yang benar:

| Berkas | Isi | Dipakai untuk |
| --- | --- | --- |
| `sistem-pengaduan/database/complaintrack-hosting.sql` | Skema + data contoh, tanpa `CREATE DATABASE` dan `USE` | Shared hosting, ini yang dipakai |
| `sistem-pengaduan/database/complaintrack.sql` | Skema + data contoh, dengan `CREATE DATABASE` dan `USE` | MySQL lokal, tidak ada hak membuat database di hosting |

Impor lewat phpMyAdmin: pilih database yang baru dibuat, tab **Import**, pilih
berkas `complaintrack-hosting.sql`, lalu **Go**.

> **Kedua berkas memakai `DROP TABLE IF EXISTS`.** Impor hanya ke database yang
> baru dibuat dan masih kosong. Jangan pernah mengimpor ke database yang sudah
> berisi data, karena tabel lama akan dihapus lebih dulu.

Setelah impor, cek jumlah baris dengan tab **Browse**:

| Tabel | Jumlah baris |
| --- | --- |
| `users` | 6 |
| `pelapor` | 5 |
| `kategori` | 5 |
| `pengaduan` | 10 |
| `tindak_lanjut` | 8 |

Kalau phpMyAdmin menulis "Access denied", ulangi langkah 3 dan pastikan user
sudah ditambahkan ke database dengan **ALL PRIVILEGES**.

### Data contoh tambahan (opsional)

`sistem-pengaduan/database/seed-dummy.sql` menambah 30 pengaduan, 8 pelapor,
2 akun petugas (`petugas3`, `petugas4`), dan 29 tindak lanjut. Berkas ini
hanya berisi `INSERT`, tidak menghapus data yang sudah ada.

Impor file ini **hanya kalau** Anda memang ingin landing page produksi
menampilkan pengaduan contoh. Kalau tidak, lewati langkah ini dan hapus
pengaduan contoh lewat menu Pengaduan seperti tertulis di
[bagian 11](#11-wajib-dikerjakan-sebelum-domain-dipublikasikan).

---

## 5. Menyiapkan paket aplikasi

Yang diunggah ke hosting adalah **isi** folder `sistem-pengaduan/`, bukan
foldernya sendiri dan bukan seluruh repository `FP-PWEB`.

Paketnya disusun oleh skrip, supaya `config/env.php` yang berisi kredensial
production ikut terbawa tanpa pernah masuk Git.

### 5.1 Isi kredensial di berkas lokal

Buat `sistem-pengaduan/config/env.deploy.php` dari salinan
`config/env.deploy.example.php`, lalu isi nilainya dari panel cPanel:

```bash
cp sistem-pengaduan/config/env.deploy.example.php sistem-pengaduan/config/env.deploy.php
```

| Kunci | Nilai | Sumber |
| --- | --- | --- |
| `DB_HOST` | Host MySQL dari cPanel, biasanya `localhost` | cPanel → MySQL Databases → detail database |
| `DB_PORT` | `3306` | Bawaan MySQL, tidak perlu diubah |
| `DB_NAME` | Nama database lengkap di panel | Cpanel → MySQL Databases |
| `DB_USER` | Username database lengkap di panel | cPanel → MySQL Databases |
| `DB_PASS` | Password database | Yang Anda buat di cPanel |
| `BASE_URL` | `''` | Kosong, karena aplikasi berada di root domain |

`config/env.deploy.php` sudah masuk `.gitignore`, jadi isinya tidak akan ikut
ter-commit. Jangan menyalin nilainya ke README, dokumen ini, berkas SQL, atau
kode mana pun.

### 5.2 Susun zip-nya

```bash
php tools/siapkan_zip_deploy.php complaintracker.theicads.com
```

Skrip menulis `dist/complaintracker.theicads.com.zip` dan mencetak jumlah
berkas serta SHA-256-nya. Skrip berhenti dengan pesan galat kalau
`config/env.deploy.php` belum ada, masih punya placeholder `ISI_`, atau
`BASE_URL` tidak kosong.

Yang dikemas: seluruh isi `sistem-pengaduan/` kecuali daftar di bawah, ditambah
`config/env.php` versi produksi yang dibuat dari `config/env.deploy.php`.

| Tidak dikemas | Alasan |
| --- | --- |
| `config/env.php` milik lokal | Digantikan versi produksi di dalam zip |
| `config/env.deploy.php` | Berisi kredensial, tidak boleh ikut paket |
| `config/env.deploy.example.php` | Contoh, tidak dibutuhkan server |
| `database/*.sql` | Skema, bukan berkas yang dijalankan aplikasi |
| `uploads/lampiran/*` selain `.htaccess` | Lampiran pengguna |
| `README.md` di folder aplikasi | Dokumentasi, tidak dibutuhkan server |
| Semua `.gitignore` dan `.gitkeep` | Cuma untuk repository |

Yang **wajib** ikut mengemas: berkas `.htaccess` di root aplikasi, di
`config/`, di `database/`, dan di `uploads/lampiran/`. Skrip sudah memuat
semuanya. Kalau mengemas manual, aktifkan **Settings** → **Show Hidden Files
(dotfiles)** di File Manager cPanel, karena berkas dengan titik awal sering
tidak terlihat.

Folder `dist/` sudah masuk `.gitignore`. Zip yang dihasilkan memuat password
database, jadi jangan dikirim ke mana pun yang publik.

---

## 6. Mengunggah ke document root

| Cara | Langkah |
| --- | --- |
| **File Manager** (panel) | Buka `public_html/complaintracker.theicads.com/`, unggah `dist/complaintracker.theicads.com.zip`, ekstrak di situ, lalu hapus zip-nya |
| **FTP** | Arahkan FileZilla ke `public_html/complaintracker.theicads.com/`, unggah isi zip itu |

Setelah ekstrak, server harus punya susunan seperti ini:

```text
public_html/complaintracker.theicads.com/
├── assets/               # salinan template: css, js, font, gambar, vendor
│   ├── admin/
│   └── front/
├── config/
│   ├── .htaccess          # memblokir akses langsung ke folder ini
│   ├── env.php           # dibuat manual di bagian 7
│   ├── env.example.php
│   ├── helpers.php
│   └── koneksi.php
├── database/
│   └── .htaccess          # memblokir akses langsung ke folder ini
├── layout/
├── modules/
├── uploads/
│   └── lampiran/
│       ├── .htaccess     # memblokir eksekusi PHP
│       └── .gitignore
├── .htaccess             # aturan Apache untuk document root
├── index.php
├── error-403.php
└── error-404.php
```

Perhatikan: tidak ada folder `sistem-pengaduan/` di dalam document root, dan
tidak ada folder `vendor/` terpisah. Pustaka pihak ketiga sudah menyatu di
`assets/admin/vendor/` dan `assets/front/vendor/`.

---

## 7. Memastikan `config/env.php` benar

`config/env.php` di server sudah dibuat otomatis oleh
`tools/siapkan_zip_deploy.php` dan berisi nilai dari `config/env.deploy.php`.
Tidak perlu membuat atau menyuntingnya di panel.

Kalau Anda mengemas manual, barulah berkas ini dibuat di server lewat File
Manager, dengan bentuk berikut:

```php
<?php
/**
 * config/env.php
 * Konfigurasi lokal. Jangan di-commit: sudah masuk .gitignore.
 */
return [
    'DB_HOST' => 'ISI_HOST_MYSQL_DARI_CPANEL',
    'DB_PORT' => 3306,
    'DB_NAME' => 'ISI_NAMA_DATABASE',
    'DB_USER' => 'ISI_AKUN_DATABASE',
    'DB_PASS' => 'ISI_PASSWORD_DATABASE',

    // Kosong karena aplikasi berada di root domain.
    'BASE_URL' => '',
];
```

Zona waktu tidak diatur di sini. `config/koneksi.php` sudah menetapkan
`Asia/Jakarta`.

Pastikan `config/env.php` di server tidak bisa dibaca dari luar. Berkas
`config/.htaccess` menolak akses HTTP ke folder itu, dan `config/env.php` juga
tidak ada di Git. Kalau Anda pernah menuliskan password ke berkas yang dipush
sebelumnya, ganti passwordnya di cPanel lalu perbarui `config/env.deploy.php`
dan susun ulang zip-nya.

---

## 8. Izin folder

| Folder | Izin | Alasan |
| --- | --- | --- |
| `uploads/lampiran/` | 755, naikkan ke 775 bila gagal menulis | PHP menyimpan lampiran pengguna di sini |
| Folder lain | 755 | Hanya dibaca |

Di File Manager, klik kanan folder → **Change Permissions**. Kalau PHP gagal
menulis lampiran, naikkan `uploads/lampiran/` ke 775. Jangan pernah memakai 777.

---

## 9. Pengaturan PHP di panel

Di cPanel, **Software** → **MultiPHP Manager** untuk versi PHP, dan
**Software** → **PHP Selector** atau **Extensions** untuk ekstensi.

| Pengaturan | Nilai | Kenapa |
| --- | --- | --- |
| Versi PHP | 8.0 atau lebih baru | Aplikasi memakai ekspresi `match` di `modules/pengaduan/detail.php` |
| `mysqli` | aktif | Koneksi basis data |
| `fileinfo` | aktif | Pemeriksaan tipe MIME lampiran |
| `mbstring` | aktif | Validasi panjang teks multibahasa |
| `upload_max_filesize` | `8M` | Bawaan cPanel bisa lebih kecil dari 5 MB, sedangkan aplikasi menerima lampiran sampai 5 MB |
| `post_max_size` | `10M` | Harus lebih besar daripada `upload_max_filesize` |
| `display_errors` | `Off` | Galat PHP tidak boleh tampil sebagai dump kode ke pengunjung |
| `log_errors` | `On` | Galat PHP ditulis ke `error_log` supaya bisa dibaca di langkah 14 |

Cek hasilnya dengan `phpinfo.php`: buat berkas bernama `phpinfo.php` berisi
`<?php phpinfo(); ?>` di folder web, buka di peramban, periksa nilainya, lalu
**hapus berkasnya** setelah selesai.

---

## 10. Menguji setelah deploy

| Yang diuji | Cara | Hasil yang diharapkan |
| --- | --- | --- |
| Landing page | Buka `https://complaintracker.theicads.com/` | Hero, kartu "Total pengaduan" berisi angka, form cek status |
| Koneksi basis data | Buka landing page | Tidak muncul pesan "Database tidak tersedia" |
| Login admin | `/modules/auth/login.php`, masuk sebagai `admin` / `Admin#2026` | Dashboard tampil, kartu statistik terisi |
| Login petugas | Masuk sebagai `petugas1` / `Petugas#2026` | Menu sidebar berbeda dari admin |
| Login pelapor | Masuk sebagai `pelapor1` / `Pelapor#2026` | Hanya menu pengaduan sendiri |
| Daftar pengaduan | `/modules/pengaduan/index.php` | Tabel pengaduan, filter, pagination |
| Tindak lanjut | `/modules/tindak-lanjut/simpan.php` | Tanggapan tersimpan, status berubah |
| Cek status publik | `/modules/publik/cek-status.php` dengan `CT-2026-0001` dan `081234567890` | Rincian tiket tampil |
| Unggah lampiran | Buat pengaduan dengan berkas PNG | Berkas tersimpan, tampil di detail pengaduan |
| Halaman 404 | Buka `/halaman-yang-tidak-ada` | Halaman 404 penuh, tanpa galat PHP |
| Halaman 403 | Petitugas membuka `/modules/users/index.php` | Halaman akses ditolak |
| Berkas SQL | Taruh sementara `database/uji.sql` di server, lalu buka `/database/uji.sql` | Ditolak, tidak terunduh. Hapus berkasnya setelah tes |
| Berkas konfigurasi | Buka `/config/env.php` di peramban | Ditolak, tidak terunduh |

Nomor HP pada pengujian cek status diambil dari tabel `pelapor` (`081234567890`
untuk `Budi Santoso`). Kode dan nomor HP harus berpasangan, nomor yang salah
hanya menghasilkan pesan "Data tidak ditemukan".

---

## 11. Wajib dikerjakan sebelum domain dipublikasikan

- [ ] **Ganti password semua akun demo.** Password awal ada di
      [README](../README.md#4-akun-demo) dan sudah diketahui luas. Minimal
      `admin`, `petugas1`, dan `petugas2`. Kalau data contoh tambahan
      diimpor, `petugas3` dan `petugas4` ikut diganti. Akun `pelapor1` sampai
      `pelapor3` bisa dihapus lewat menu Pengguna; data pelapor tetap ada
      karena kolom `id_user` di tabel `pelapor` jadi kosong, tidak hilang.
- [ ] **Hapus pengaduan contoh** kalau tidak mau terlihat oleh pengunjung,
      lewat menu Pengaduan. Menghapus pengaduan juga menghapus riwayat tindak
      lanjut dan berkas lampirannya.
- [ ] **Ganti password database** di panel hosting. Password lama sempat
      dibagikan lewat percakapan, jadi anggap sudah bocor. Setelah diganti,
      perbarui `DB_PASS` di `config/env.deploy.php` lalu susun ulang zip-nya.
- [ ] **Pastikan `display_errors` Off** di pengaturan PHP domain. Kalau masih
      On, kesalahan PHP tampil sebagai dump kode.
- [ ] **Periksa `uploads/lampiran/.htaccess` masih ada** di server. Berkas ini
      yang mencegah lampiran berekstensi PHP dijalankan sebagai skrip.
- [ ] **Cek `config/.htaccess` dan `database/.htaccess` ada** di server,
      supaya `config/env.php` dan berkas SQL tidak bisa diunduh.
- [ ] **Cek `.htaccess` di root document ada.** Tanpa berkas ini, halaman 404
      dan 403 bawaan Apache yang muncul, bukan halaman ComplainTrack.

---

## 12. Pemeliharaan

| Kegiatan | Cara |
| --- | --- |
| Backup basis data | phpMyAdmin → pilih database → tab **Export** → unduh `.sql` |
| Backup berkas aplikasi | Unduh `public_html/complaintracker.theicads.com/` sebagai zip |
| Pembaruan aplikasi | Unggah ulang berkas yang berubah, **jangan** timpa `config/env.php` |
| Membersihkan lampiran lama | Hapus berkas di `uploads/lampiran/` yang sudah tidak dirujuk pengaduan |

Backup basis data mengandung hash password dan data pelapor. Simpan di tempat
tertutup, jangan di repository publik.

---

## 13. Pemecahan masalah

| Gejala | Penyebab dan solusi |
| --- | --- |
| "Database tidak tersedia" | `config/env.php` salah, atau database belum diimpor. Cek juga `DB_HOST` dari cPanel dan ekstensi `mysqli` |
| Skrip berhenti dengan "masih ada placeholder" | `config/env.deploy.php` belum diisi lengkap, atau masih menyalin nilai `ISI_` dari berkas contoh |
| Halaman kosong | Baca `error_log` di folder web atau cPanel → **Metrics** → **Errors**. `display_errors` harus Off di produksi |
| Tautan atau aset 404 | `BASE_URL` tidak kosong. Di domain ini nilainya harus `''` |
| "Sesi formulir sudah kedaluwarsa" (419) | Token CSRF kedaluwarsa. Muat ulang halaman lalu ulangi |
| Grafik dashboard kosong | Chart.js diambil dari CDN. Halaman tetap berfungsi, grafik butuh koneksi internet |
| Unggahan ditolak | Format JPG, JPEG, PNG, atau PDF, maksimal 5 MB. Pesan "Ukuran file lampiran maksimal 5 MB" juga muncul bila `upload_max_filesize` panel masih di bawah 5M |
| Lampiran tidak bisa ditulis | Izin `uploads/lampiran/` belum 755 atau 775 |
| Tampilan kacau, gaya hilang | `assets/` tidak lengkap terunggah, atau `BASE_URL` tidak kosong sehingga path aset bergeser |
| Import SQL berhenti di baris pertama | Berkas salah pilih. Pakai `complaintrack-hosting.sql`, bukan `complaintrack.sql` |
| Halaman 404 tampil dalam bahasa Inggris | `ErrorDocument 404 /error-404.php` hilang dari `.htaccess` root |
| Cookie sesi tidak disimpan | HTTPS belum aktif, sehingga cookie `secure` tidak ikut terkirim |
