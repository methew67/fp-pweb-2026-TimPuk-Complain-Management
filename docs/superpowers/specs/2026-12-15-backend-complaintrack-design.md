# Desain: Backend ComplainTrack (server-side PHP native)

Tanggal: 2026-12-15
Status: menunggu persetujuan

## 1. Situasi sekarang

Repo `FP-PWEB` berisi dua hal:

- `template/admin` + `template/front` — template statis tdesk (sudah jadi, milik Anggota 1).
- `sistem-pengaduan/` — aplikasi PHP native yang jadi sasaran: layout, CSS, JS, dan halaman
  modul sudah ada, tetapi belum ada server-side yang menyambungkannya.

Yang sudah ada dan tidak boleh ditulis ulang: `layout/*`, `assets/*`, dan halaman modul
`pengaduan/*`, `tindak-lanjut/*`, `publik/cek-status.php` (sudah pakai query dan prepared
statement, gaya kode yang dipakai sebagai acuan).

Yang belum ada:

| Bagian | Status |
| --- | --- |
| `config/koneksi.php`, `config/helpers.php`, `config/env.php` | Kosong (hanya `.gitkeep`) |
| `database/complaintrack.sql` | Kosong (hanya `.gitkeep`) |
| `uploads/lampiran/` | Tidak ada |
| `modules/auth/login.php`, `register.php` | Working tree berisi sisa kode proyek lain ("PPDB Online SMK Nusantara"): include ke `../includes/header.php` yang tidak ada, kolom `nama`/`status`, fungsi `getDB()`, `verifyCsrf()`, `flashSet()`, `isLoggedIn()` yang bocor ke luar blok PHP |
| `modules/auth/logout.php` | Tidak ada (sidebar menautkannya) |
| `modules/kategori/*`, `pelapor/*`, `users/*`, `profil/*`, `dashboard/*` | UI saja; blok query ditandai `// ===== [Anggota 3] =====` |
| `modules/kategori/hapus.php`, `pelapor/hapus.php`, `users/hapus.php` | Tidak ada (UI menautkan modal hapus ke sana) |
| `index.php` (landing) | `require` koneksi masih dikomentari |
| `layout/header.php` | Masih ada fallback `?role=` untuk pratinjau, ditandai `TODO-HAPUS` |

`modules/auth/login.php` dan `register.php` **sudah dimodifikasi di working tree** (belum
di-commit) oleh sisipan kode PPDB di atas commit `d48ea35`. Versi di `HEAD`干净 dan berisi
hanya markup; implementasi baru dibangun dari markup itu, bukan menimpa hasil kerja orang lain.

## 2. Tujuan

Membuat `sistem-pengaduan/` benar-benar jalan di atas template tdesk: login, dashboard dengan
grafik nyata, CRUD pengaduan beserta lampiran, tindak lanjut, cek status publik, dan modul
data master — sesuai PRD `docs/PRD.md`.

## 3. Keputusan desain

1. **Native PHP + MySQLi, tanpa framework.** PRD bagian 9.1 sudah ditetapkan; tidak menambah
   dependency baru.
2. **Gaya kode modul `pengaduan/` jadi acuan**: `$conn` (mysqli), prepared statement dengan
   `bind_param`, session `$_SESSION['user']`, helper `set_flash()` / `verifikasi_csrf()` /
   `csrf_field()` / `wajib_login()` / `wajib_role()`.
3. **Satu helper pusat, tanpa abstraksi baru.** `config/helpers.php` hanya berisi fungsi yang
   sudah dipanggil modul lain. Tidak ada kelas, ORM, atau service layer.
4. **`config/helpers.php` tanpa database** (BASE_URL, session, seluruh helper);
   **`config/koneksi.php`** membuat koneksi `$conn`. Landing page butuh DB juga, jadi tetap
   memuat keduanya; bila koneksi gagal, halaman publik menampilkan pesan server yang rapi
   alih-alih PHP fatal.
5. **Config lewat `config/env.php`** (`env.example.php` di-commit, `env.php` di-`.gitignore`).
   `BASE_URL` default `''` agar aplikasi jalan baik di root hosting maupun di subfolder
   (`php -S localhost:8080 -t sistem-pengaduan` menyajikan aplikasi di root).
