#!/usr/bin/env bash
# Uji fungsional end-to-end ComplainTrack.
BASE="http://127.0.0.1:8080"
TMP="history/test"
MYSQL="/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e"
mkdir -p "$TMP"

pass=0; fail=0
ok()  { echo "PASS | $1"; pass=$((pass+1)); }
bad() { echo "FAIL | $1"; fail=$((fail+1)); }
cek() { if [ "$2" = "$3" ]; then ok "$1"; else bad "$1 (harus '$2', dapat '$3')"; fi; }

csrf() { grep -o 'name="csrf_token" value="[^"]*"' "$1" | head -1 | sed 's/.*value="//; s/"//'; }
q()    { $MYSQL "$1" 2>/dev/null; }
token_from() { csrf /dev/stdin; }

# Pembersihan data uji: hanya data yang dicatat skrip ini yang dihapus.
source "$(dirname "$0")/bersihkan.sh"
rm -f "$REPO/history/test/.uji_ids"

# PNG 1x1 valid
printf '\x89PNG\r\n\x1a\n' > "$TMP/tiny.png"
php -r '$im=imagecreatetruecolor(2,2); imagepng($im, $argv[1]);' "$TMP/tiny.png" 2>/dev/null \
  || php -r 'file_put_contents($argv[1], base64_decode("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=="));' "$TMP/tiny.png"
printf '<?php echo "hai"; ?>' > "$TMP/evil.php"
printf 'file teks biasa' > "$TMP/teks.txt"

echo "=== A. REGISTRASI PELAPOR BARU ==="
U="ujiuser$$"
J="$TMP/c_baru.txt"; rm -f "$J"
curl -s -c "$J" "$BASE/modules/auth/register.php" -o "$TMP/reg.html"
T=$(csrf "$TMP/reg.html")
curl -s -b "$J" -c "$J" -o /dev/null -w "" -X POST \
  -d "csrf_token=$T" -d "nama_lengkap=Uji Coba Register" -d "username=$U" \
  -d "email=$U@example.test" -d "no_hp=081234567890" \
  -d "password=UjiPass#2026" -d "konfirmasi_password=UjiPass#2026" \
  "$BASE/modules/auth/register.php"
ROL=$(q "SELECT role FROM users WHERE username='$U'")
cek "registrasi membuat user dengan role pelapor" "pelapor" "$ROL"
NP=$(q "SELECT COUNT(*) FROM pelapor pl JOIN users u ON pl.id_user=u.id_user WHERE u.username='$U'")
cek "registrasi membuat 1 baris pelapor" "1" "$NP"
# Catat data uji agar bisa dibersihkan kembali setelah pengujian.
IDU_UJI=$(q "SELECT id_user FROM users WHERE username='$U'")
IDP_UJI=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=$IDU_UJI")
catat pengguna "$IDU_UJI"
catat pelapor "$IDP_UJI"

echo
echo "=== B. REGISTRASI DITOLAK (username bentrok / email bentrok / password pendek) ==="
J2="$TMP/c_reg2.txt"; rm -f "$J2"
curl -s -c "$J2" "$BASE/modules/auth/register.php" -o "$TMP/reg2.html"
T2=$(csrf "$TMP/reg2.html")
r=$(curl -s -b "$J2" -X POST -d "csrf_token=$T2" -d "nama_lengkap=Uji Lagi" -d "username=admin" \
  -d "email=baru@example.test" -d "no_hp=081234567890" \
  -d "password=UjiPass#2026" -d "konfirmasi_password=UjiPass#2026" "$BASE/modules/auth/register.php" \
  | grep -c 'sudah dipakai')
if [ "$r" -ge 1 ]; then ok "username yang sudah dipakai ditolak"; else bad "username bentrok tidak ditolak"; fi
r=$(curl -s -b "$J2" -X POST -d "csrf_token=$T2" -d "nama_lengkap=Uji Lagi" -d "username=baruunikal" \
  -d "email=baru@example.test" -d "no_hp=081234567890" \
  -d "password=pendek" -d "konfirmasi_password=pendek" "$BASE/modules/auth/register.php" | grep -c 'minimal 8 karakter')
