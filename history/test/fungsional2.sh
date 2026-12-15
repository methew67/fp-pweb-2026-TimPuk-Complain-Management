#!/usr/bin/env bash
# Uji fungsional lanjutan sesuai daftar uji PRD §13 (TC-03, TC-08, TC-10, TC-16,
# TC-20, TC-21, TC-23) plus beberapa aturan bisnis.
BASE="http://127.0.0.1:8080"
TMP="history/test"
MYSQL="/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e"
mkdir -p "$TMP"

pass=0; fail=0
ok()  { echo "PASS | $1"; pass=$((pass+1)); }
bad() { echo "FAIL | $1"; fail=$((fail+1)); }
cek() { if [ "$2" = "$3" ]; then ok "$1"; else bad "$1 (harus '$2', dapat '$3')"; fi; }
csrf() { grep -o 'name="csrf_token" value="[^"]*"' "$1" | head -1 | sed 's/.*value="//; s/"//'; }
q()   { $MYSQL "$1" 2>/dev/null; }

# Pembersihan data uji: hanya data yang dicatat skrip ini yang dihapus.
source "$(dirname "$0")/bersihkan.sh"
rm -f "$REPO/history/test/.uji_ids"

# PNG valid
php -r 'file_put_contents($argv[1], base64_decode("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=="));' "$TMP/tiny.png"
# Berkas > 5 MB
php -r '$f=fopen($argv[1],"wb"); fwrite($f, str_repeat("A", 6*1024*1024)); fclose($f);' "$TMP/besar.png"

JT="$TMP/c_petugas.txt"
JA="$TMP/c_admin.txt"
JP="$TMP/c_pelapor.txt"

# Login baru supaya skrip tidak bergantung pada sesi lama.
login() { # login <jar> <username> <password>
  local jar="$1" u="$2" p="$3"
  rm -f "$jar"
  curl -s -c "$jar" "$BASE/modules/auth/login.php" -o "$TMP/_l.html"
  local t; t=$(csrf "$TMP/_l.html")
  curl -s -b "$jar" -c "$jar" -o /dev/null -X POST -d "csrf_token=$t" -d "username=$u" -d "password=$p" \
    "$BASE/modules/auth/login.php"
}
login "$JA" admin 'Admin#2026'
login "$JT" petugas1 'Petugas#2026'
login "$JP" pelapor1 'Pelapor#2026'

echo "=== TC-03. LOGIN SALAH -> PESAN UMUM ==="
JX="$TMP/c_salah.txt"; rm -f "$JX"
curl -s -c "$JX" "$BASE/modules/auth/login.php" -o "$TMP/ls.html"
T=$(csrf "$TMP/ls.html")
r=$(curl -s -b "$JX" -X POST -d "csrf_token=$T" -d "username=admin" -d "password=salah-sekali" \
  "$BASE/modules/auth/login.php" | grep -c 'Username atau password salah')
if [ "$r" -ge 1 ]; then ok "password salah -> pesan umum"; else bad "pesan login salah tidak muncul"; fi
r=$(curl -s -b "$JX" -X POST -d "csrf_token=$T" -d "username=tidak-ada" -d "password=apa saja" \
  "$BASE/modules/auth/login.php" | grep -c 'Username atau password salah')
if [ "$r" -ge 1 ]; then ok "username tidak terdaftar -> pesan yang sama (tidak membocorkan)"; else bad "username salah diberi pesan berbeda"; fi

echo
echo "=== TC-08. UPLOAD > 5 MB DITOLAK ==="
curl -s -b "$JP" -c "$JP" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tb.html"
T=$(csrf "$TMP/tb.html")
IDKAT=$(q "SELECT id_kategori FROM kategori LIMIT 1")
before=$(q "SELECT COUNT(*) FROM pengaduan")
curl -s -b "$JP" -c "$JP" -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
  -F "judul_pengaduan=Upload Berkas Terlalu Besar" \
  -F "isi_pengaduan=Uji otomatis: mencoba mengunggah berkas lebih dari lima megabyte." \
  -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  -F "lampiran=@$TMP/besar.png;type=image/png" "$BASE/modules/pengaduan/tambah.php" > /dev/null
after=$(q "SELECT COUNT(*) FROM pengaduan")
cek "upload > 5 MB ditolak" "$before" "$after"