6. **One-file-per-halaman, self-posting** (PRD 9.3): tiap file memproses POST-nya sendiri lalu
   `header('Location: ...')`. Hapus selalu lewat `hapus.php` yang hanya menerima POST.
7. **Upload lampiran** di `uploads/lampiran/`, nama file acak (`bin2hex(random_bytes(16))`),
   validasi MIME + ekstensi + 5 MB (BR-10).
8. **Template tdesk adalah acuan tampilan.** Lihat §4a.

## 4a. Aturan kesetiaan template

`template/admin` dan `template/front` adalah sumber kebenaran tampilan. Aturan yang berlaku
untuk semua pekerjaan pada dokumen ini:

- Markup yang ditambahkan **diambil dari `template/`** — kelas dan struktur CSS yang sudah
  ada. Tidak membuat kelas baru, tidak menambah file CSS/JS baru, tidak mengubah
  `assets/*`.
- Kalau sebuah halaman belum ada di aplikasi, HTML-nya disalin dari halaman template yang
  paling mirip lalu diterjemahkan ke Bahasa Indonesia dan diisi data PHP.
- Halaman modul yang mark-upnya sudah dikerjakan Anggota 1 (`layout/*`, `modules/*`) tidak
  disentuh mark-upnya; pekerjaan saya hanya mengisi data dan logika.

Pemetaan sumber template untuk pekerjaan yang menambah halaman atau menambah markup:

| Kebutuhan | Sumber template | Bentuk di aplikasi |
| --- | --- | --- |
| Strip statistik di landing | `template/front/index.html` — bagian `topics-section` / `topic-grid` / `topic-card` (pola yang sama dengan section ALUR di `index.php`) | Section baru di `index.php` dengan 4 kartu: Total, Menunggu, Diproses, Selesai; tiap kartu tertaut ke daftar pengaduan dengan filter status |
| Halaman 403 | `template/admin/error-403.html` | `error-403.php` — halaman mandiri (`error-layout`, `error-art--403`, `error-copy`, `error-footer`), teks Bahasa Indonesia, branding ComplainTrack |
| Halaman 404 | `template/admin/error-404.html` | `error-404.php` — pola sama dengan `error-art--404` |
| Daftar/form kategori | `template/admin/tables.html`, `admin/forms.html` | Mark-up sudah ada di `modules/kategori/*`; saya hanya mengisi data |
| Daftar/form pelapor | `template/admin/customers.html`, `admin/forms.html` | Mark-up sudah ada di `modules/pelapor/*` |
| Daftar/form pengguna | `template/admin/team.html`, `admin/tables.html` | Mark-up sudah ada di `modules/users/*` |
| Dashboard | `template/admin/index.html` (`metric-strip`, panel grafik) | Mark-up sudah ada di `modules/dashboard/index.php` |
| Form profil | `template/front/profile.html`, `admin/forms.html` | Mark-up sudah ada di `modules/profil/index.php` |
| Login / registrasi | `template/admin/login.html`, `admin/signup.html` | Mark-up sudah ada di `modules/auth/*` |
| Konfirmasi hapus | `template/admin` (modal Bootstrap) | `layout/modal_hapus.php` — sudah ada; `hapus.php` hanya endpoint POST, tidak menambah halaman |

## 4. Skema database

Dokumen "Desain Tabel" asli tidak ada di repo, jadi skema di bawah adalah rekonstruksi dari
query yang sudah dipakai modul `pengaduan/*` dan `tindak-lanjut/*`, ditambah PRD §10.
Disetujui oleh pemilik proyek sebagai acuan.