if [ "$r" -ge 1 ]; then ok "password < 8 karakter ditolak"; else bad "password pendek tidak ditolak"; fi
r=$(curl -s -b "$J2" -X POST -d "csrf_token=$T2" -d "nama_lengkap=Uji Lagi" -d "username=baruunikal" \
  -d "email=baru@example.test" -d "no_hp=081234567890" \
  -d "password=UjiPass#2026" -d "konfirmasi_password=BedaPass#2026" "$BASE/modules/auth/register.php" | grep -c 'tidak cocok')
if [ "$r" -ge 1 ]; then ok "konfirmasi password tidak cocok ditolak"; else bad "konfirmasi tidak cocok tidak ditolak"; fi

echo
echo "=== C. LOGIN PENGGUNA BARU + BUAT PENGADUAN DENGAN UPLOAD ==="
J="$TMP/c_baru.txt"
curl -s -b "$J" -c "$J" -o /dev/null "$BASE/modules/auth/login.php"  # ambil token baru
curl -s -b "$J" -c "$J" "$BASE/modules/auth/login.php" -o "$TMP/login_baru.html"
T=$(csrf "$TMP/login_baru.html")
curl -s -b "$J" -c "$J" -o /dev/null -X POST -d "csrf_token=$T" -d "username=$U" \
  -d "password=UjiPass#2026" "$BASE/modules/auth/login.php"
cek "login pengguna baru" 200 "$(curl -s -b "$J" -o /dev/null -w '%{http_code}' "$BASE/modules/dashboard/index.php")"

curl -s -b "$J" -c "$J" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tambah.html"
T=$(csrf "$TMP/tambah.html")
IDKAT=$(q "SELECT id_kategori FROM kategori LIMIT 1")
curl -s -b "$J" -c "$J" -o /dev/null -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
  -F "judul_pengaduan=Air Minum Kering di Lantai Tiga" \
  -F "isi_pengaduan=Uji otomatis: air minum di lantai tiga tidak tersedia sejak pagi hari." \
  -F "lokasi=Gedung Teknik Lantai 3" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  -F "lampiran=@$TMP/tiny.png;type=image/png" \
  "$BASE/modules/pengaduan/tambah.php"
KODE=$(q "SELECT kode_pengaduan FROM pengaduan WHERE judul_pengaduan='Air Minum Kering di Lantai Tiga' LIMIT 1")
if [ -n "$KODE" ]; then ok "pengaduan tersimpan dengan kode $KODE"; else bad "pengaduan tidak tersimpan"; fi
if echo "$KODE" | grep -Eq '^CT-[0-9]{4}-[0-9]{4}$'; then ok "format kode pengaduan CT-TAHUN-NNNN"; else bad "format kode salah: $KODE"; fi
STATUS=$(q "SELECT status FROM pengaduan WHERE kode_pengaduan='$KODE'")
LAMP=$(q "SELECT lampiran FROM pengaduan WHERE kode_pengaduan='$KODE'")
if [ -f "sistem-pengaduan/uploads/lampiran/$LAMP" ]; then ok "file lampiran tersimpan di uploads/lampiran"; else bad "file lampiran tidak ada ($LAMP)"; fi
IDPG=$(q "SELECT id_pengaduan FROM pengaduan WHERE kode_pengaduan='$KODE'")
catat pengaduan "$IDPG"

echo
echo "=== D. UPLOAD TIDAK VALID DITOLAK ==="
curl -s -b "$J" -c "$J" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tambah2.html"
T=$(csrf "$TMP/tambah2.html")
before=$(q "SELECT COUNT(*) FROM pengaduan")
curl -s -b "$J" -c "$J" -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
  -F "judul_pengaduan=Upload File PHP Palsu" \
  -F "isi_pengaduan=Uji otomatis: mencoba mengunggah berkas PHP ke server." \
  -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  -F "lampiran=@$TMP/evil.php;type=application/x-php" \
  "$BASE/modules/pengaduan/tambah.php" > /dev/null