echo
echo "=== TC-08b. LAMPIRAN WAJIB DIUNGGAH (BR-10) ==="
curl -s -b "$JP" -c "$JP" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tb5.html"
T=$(csrf "$TMP/tb5.html")
before=$(q "SELECT COUNT(*) FROM pengaduan")
curl -s -b "$JP" -c "$JP" -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
  -F "judul_pengaduan=Tanpa Lampiran Wajib Ditolak" \
  -F "isi_pengaduan=Uji otomatis: pengaduan tanpa bukti lampiran harus ditolak." \
  -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  "$BASE/modules/pengaduan/tambah.php" > /dev/null
after=$(q "SELECT COUNT(*) FROM pengaduan")
cek "pengaduan tanpa lampiran ditolak" "$before" "$after"

echo
echo "=== TC-10. PELAPOR UBAH PENGADUAN STATUS MENUNGGU ==="
# Catatan: skrip ini TIDAK memakai pengaduan demo yang sudah ada, karena
# mengeditnya akan mengubah data asli secara permanen. Pengaduan uji dibuat
# sendiri lalu dihapus kembali di bagian pembersihan.
curl -s -b "$JP" -c "$JP" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tb4.html"
T=$(csrf "$TMP/tb4.html")
IDP1=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='pelapor1') LIMIT 1")
IDKAT=$(q "SELECT id_kategori FROM kategori LIMIT 1")
curl -s -b "$JP" -c "$JP" -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Aspirasi" \
  -F "id_kategori=$IDKAT" -F "judul_pengaduan=Uji TC-10 Awal" \
  -F "isi_pengaduan=Uji otomatis: pengaduan sementara untuk menguji edit oleh pelapor." \
  -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  -F "lampiran=@$TMP/tiny.png;type=image/png" "$BASE/modules/pengaduan/tambah.php" > /dev/null
IDMENUNGGU=$(q "SELECT id_pengaduan FROM pengaduan WHERE judul_pengaduan='Uji TC-10 Awal' LIMIT 1")
if [ -n "$IDMENUNGGU" ]; then
  catat pengaduan "$IDMENUNGGU"
  curl -s -b "$JP" "$BASE/modules/pengaduan/index.php" -o "$TMP/pl.html"
  T=$(csrf "$TMP/pl.html")
  curl -s -b "$JP" -c "$JP" -o /dev/null -X POST -d "csrf_token=$T" -d "id_kategori=$IDKAT" \
    -d "jenis_laporan=Aspirasi" -d "judul_pengaduan=Judul Diubah Otomatis Uji" \
    -d "isi_pengaduan=Uji otomatis: pelapor mengubah pengaduannya yang masih menunggu." \
    -d "lokasi=Lokasi Baru" -d "tanggal_pengaduan=2026-12-15" -d "prioritas=Tinggi" \
    "$BASE/modules/pengaduan/edit.php?id=$IDMENUNGGU"
  JDL=$(q "SELECT judul_pengaduan FROM pengaduan WHERE id_pengaduan=$IDMENUNGGU")
  cek "pelapor bisa mengubah pengaduan Menunggu" "Judul Diubah Otomatis Uji" "$JDL"
  PR=$(q "SELECT prioritas FROM pengaduan WHERE id_pengaduan=$IDMENUNGGU")
  cek "field prioritas ikut terupdate" "Tinggi" "$PR"
  ST=$(q "SELECT status FROM pengaduan WHERE id_pengaduan=$IDMENUNGGU")
  cek "status tetap Menunggu" "Menunggu" "$ST"
else
  bad "tidak berhasil membuat pengaduan sementara untuk uji TC-10"
fi

echo
echo "=== TC-16. ADMIN HAPUS PENGADUAN + RIWAYAT + FILE LAMPIRAN ==="
# Buat pengaduan baru oleh pelapor1 dengan lampiran, ubah ke Diproses, lalu admin hapus.
curl -s -b "$JP" -c "$JP" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tb2.html"
T=$(csrf "$TMP/tb2.html")
curl -s -b "$JP" -c "$JP" -X POST \
  -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
  -F "judul_pengaduan=Pengaduan Untuk Uji Hapus Admin" \
  -F "isi_pengaduan=Uji otomatis: pengaduan ini akan dihapus oleh admin beserta lampirannya." \
  -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
  -F "lampiran=@$TMP/tiny.png;type=image/png" "$BASE/modules/pengaduan/tambah.php" > /dev/null