```
users          id_user PK AI, username UNIQUE, nama_lengkap, email UNIQUE,
               password, role ENUM('admin','petugas','pelapor') DEFAULT 'pelapor',
               created_at
pelapor        id_pelapor PK AI, id_user UNIQUE NULL FK→users ON DELETE SET NULL,
               nama_pelapor, no_identitas UNIQUE NULL, email NULL, no_hp, alamat NULL,
               created_at
kategori       id_kategori PK AI, nama_kategori UNIQUE, deskripsi, created_at
pengaduan      id_pengaduan PK AI, kode_pengaduan UNIQUE, id_pelapor FK→pelapor RESTRICT,
               id_kategori FK→kategori RESTRICT, jenis_laporan ENUM('Pengaduan','Aspirasi'),
               judul_pengaduan, isi_pengaduan, lokasi, tanggal_pengaduan DATE,
               lampiran, prioritas ENUM('Rendah','Sedang','Tinggi'),
               status ENUM('Menunggu','Diproses','Selesai') DEFAULT 'Menunggu',
               created_at, updated_at
tindak_lanjut id_tindak_lanjut PK AI, id_pengaduan FK→pengaduan CASCADE,
               id_user FK→users RESTRICT, tanggapan TEXT,
               status_progress ENUM('Menunggu','Diproses','Selesai'),
               tanggal_tindak_lanjut DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
```

Catatan kolom:

- `users.status` tidak ada — PRD tidak meminta penonaktifan akun.
- `pelapor.no_identitas` UNIQUE, boleh NULL. Nilai kosong dari form disimpan sebagai NULL
  (MariaDB mengizinkan banyak NULL pada kolom UNIQUE).
- `pelapor.email` tidak UNIQUE: pelapor yang dicatat admin boleh tanpa email atau berbagi
  alamat. Unikterness email dijaga di tabel `users` (FR-AUTH-02).
- `tindak_lanjut.tanggal_tindak_lanjut` punya DEFAULT CURRENT_TIMESTAMP karena
  `modules/tindak-lanjut/simpan.php` tidak mengirim kolom ini.

Seed (`database/complaintrack.sql`, PRD 10.3): 6 users (1 admin, 2 petugas, 3 pelapor),
5 pelapor (3 terikat akun), 5 kategori (Fasilitas, Pelayanan, Akademik, Keamanan, Teknologi
Informasi), 10 pengaduan bernomor `CT-2026-0001`…`CT-2026-0010` dengan tanggal tersebar di
Jul–Des 2026, 6 tindak lanjut yang mengikuti status tiap pengaduan. Password akun demo
di-hash `PASSWORD_BCRYPT`: `admin/Admin#2026`, `petugas1/Petugas#2026`,
`petugas2/Petugas#2026`, `pelapor1/Pelapor#2026`, `pelapor2/Pelapor#2026`,
`pelapor3/Pelapor#2026`.

## 5. Kontrak helper (`config/helpers.php`)

| Fungsi | Perilaku |
| --- | --- |
| `e($teks)` | `htmlspecialchars` |
| `tanggal_indo($tanggal)` | `2026-12-10 08:30` → `10 Des 2026` |
| `wajib_login()` | Belum login → redirect ke `modules/auth/login.php`. Sekalian memeriksa idle timeout 30 menit |
| `wajib_role([...])` | Role tidak diizinkan → `http_response_code(403)` + `error-403.php` |
| `csrf_token()` / `csrf_field()` | Satu token stabil per session, dirotasi saat login/logout |
| `verifikasi_csrf()` | Token POST tidak cocok → HTTP 419 + exit |
| `set_flash($tipe, $pesan)` | Simpan satu pesan di session untuk request berikutnya |
| `render_flash()` | Cetak flash sebagai alert Bootstrap (pesan dicetak apa adanya karena isi flash berasal dari kode sendiri, mis. `<strong>`), lalu hapus dari session |
| `redirect($url)` | `header('Location: ...'); exit;` |
| `transisi_status_valid($dari, $ke)` |Menegui BR-02/BR-04; dipakai `modules/tindak-lanjut/simpan.php` |
| `statistik_pengaduan($id_pelapor = null)` | Hitung total per status; dipakai dashboard dan landing |

`render_flash()` dipanggil modul dengan `function_exists()` guard, jadi aman di halaman publik.

`e()` dan `tanggal_indo()` dideklarasikan dengan `function_exists()` guard: tiga layout
(`header.php`, `auth_header.php`, `publik_header.php`) sudah mendefinisikannya sendiri.

Session:

- `session_start()` di awal `config/helpers.php` dengan cookie `httponly` dan `samesite=Lax`
  (PRD §12).
- Isi login: `$_SESSION['user'] = ['id_user', 'username', 'nama_lengkap', 'role']`.
- Idle timeout 30 menit (FR-AUTH-05): `wajib_login()` membandingkan `$_SESSION['last_activity']`;
  selisih > 1800 detik → session diakhiri, flash "sesi berakhir", redirect ke login.

`config/koneksi.php` mendefinisikan `BASE_URL` (dari `env.php`), timezone `Asia/Jakarta`,
dan koneksi mysqli `$conn` (charset `utf8mb4`, `MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT`).

## 6. Pekerjaan per berkas

**Baru**

- `config/env.example.php`, `config/env.php` (lokal), `config/koneksi.php`, `config/helpers.php`
- `database/complaintrack.sql` (skema + seed)
- `uploads/lampiran/.htaccess` (blokir eksekusi PHP), `uploads/lampiran/.gitignore`
- `modules/auth/logout.php`
- `modules/kategori/hapus.php`, `modules/pelapor/hapus.php`, `modules/users/hapus.php`
- `sistem-pengaduan/.gitignore` (keluarkan `config/env.php` dan isi `uploads/lampiran/`)
- `README.md` di root repo dan `sistem-pengaduan/README.md` (cara jalankan, akun demo)

**Diubah**

- `modules/auth/login.php`, `register.php` — dibangun ulang dari versi `HEAD`: buang sisa kode
  PPDB, pakai helper & skema baru. Login memakai **username** (FR-AUTH-01), registrasi membuat
  `users` + `pelapor` dalam satu transaksi dengan role `pelapor`.
- `modules/kategori/{index,tambah,edit}.php` — query & simpan (admin: tambah/ubah/hapus;
  petugas: lihat saja)
- `modules/pelapor/{index,tambah,edit}.php` — query & simpan (hanya admin)
- `modules/users/{index,tambah,edit}.php` — query & simpan (hanya admin; hanya role
  `admin`/`petugas` yang tampil dan bisa diubah)
- `modules/profil/index.php` — dua form: ubah data diri (termasuk `no_hp` untuk pelapor),
  ganti password; `$_SESSION['user']['nama_lengkap']` diperbarui agar sidebar ikut berubah
- `modules/dashboard/index.php` — statistik, grafik per kategori, grafik 6 bulan terakhir,
  5 pengaduan terbaru (dibatasi ke data pelapor sendiri bila role `pelapor`)
- `index.php` — landing: strip statistik ringkas (total/menunggu/diproses/selesai) memakai pola
  `topic-grid`/`topic-card` dari `template/front/index.html` + redirect ke dashboard bila sudah
  login. `config/koneksi.php` dimuat sebelum `layout/publik_header.php` supaya `BASE_URL`
  terdefinisi.
- `error-403.php`, `error-404.php` — diubah menjadi halaman mandiri yang mengikuti
  `template/admin/error-403.html` dan `error-404.html` (kelas `error-layout`, `error-art`,
  `error-copy`, `error-footer`), bukan lagi panel `empty-state` di dalam layout panel.
- `layout/header.php` — hapus fallback `?role=` (login sudah berfungsi)

Tidak diubah: `layout/*` lain, `assets/*`, `modules/pengaduan/*`, `modules/tindak-lanjut/*`,
`modules/publik/*`, `template/*`.

### Kontrak variabel yang harus dipenuhi

| Modul | Isi `$nilai` | Field POST untuk hapus | Sumber galat |
| --- | --- | --- | --- |
| kategori | `id_kategori, nama_kategori, deskripsi` | `id_kategori` | `$error` (string) |
| pelapor | `id_pelapor, no_identitas, nama_pelapor, email, no_hp, alamat` | `id_pelapor` | `$error` (string) |
| users | `id_user, nama_lengkap, username, email, role` | `id_user` | `$error` (string) |