after=$(q "SELECT COUNT(*) FROM pengaduan")
cek "upload .php ditolak (jumlah baris tidak bertambah)" "$before" "$after"
curl -s -b "$J" -c "$J" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tambah3.html"
T=$(csrf "$TMP/tambah3.html")
curl -s -b "$J" -c "$J" -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
  -F "judul_pengaduan=Upload File Teks Biasa" \
  -F "isi_pengaduan=Uji otomatis: mencoba mengunggah berkas teks biasa." \
  -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  -F "lampiran=@$TMP/teks.txt;type=text/plain" \
  "$BASE/modules/pengaduan/tambah.php" > /dev/null
after2=$(q "SELECT COUNT(*) FROM pengaduan")
cek "upload .txt ditolak (jumlah baris tidak bertambah)" "$before" "$after2"

echo
echo "=== E. TINDAK LANJUT PETUGAS ==="
JT="$TMP/c_petugas.txt"
curl -s -b "$JT" "$BASE/modules/pengaduan/index.php" -o "$TMP/pl.html"
TP=$(csrf "$TMP/pl.html")
curl -s -b "$JT" -c "$JT" -o /dev/null -X POST -d "csrf_token=$TP" -d "id_pengaduan=$IDPG" \
  -d "status_progress=Diproses" -d "tanggapan=Tim sudah menerima laporan dan mulai pemeriksaan." \
  "$BASE/modules/tindak-lanjut/simpan.php"
ST=$(q "SELECT status FROM pengaduan WHERE id_pengaduan=$IDPG")
cek "status berubah menjadi Diproses setelah tindak lanjut" "Diproses" "$ST"
NTL=$(q "SELECT COUNT(*) FROM tindak_lanjut WHERE id_pengaduan=$IDPG")
cek "riwayat tindak lanjut tersimpan" "1" "$NTL"

echo "  -- pelapor tidak boleh ubah pengaduan yang sudah Diproses --"
curl -s -b "$J" "$BASE/modules/pengaduan/index.php" -o "$TMP/plp.html"
TP2=$(csrf "$TMP/plp.html")
code=$(curl -s -b "$J" -o /dev/null -w "%{http_code}" -X POST -d "csrf_token=$TP2" \
  -d "id_kategori=$IDKAT" -d "jenis_laporan=Pengaduan" -d "judul_pengaduan=Usah Ubah" \
  -d "isi_pengaduan=Usah mengubah pengaduan yang sudah diproses oleh petugas." \
  -d "tanggal_pengaduan=2026-12-15" -d "prioritas=Sedang" \
  "$BASE/modules/pengaduan/edit.php?id=$IDPG")
cek "edit pengaduan Diproses oleh pelapor ditolak" 302 "$code"
JU=$(q "SELECT judul_pengaduan FROM pengaduan WHERE id_pengaduan=$IDPG")
cek "judul pengaduan tidak berubah" "Air Minum Kering di Lantai Tiga" "$JU"

echo "  -- petugas menyelesaikan pengaduan --"
curl -s -b "$JT" "$BASE/modules/pengaduan/index.php" -o "$TMP/pl2.html"
TP=$(csrf "$TMP/pl2.html")
curl -s -b "$JT" -c "$JT" -o /dev/null -X POST -d "csrf_token=$TP" -d "id_pengaduan=$IDPG" \
  -d "status_progress=Selesai" -d "tanggapan=Air minum sudah diisi ulang dan masalah selesai." \
  "$BASE/modules/tindak-lanjut/simpan.php"
ST=$(q "SELECT status FROM pengaduan WHERE id_pengaduan=$IDPG")
cek "status berubah menjadi Selesai" "Selesai" "$ST"