IDHAPUS=$(q "SELECT id_pengaduan FROM pengaduan WHERE judul_pengaduan='Pengaduan Untuk Uji Hapus Admin' LIMIT 1")
catat pengaduan "$IDHAPUS"
LAMP=$(q "SELECT lampiran FROM pengaduan WHERE id_pengaduan=$IDHAPUS")
if [ -f "sistem-pengaduan/uploads/lampiran/$LAMP" ]; then ok "lampiran pengaduan uji ada"; else bad "lampiran tidak ada"; fi
# uptick: petugas beri tindak lanjut -> Diproses
curl -s -b "$JT" "$BASE/modules/pengaduan/index.php" -o "$TMP/pt.html"
T=$(csrf "$TMP/pt.html")
curl -s -b "$JT" -c "$JT" -o /dev/null -X POST -d "csrf_token=$T" -d "id_pengaduan=$IDHAPUS" \
  -d "status_progress=Diproses" -d "tanggapan= Sedang ditangani." "$BASE/modules/tindak-lanjut/simpan.php"
NTL=$(q "SELECT COUNT(*) FROM tindak_lanjut WHERE id_pengaduan=$IDHAPUS")
cek "tindak lanjut tercatat sebelum dihapus" "1" "$NTL"
# admin hapus
curl -s -b "$JA" "$BASE/modules/pengaduan/index.php" -o "$TMP/pa2.html"
T=$(csrf "$TMP/pa2.html")
curl -s -b "$JA" -c "$JA" -o /dev/null -X POST -d "csrf_token=$T" -d "id_pengaduan=$IDHAPUS" \
  "$BASE/modules/pengaduan/hapus.php"
SISA=$(q "SELECT COUNT(*) FROM pengaduan WHERE id_pengaduan=$IDHAPUS")
cek "pengaduan terhapus" "0" "$SISA"
NTL=$(q "SELECT COUNT(*) FROM tindak_lanjut WHERE id_pengaduan=$IDHAPUS")
cek "riwayat tindak lanjut ikut terhapus (CASCADE)" "0" "$NTL"
if [ ! -f "sistem-pengaduan/uploads/lampiran/$LAMP" ]; then ok "file lampiran ikut terhapus"; else bad "file lampiran masih ada"; fi

echo
echo "=== TC-20. PENCARIAN + FILTER GABUNGAN & FILTER TETAP AKTIF SAAT PAGINASI ==="
curl -s -b "$JA" "$BASE/modules/pengaduan/index.php" -o /dev/null
JML_MENUNGGU=$(q "SELECT COUNT(*) FROM pengaduan WHERE status='Menunggu'")
# filter status + kategori digabung
IDK2=$(q "SELECT id_kategori FROM pengaduan WHERE status='Menunggu' LIMIT 1")
html=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php?status=Menunggu&id_kategori=$IDK2")
NR=$(echo "$html" | grep -c 'class="hd-ticket-subject"')
EKS=$(q "SELECT COUNT(*) FROM pengaduan WHERE status='MenunggU'")
EKS=$(q "SELECT COUNT(*) FROM pengaduan WHERE status='Menunggu' AND id_kategori=$IDK2")
cek "filter status+kategori mengembalikan jumlah yang benar" "$EKS" "$NR"
# filter tetap aktif saat pindah halaman: cek link pagination menyertakan filter
pgl=$(echo "$html" | grep -o 'page=2[^"]*' | head -1)
if [ -n "$pgl" ]; then
  if echo "$pgl" | grep -q "status=Menunggu" && echo "$pgl" | grep -q "id_kategori=$IDK2"; then
    ok "filter tetap aktif pada link pagination"
  else
    bad "filter hilang saat pindah halaman: $pgl"
  fi
else
  echo "INFO | belum ada halaman 2, cek filter lewat URL lain"
  q2=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php?status=Menunggu&id_kategori=$IDK2" | grep -c 'id_kategori=')
  if [ "$q2" -ge 1 ]; then ok "filter kategori tetap terpilih di form"; else bad "filter tidak Selected"; fi
fi

echo
echo "=== TC-20b. FILTER TETAP AKTIF PADA LINK PAGINATION (>10 baris terfilter) ==="
# Sisipkan 12 pengaduan sementara supaya satu filter menghasilkan >10 baris.
IDP1=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='pelapor1') LIMIT 1")
for i in $(seq 1 12); do
  q "INSERT INTO pengaduan (kode_pengaduan, id_pelapor, id_kategori, jenis_laporan, judul_pengaduan, isi_pengaduan, lokasi, tanggal_pengaduan, prioritas, status) VALUES ('CT-2099-$i', $IDP1, $IDKAT, 'Pengaduan', 'Uji Pagination $i', 'Pengaduan sementara untuk uji pagination.', 'Uji', '2026-12-15', 'Sedang', 'Menunggu')"