`_form.php` milik ketiga modul membaca `$error` sebagai string dan mengescape-nya — bukan
`$errors[]` seperti di `modules/pengaduan/tambah.php`. `edit.php` membaca ID dari `$_POST`
(field tersembunyi) dengan `$_GET['id']` sebagai cadangan. `$boleh_ubah`, `$hapus_url`, dan
`$hapus_field` di `index.php` tetap memakai nama yang sudah dipakai `layout/modal_hapus.php`.

## 7. Aturan bisnis yang dijaga

- BR-01..BR-05: status hanya `Menunggu → Diproses → Selesai`, tidak mundur, hanya berubah lewat
  tindak lanjut, `Selesai` final (server menolak edit/hapus/tindak lanjut baru).
- BR-07: kode `CT-TAHUN-NNNN`, urut per tahun, dibuat dalam transaksi.
- BR-08: hapus ditolak bila data terkait. Pengecekan diulang di server pada `hapus.php`
  (tombol yang dinonaktifkan di UI hanya tampilan): kategori dipakai pengaduan, pelapor punya
  pengaduan, user pernah menanggapi, admin tidak bisa menghapus akun sendiri.
- BR-09: hapus pengaduan menghapus riwayat tindak lanjut (CASCADE) dan file lampiran.
- BR-11: registrasi publik selalu menghasilkan role `pelapor`; akun petugas/admin hanya dibuat
  dari modul `users`. Admin juga tidak boleh menurunkan peran akunnya sendiri.
- IDOR: pelapor hanya melihat/mengubah pengaduannya sendiri (dicek lewat `pelapor.id_user`).

## 8. Keamanan

- Prepared statement untuk semua query berinput; output lewat `e()`.
- CSRF token pada setiap POST (termasuk form publik cek status).
- `password_hash()` / `password_verify()`, minimal 8 karakter, tidak pernah menyimpan password mentah.
- `session_regenerate_id(true)` setelah login; `session_destroy()` saat logout; cookie session
  `httponly` + `samesite=Lax`; idle timeout 30 menit.
- Upload: cek MIME lewat `finfo`, cek ekstensi, batas 5 MB, nama file acak, folder upload
  tidak dapat mengeksekusi PHP.
- Query hapus selalu memakai `WHERE id = ?` dan pengecekan kepemilikan di PHP.

## 9. Verifikasi

1. `php -l` untuk setiap berkas PHP yang diubah.
2. Buat database `complaintrack` di MariaDB lokal (XAMPP, `root` tanpa password) lalu import
   `database/complaintrack.sql`.
3. Jalankan `php -S localhost:8080 -t sistem-pengaduan`, lalu cek dengan HTTP: landing, cek
   status, login tiap role, dashboard, CRUD pengaduan + upload, tindak lanjut, modul data master.
4. Cek yang paling rawan: IDOR pelapor, penolakan hapus data terkait, transisi status.
5. Periksa halaman di 360 px / 768 px / 1366 px.
6. Grafik dashboard memakai Chart.js dari CDN; tanpa internet, panel grafik kosong tetapi
   halaman tetap berfungsi.
7. Kontrol "folder upload tidak bisa mengeksekusi PHP" diuji di Apache/XAMPP — `php -S`
   mengabaikan `.htaccess`.

## 10. Di luar lingkup

- REST API JSON.
- Notifikasi email/WhatsApp.
- Multi-bahasa (UI tetap Bahasa Indonesia).
- Migrasi framework atau perubahan template.
- FR-PLP-03 (halaman detail pelapor) — prioritas C, sudah diputuskan dilewati.

## 11. Keputusan yang sudah dikonfirmasi

- Backend = server-side PHP native, bukan REST API terpisah.
- Database lokal `complaintrack` dibuat dan diisi seed demo di MariaDB XAMPP.
- Data dummy + akun demo disertakan, didokumentasikan di README.
- Skema tabel memakai rekonstruksi di §4 (dokumen "Desain Tabel" asli tidak ada di repo).
- Landing page memakai strip statistik ringkas (landing jadi membutuhkan MySQL).
- README root repo ikut diisi.
- Sesi idle 30 menit (FR-AUTH-05) diimplementasikan.
- `pelapor.no_identitas` unik dan boleh NULL; `pelapor.email` tidak unik.