echo
echo "=== F. ATURAN BISNIS: HARUS DAPAT DIHAPUS ==="
JA="$TMP/c_admin.txt"
curl -s -b "$JA" "$BASE/modules/pengaduan/index.php" -o "$TMP/pa.html"
TA=$(csrf "$TMP/pa.html")
# kategori yang dipakai pengaduan tidak boleh dihapus
KTER=$(q "SELECT id_kategori FROM pengaduan WHERE id_pengaduan=$IDPG")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_kategori=$KTER" "$BASE/modules/kategori/hapus.php"
ADA=$(q "SELECT COUNT(*) FROM kategori WHERE id_kategori=$KTER")
cek "kategori yang dipakai pengaduan tidak bisa dihapus" "1" "$ADA"
# admin tidak bisa menghapus akun sendiri
IDA=$(q "SELECT id_user FROM users WHERE username='admin'")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_user=$IDA" "$BASE/modules/users/hapus.php"
ADAU=$(q "SELECT COUNT(*) FROM users WHERE id_user=$IDA")
cek "admin tidak bisa menghapus akunnya sendiri" "1" "$ADAU"
# pelapor dengan pengaduan tidak bisa dihapus
IDPL=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='$U')")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_pelapor=$IDPL" "$BASE/modules/pelapor/hapus.php"
ADAP=$(q "SELECT COUNT(*) FROM pelapor WHERE id_pelapor=$IDPL")
cek "pelapor yang punya pengaduan tidak bisa dihapus" "1" "$ADAP"

echo
echo "=== G. CRUD DATA MASTER (admin) ==="
curl -s -b "$JA" "$BASE/modules/kategori/tambah.php" -o "$TMP/kt.html"
T=$(csrf "$TMP/kt.html")
KNAMA="Uji Kategori $$"
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$T" -d "nama_kategori=$KNAMA" \
  -d "deskripsi=Kategori uji otomatis" "$BASE/modules/kategori/tambah.php"
KID=$(q "SELECT id_kategori FROM kategori WHERE nama_kategori='$KNAMA'")
if [ -n "$KID" ]; then ok "kategori baru tersimpan (id $KID)"; else bad "kategori baru tidak tersimpan"; fi
curl -s -b "$JA" "$BASE/modules/kategori/edit.php?id=$KID" -o "$TMP/ke.html"
T=$(csrf "$TMP/ke.html")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$T" -d "id_kategori=$KID" \
  -d "nama_kategori=$KNAMA Ubah" -d "deskripsi=Deskripsi sudah diubah" "$BASE/modules/kategori/edit.php"
KNAMA2=$(q "SELECT nama_kategori FROM kategori WHERE id_kategori=$KID")
cek "kategori berhasil diubah" "$KNAMA Ubah" "$KNAMA2"
curl -s -b "$JA" "$BASE/modules/kategori/index.php" -o "$TMP/ki.html"
T=$(csrf "$TMP/ki.html")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$T" -d "id_kategori=$KID" "$BASE/modules/kategori/hapus.php"
ADA=$(q "SELECT COUNT(*) FROM kategori WHERE id_kategori=$KID")
cek "kategori yang tidak terpakai berhasil dihapus" "0" "$ADA"

echo
echo "=== H. CRUD PENGGUNA (admin) ==="
curl -s -b "$JA" "$BASE/modules/users/tambah.php" -o "$TMP/ut.html"
T=$(csrf "$TMP/ut.html")
UU="ujipetugas$$"
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$T" -d "nama_lengkap=Uji Petugas" \
  -d "username=$UU" -d "email=$UU@example.test" -d "role=petugas" \
  -d "password=UjiPass#2026" -d "konfirmasi_password=UjiPass#2026" "$BASE/modules/users/tambah.php"
UIDU=$(q "SELECT id_user FROM users WHERE username='$UU'")
if [ -n "$UIDU" ]; then ok "pengguna petugas baru tersimpan"; else bad "pengguna baru tidak tersimpan"; fi
catat pengguna "$UIDU"
# pengguna baru bisa login
JU2="$TMP/c_ujipetugas.txt"; rm -f "$JU2"
curl -s -c "$JU2" "$BASE/modules/auth/login.php" -o "$TMP/lu.html"
T=$(csrf "$TMP/lu.html")
curl -s -b "$JU2" -c "$JU2" -o /dev/null -X POST -d "csrf_token=$T" -d "username=$UU" \
  -d "password=UjiPass#2026" "$BASE/modules/auth/login.php"