done
html=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php?status=Menunggu&id_kategori=$IDKAT")
NR=$(echo "$html" | grep -c 'class="hd-ticket-subject"')
cek "halaman terfilter menampilkan 10 baris" "10" "$NR"
pgl=$(echo "$html" | grep -o 'href="[^"]*page=2[^"]*"' | head -1 | sed 's/.*href="//; s/"//')
if [ -n "$pgl" ] && echo "$pgl" | grep -q "status=Menunggu" && echo "$pgl" | grep -q "id_kategori=$IDKAT"; then
  ok "link halaman 2 mempertahankan filter ($pgl)"
else
  bad "filter hilang pada link halaman 2: '$pgl'"
fi
q "DELETE FROM pengaduan WHERE kode_pengaduan LIKE 'CT-2099-%'"
hapus_kode_pola 'CT-2099-%'

echo
echo "=== TC-21. PAGINATION 10 DATA PER HALAMAN ==="
# tambah pengaduan sementara agar total > 10
for i in 1 2 3; do
  curl -s -b "$JP" -c "$JP" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/tb3.html"
  T=$(csrf "$TMP/tb3.html")
  curl -s -b "$JP" -c "$JP" -X POST \
    -F "csrf_token=$T" -F "jenis_laporan=Pengaduan" -F "id_kategori=$IDKAT" \
    -F "judul_pengaduan=Paginated Uji Nomor $i" \
    -F "isi_pengaduan=Uji otomatis: pengaduan sementara untuk mengecek pagination." \
    -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
    -F "lampiran=@$TMP/tiny.png;type=image/png" "$BASE/modules/pengaduan/tambah.php" > /dev/null
done
# Catat pengaduan sementara ini agar bisa dihapus saat pembersihan.
for idpg in $(q "SELECT id_pengaduan FROM pengaduan WHERE judul_pengaduan LIKE 'Paginated Uji Nomor %'"); do
  catat pengaduan "$idpg"
done
TOT=$(q "SELECT COUNT(*) FROM pengaduan")
if [ "$TOT" -gt 10 ]; then
  html=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php")
  NR=$(echo "$html" | grep -c 'class="hd-ticket-subject"')
  cek "halaman 1 menampilkan 10 baris" "10" "$NR"
  if echo "$html" | grep -q 'page=2'; then ok "ada navigasi halaman 2"; else bad "navigasi halaman 2 tidak ada"; fi
else
  bad "total pengaduan tidak cukup untuk uji pagination ($TOT)"
fi

echo
echo "=== TC-23. DASHBOARD PELAPOR VS ADMIN ==="
# admin melihat semua
html_admin=$(curl -s -b "$JA" "$BASE/modules/dashboard/index.php")
TA=$(echo "$html_admin" | grep -A2 'Total pengaduan' | grep -o 'metric-value">[0-9]*' | head -1 | grep -o '[0-9]*')
TOT=$(q "SELECT COUNT(*) FROM pengaduan")
cek "dashboard admin menampilkan total keseluruhan" "$TOT" "${TA:-0}"
# pelapor hanya miliknya
html_pl=$(curl -s -b "$JP" "$BASE/modules/dashboard/index.php")
TP=$(echo "$html_pl" | grep -A2 'Total pengaduan' | grep -o 'metric-value">[0-9]*' | head -1 | grep -o '[0-9]*')
MILIK=$(q "SELECT COUNT(*) FROM pengaduan WHERE id_pelapor=(SELECT id_pelapor FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='pelapor1'))")
cek "dashboard pelapor hanya menghitung miliknya" "$MILIK" "${TP:-0}"

echo
echo "=== PEMBERSIHAN DATA UJI ==="
bersihkan
cek "tidak ada pengaduan uji tersisa" "0" "$(q "SELECT COUNT(*) FROM pengaduan WHERE judul_pengaduan LIKE 'Paginated Uji Nomor %' OR judul_pengaduan LIKE 'Uji TC-10 %' OR kode_pengaduan LIKE 'CT-2099-%'")"

echo
echo "=== RINGKASAN ==="
echo "PASS: $pass   FAIL: $fail"
[ "$fail" -eq 0 ]