cek "petugas baru bisa login" 200 "$(curl -s -b "$JU2" -o /dev/null -w '%{http_code}' "$BASE/modules/dashboard/index.php")"
# hapus pengguna baru
curl -s -b "$JA" "$BASE/modules/users/index.php" -o "$TMP/ui.html"
T=$(csrf "$TMP/ui.html")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$T" -d "id_user=$UIDU" "$BASE/modules/users/hapus.php"
ADA=$(q "SELECT COUNT(*) FROM users WHERE id_user=$UIDU")
cek "pengguna yang belum pernah menanggapi bisa dihapus" "0" "$ADA"

echo
echo "=== I. CEK STATUS PUBLIK ==="
HP=$(q "SELECT no_hp FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='$U')")
JP="$TMP/c_publik.txt"; rm -f "$JP"
curl -s -c "$JP" "$BASE/modules/publik/cek-status.php" -o "$TMP/cs.html"
T=$(csrf "$TMP/cs.html")
r=$(curl -s -b "$JP" -X POST -d "csrf_token=$T" -d "kode_pengaduan=$KODE" -d "no_hp=$HP" \
  "$BASE/modules/publik/cek-status.php" | grep -c "$KODE")
if [ "$r" -ge 1 ]; then ok "cek status publik menampilkan pengaduan yang benar"; else bad "cek status publik gagal menampilkan"; fi
r=$(curl -s -b "$JP" -X POST -d "csrf_token=$T" -d "kode_pengaduan=$KODE" -d "no_hp=089999999999" \
  "$BASE/modules/publik/cek-status.php" | grep -c 'Data tidak ditemukan')
if [ "$r" -ge 1 ]; then ok "nomor HP salah -> pesan umum 'Data tidak ditemukan'"; else bad "HP salah tidak ditolak"; fi

echo
echo "=== J. XSS & SQL INJECTION ==="
JX="$TMP/c_xss.txt"; rm -f "$JX"
curl -s -c "$JX" "$BASE/modules/auth/register.php" -o "$TMP/rx.html"
T=$(csrf "$TMP/rx.html")
curl -s -b "$JX" -c "$JX" -o /dev/null -X POST \
  -d "csrf_token=$T" -d 'nama_lengkap=<script>alert(1)</script>Budi' \
  -d "username=xssuji$$" -d "email=xssuji$$@example.test" -d "no_hp=081234567891" \
  -d "password=UjiPass#2026" -d "konfirmasi_password=UjiPass#2026" "$BASE/modules/auth/register.php"
JXID=$(q "SELECT id_user FROM users WHERE username='xssuji$$'")
if [ -n "$JXID" ]; then ok "pendaftaran dengan payload XSS tetap tersimpan apa adanya"; else bad "pendaftaran XSS gagal"; fi
# Catat user XSS agar bisa dibersihkan.
IDU_XSS=$(q "SELECT id_user FROM users WHERE username='xssuji$$'")
IDP_XSS=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=$IDU_XSS")
catat pengguna "$IDU_XSS"
catat pelapor "$IDP_XSS"
# cek escaping di halaman admin (daftar pelapor)
r=$(curl -s -b "$JA" "$BASE/modules/pelapor/index.php?q=script" | grep -c '<script>alert(1)</script>')
if [ "$r" -eq 0 ]; then ok "payload XSS di-escape saat ditampilkan"; else bad "payload XSS tidak di-escape"; fi
# SQL injection di kotak pencarian
code=$(curl -s -b "$JA" -o /dev/null -w "%{http_code}" "$BASE/modules/pengaduan/index.php?q=%27%20OR%201%3D1--")
cek "SQL injection di parameter pencarian tidak membuat error (HTTP 200)" 200 "$code"
r=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php?q=%27%20OR%201%3D1--" | grep -ciE 'SQLSTATE|Warning|mysqli_sql_exception|Fatal error')
if [ "$r" -eq 0 ]; then ok "tidak ada pesan error database di halaman"; else bad "error database muncul ($r)"; fi
# SQL injection di login
JX2="$TMP/c_sqli.txt"; rm -f "$JX2"
curl -s -c "$JX2" "$BASE/modules/auth/login.php" -o "$TMP/lsqli.html"
T=$(csrf "$TMP/lsqli.html")
r=$(curl -s -b "$JX2" -X POST -d "csrf_token=$T" -d "username=admin'--" -d "password=apa saja" \
  "$BASE/modules/auth/login.php" | grep -ciE 'SQLSTATE|Fatal error')
if [ "$r" -eq 0 ]; then ok "SQL injection di login tidak causing error"; else bad "SQL injection di login causing error"; fi

echo
echo "=== K. PROFIL & GANTI PASSWORD ==="
curl -s -b "$J" "$BASE/modules/profil/index.php" -o "$TMP/prof.html"
T=$(csrf "$TMP/prof.html")
curl -s -b "$J" -c "$J" -o /dev/null -X POST -d "csrf_token=$T" -d "aksi=profil" \
  -d "nama_lengkap=Uji Coba Register" -d "email=$U@example.test" -d "no_hp=081234567890" \
  "$BASE/modules/profil/index.php"
NM=$(q "SELECT nama_lengkap FROM users WHERE username='$U'")
cek "profil pelapor tersimpan" "Uji Coba Register" "$NM"
curl -s -b "$J" "$BASE/modules/profil/index.php" -o "$TMP/prof2.html"
T=$(csrf "$TMP/prof2.html")
r=$(curl -s -b "$J" -X POST -d "csrf_token=$T" -d "aksi=password" \
  -d "password_lama=SalahSekali#2026" -d "password_baru=UjiPassBaru#2026" \
  -d "konfirmasi_baru=UjiPassBaru#2026" "$BASE/modules/profil/index.php" | grep -c 'Password saat ini salah')
if [ "$r" -ge 1 ]; then ok "password lama salah ditolak"; else bad "password lama salah tidak ditolak"; fi
curl -s -b "$J" "$BASE/modules/profil/index.php" -o "$TMP/prof3.html"
T=$(csrf "$TMP/prof3.html")
curl -s -b "$J" -c "$J" -o /dev/null -X POST -d "csrf_token=$T" -d "aksi=password" \
  -d "password_lama=UjiPass#2026" -d "password_baru=UjiPassBaru#2026" \
  -d "konfirmasi_baru=UjiPassBaru#2026" "$BASE/modules/profil/index.php"
# coba login dengan password baru
JX3="$TMP/c_login_baru.txt"; rm -f "$JX3"
curl -s -c "$JX3" "$BASE/modules/auth/login.php" -o "$TMP/lb.html"
T=$(csrf "$TMP/lb.html")
curl -s -b "$JX3" -c "$JX3" -o /dev/null -X POST -d "csrf_token=$T" -d "username=$U" \
  -d "password=UjiPassBaru#2026" "$BASE/modules/auth/login.php"
cek "login dengan password baru berhasil" 200 "$(curl -s -b "$JX3" -o /dev/null -w '%{http_code}' "$BASE/modules/dashboard/index.php")"

echo
echo "=== L. LOGOUT ==="
curl -s -b "$JX3" -c "$JX3" -o /dev/null "$BASE/modules/auth/logout.php"
code=$(curl -s -b "$JX3" -o /dev/null -w "%{http_code}" "$BASE/modules/dashboard/index.php")
cek "setelah logout dashboard tidak bisa diakses" 302 "$code"

echo
echo "=== M. PEMBERSIHAN DATA UJI ==="
bersihkan
cek "data uji tidak tersisa di database" "0" "$(q "SELECT COUNT(*) FROM users WHERE username LIKE 'ujiuser%' OR username LIKE 'xssuji%' OR username LIKE 'ujipetugas%'")"

echo
echo "=== RINGKASAN ==="
echo "PASS: $pass   FAIL: $fail"
[ "$fail" -eq 0 ]
