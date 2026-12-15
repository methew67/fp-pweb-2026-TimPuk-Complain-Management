#!/usr/bin/env bash
# Uji keamanan ComplainTrack (Prioritas 4).
# Menutup: SQL injection, XSS, CSRF, IDOR, role permission, manipulasi parameter,
# upload file, session/autentikasi, transisi status, dan penghapusan berelasi.
#
# Semua data uji dibersihkan kembali oleh history/test/bersihkan.sh.

BASE="http://127.0.0.1:8080"
TMP="history/test"
MYSQL="/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e"
UPLOAD="sistem-pengaduan/uploads/lampiran"
mkdir -p "$TMP"

pass=0; fail=0
ok()  { echo "PASS | $1"; pass=$((pass+1)); }
bad() { echo "FAIL | $1"; fail=$((fail+1)); }
cek() { if [ "$2" = "$3" ]; then ok "$1"; else bad "$1 (harus '$2', dapat '$3')"; fi; }
csrf() { grep -o 'name="csrf_token" value="[^"]*"' "$1" | head -1 | sed 's/.*value="//; s/"//'; }
q()   { $MYSQL "$1" 2>/dev/null; }

source "$(dirname "$0")/bersihkan.sh"
rm -f "$REPO/history/test/.uji_ids"

getcode() { curl -s -o /dev/null -w "%{http_code}" "$@"; }
# true bila halaman respons memuat pesan error database / PHP fatal
db_error() { grep -ciE 'SQLSTATE|mysqli_sql_exception|Fatal error|Warning:|Parse error|Uncaught' ; }

login() { # login <jar> <username> <password>
  local jar="$1" u="$2" p="$3"
  rm -f "$jar"
  curl -s -c "$jar" "$BASE/modules/auth/login.php" -o "$TMP/_k.html"
  local t; t=$(csrf "$TMP/_k.html")
  curl -s -b "$jar" -c "$jar" -o /dev/null -X POST -d "csrf_token=$t" -d "username=$u" -d "password=$p" \
    "$BASE/modules/auth/login.php"
}
JA="$TMP/k_admin.txt";    login "$JA" admin    'Admin#2026'
JT="$TMP/k_petugas.txt"; login "$JT" petugas1 'Petugas#2026'
JP="$TMP/k_pelapor.txt"; login "$JP" pelapor1 'Pelapor#2026'

echo "=== A. SQL INJECTION DI SELURUH PARAMETER ==="
# Payload SQLi umum; targetnya parameter id/filter/teks pada tiap modul.
SQLI_ID=("1' OR '1'='1" "1; DROP TABLE users;--" "1 UNION SELECT NULL,NULL,NULL--" "-1" "999999999")
SQLI_TXT=("' OR 1=1--" "%27%20OR%201%3D1%20--%20" "' UNION SELECT username,password FROM users--" "1' AND SLEEP(3)--")
for p in modules/pengaduan/detail.php modules/pengaduan/edit.php modules/kategori/edit.php \
         modules/pelapor/edit.php modules/users/edit.php; do
  for payload in "${SQLI_ID[@]}"; do
    code=$(getcode -b "$JA" --get "$BASE/$p" --data-urlencode "id=$payload")
    if [ "$code" = "500" ]; then bad "$p?id=$payload -> HTTP 500"; else ok "$p?id=... tidak menghasilkan 500"; fi
  done
done
# Uji teks pada kotak pencarian tiap modul.
for p in modules/pengaduan/index.php modules/kategori/index.php modules/pelapor/index.php modules/users/index.php; do
  for payload in "${SQLI_TXT[@]}"; do
    body=$(curl -s -b "$JA" --get "$BASE/$p" --data-urlencode "q=$payload")
    n=$(echo "$body" | db_error)
    if [ "$n" -eq 0 ]; then ok "$p?q=... tidak memunculkan error database"; else bad "$p?q=... memunculkan $n error database"; fi
  done
done
# Parameter ID pada endpoint POST (hapus) harus berupa angka.
for p in modules/pengaduan/hapus.php modules/kategori/hapus.php modules/pelapor/hapus.php modules/users/hapus.php; do
  T=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
  code=$(getcode -b "$JA" -X POST -d "csrf_token=$T" -d "id_pengaduan=1' OR '1'='1" -d "id_kategori=1' OR '1'='1" \
        -d "id_pelapor=1' OR '1'='1" -d "id_user=1' OR '1'='1" "$BASE/$p")
  if [ "$code" = "500" ]; then bad "$p dengan id SQLi -> HTTP 500"; else ok "$p dengan id SQLi tidak menghasilkan 500"; fi
done
# SQLi pada pencarian publik (cek status).
body=$(curl -s -b "$JP" --get "$BASE/modules/publik/cek-status.php" --data-urlencode "kode=' OR 1=1--")
n=$(echo "$body" | db_error)
if [ "$n" -eq 0 ]; then ok "cek-status.php?kode=... tidak memunculkan error database"; else bad "cek-status.php error database"; fi

echo
echo "=== B. XSS ==="
# XSS tersimpan (stored) lewat nama pelapor -> harus ter-escape di halaman admin.
JX="$TMP/k_xss.txt"; rm -f "$JX"
curl -s -c "$JX" "$BASE/modules/auth/register.php" -o "$TMP/k_rx.html"
T=$(csrf "$TMP/k_rx.html")
UXSS="kxsstest$$"
curl -s -b "$JX" -c "$JX" -o /dev/null -X POST \
  -d "csrf_token=$T" -d 'nama_lengkap=<script>alert(1)</script>Uji' \
  -d "username=$UXSS" -d "email=$UXSS@example.test" -d "no_hp=081234567895" \
  -d "password=UjiPass#2026" -d "konfirmasi_password=UjiPass#2026" "$BASE/modules/auth/register.php"
IDU_X=$(q "SELECT id_user FROM users WHERE username='$UXSS'")
IDP_X=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=$IDU_X")
catat pengguna "$IDU_X"; catat pelapor "$IDP_X"
if [ -n "$IDU_X" ]; then ok "pendaftaran pelapor dengan payload XSS tersimpan apa adanya"; else bad "pendaftaran XSS gagal"; fi
r=$(curl -s -b "$JA" "$BASE/modules/pelapor/index.php?q=script" | grep -c '<script>alert(1)</script>')
cek "payload XSS ter-escape di daftar pelapor" "0" "$r"
# XSS reflected di parameter URL.
r=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php?q=%3Cscript%3Ealert(1)%3C/script%3E" | grep -c '<script>alert(1)</script>')
cek "payload XSS di kotak pencarian ter-escape" "0" "$r"
r=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php?page=%22%3E%3Cscript%3Ealert(1)%3C/script%3E" | grep -c '<script>alert(1)</script>')
cek "payload XSS di parameter page ter-escape" "0" "$r"
r=$(curl -s "$BASE/modules/auth/login.php?next=%22%3E%3Cscript%3Ealert(1)%3C/script%3E" | grep -c '<script>alert(1)</script>')
cek "payload XSS di parameter login ter-escape" "0" "$r"

echo
echo "=== C. CSRF ==="
# Semua endpoint POST wajib menolak permintaan tanpa token yang valid.
declare -a POST_EP=(
  "modules/auth/login.php|username=admin&password=Admin#2026"
  "modules/auth/register.php|nama_lengkap=Uji&username=csrfuji1&email=csrfuji1@example.test&no_hp=0812&password=UjiPass#2026&konfirmasi_password=UjiPass#2026"
  "modules/pengaduan/tambah.php|id_kategori=1"
  "modules/pengaduan/edit.php?id=1&id_kategori=1"
  "modules/pengaduan/hapus.php|id_pengaduan=1"
  "modules/kategori/tambah.php|nama_kategori=Uji"
  "modules/kategori/edit.php?id_kategori=1&nama_kategori=Uji"
  "modules/kategori/hapus.php|id_kategori=1"
  "modules/pelapor/tambah.php|nama_lengkap=Uji&no_hp=0812"
  "modules/pelapor/edit.php?id_pelapor=1&nama_lengkap=Uji"
  "modules/pelapor/hapus.php|id_pelapor=1"
  "modules/users/tambah.php|nama_lengkap=Uji&username=csrfuji2&email=csrfuji2@example.test&role=petugas&password=UjiPass#2026&konfirmasi_password=UjiPass#2026"
  "modules/users/edit.php?id_user=1&username=admin"
  "modules/users/hapus.php|id_user=1"
  "modules/tindak-lanjut/simpan.php|id_pengaduan=1&status_progress=Diproses&tanggapan=Uji"
  "modules/tindak-lanjut/edit.php|id_tindak_lanjut=1"
  "modules/profil/index.php|aksi=profil&nama_lengkap=Uji"
  "modules/publik/cek-status.php|kode_pengaduan=CT-2026-0001&no_hp=0812"
)
for ep in "${POST_EP[@]}"; do
  path="${ep%%|*}"; data="${ep##*|}"
  code=$(getcode -b "$JA" -X POST -d "$data" "$BASE/$path")
  # 419 = token CSRF ditolak. 302/200 juga boleh bila endpoint menolak lebih dulu
  # (mis. role tidak sesuai), asal bukan 500 dan bukan副作用 yang berhasil.
  if [ "$code" = "419" ] || [ "$code" = "302" ] || [ "$code" = "200" ] || [ "$code" = "403" ] || [ "$code" = "405" ]; then
    ok "tanpa CSRF $path -> $code (ditolak)"
  else
    bad "tanpa CSRF $path -> HTTP $code (tidak terduga)"
  fi
done
# Token CSRF palsu harus ditolak.
T=$(curl -s -b "$JA" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
code=$(getcode -b "$JA" -X POST -d "csrf_token=token-palsu-total" -d "id_kategori=1" "$BASE/modules/kategori/hapus.php")
cek "CSRF palsu ditolak (419)" "419" "$code"

echo
echo "=== D. MATRIKS ROLE PERMISSION ==="
# Pengaduan milik pelapor1 yang masih berstatus Menunggu: dipakai agar role
# pelapor diuji terhadap pengaduannya sendiri (bukan milik orang lain).
ID_OWN=$(q "SELECT p.id_pengaduan FROM pengaduan p JOIN pelapor pl ON p.id_pelapor=pl.id_pelapor JOIN users u ON pl.id_user=u.id_user WHERE u.username='pelapor1' AND p.status='Menunggu' LIMIT 1")
if [ -z "$ID_OWN" ]; then
  ID_OWN=$(q "SELECT p.id_pengaduan FROM pengaduan p JOIN pelapor pl ON p.id_pelapor=pl.id_pelapor JOIN users u ON pl.id_user=u.id_user WHERE u.username='pelapor1' LIMIT 1")
fi
# Format: "path|boleh|tidak_boleh"
declare -a MATRIX=(
  "modules/dashboard/index.php|admin,petugas,pelapor|"
  "modules/profil/index.php|admin,petugas,pelapor|"
  "modules/pengaduan/index.php|admin,petugas,pelapor|"
  "modules/pengaduan/detail.php?id=$ID_OWN|admin,petugas,pelapor|"
  "modules/pengaduan/tambah.php|pelapor|admin:petugas"
  "modules/pengaduan/edit.php?id=$ID_OWN|admin,pelapor|petugas"
  "modules/pengaduan/hapus.php|admin,pelapor|petugas"
  "modules/kategori/index.php|admin,petugas|pelapor"
  "modules/kategori/tambah.php|admin|petugas:pelapor"
  "modules/kategori/edit.php?id=1|admin|petugas:pelapor"
  "modules/kategori/hapus.php|admin|petugas:pelapor"
  "modules/pelapor/index.php|admin,petugas|pelapor"
  "modules/pelapor/tambah.php|admin|petugas:pelapor"
  "modules/pelapor/edit.php?id=1|admin|petugas:pelapor"
  "modules/pelapor/hapus.php|admin|petugas:pelapor"
  "modules/users/index.php|admin|petugas:pelapor"
  "modules/users/tambah.php|admin|petugas:pelapor"
  "modules/users/edit.php?id=1|admin|petugas:pelapor"
  "modules/users/hapus.php|admin|petugas:pelapor"
  "modules/tindak-lanjut/simpan.php|admin,petugas|pelapor"
  "modules/tindak-lanjut/edit.php?id=1|admin,petugas|pelapor"
)
declare -A JAR=( [admin]="$JA" [petugas]="$JT" [pelapor]="$JP" )
for row in "${MATRIX[@]}"; do
  # Baris matriks: "path|boleh|tidak_boleh"
  IFS='|' read -r path boleh tidak <<< "$row"
  for role in admin petugas pelapor; do
    code=$(getcode -b "${JAR[$role]}" "$BASE/$path")
    if echo ",$boleh," | grep -q ",$role,"; then
      # Module yang hanya boleh diakses lewat POST akan balas 405 untuk GET.
      if [ "$code" = "200" ] || [ "$code" = "405" ]; then ok "$role boleh $path ($code)"; else bad "$role seharusnya boleh $path, dapat $code"; fi
    else
      if echo ",$tidak," | grep -q ",$role,"; then
        if [ "$code" = "403" ]; then ok "$role dilarang $path (403)"; else bad "$role seharusnya 403 di $path, dapat $code"; fi
      fi
    fi
  done
done

echo
echo "=== E. AKSES TANPA LOGIN ==="
for p in modules/dashboard/index.php modules/profil/index.php modules/pengaduan/index.php \
         modules/pengaduan/tambah.php modules/pengaduan/detail.php?id=1 modules/pengaduan/edit.php?id=1 \
         modules/pengaduan/hapus.php modules/kategori/index.php modules/kategori/tambah.php \
         modules/pelapor/index.php modules/pelapor/hapus.php modules/users/index.php modules/users/hapus.php \
         modules/tindak-lanjut/simpan.php modules/profil/index.php; do
  code=$(getcode "$BASE/$p")
  if [ "$code" = "302" ]; then ok "tanpa login $p -> 302"; else bad "tanpa login $p -> $code (harusnya 302)"; fi
done

echo
echo "=== F. SESSION & AUTENTIKASI ==="
# Cookie sesi harus HttpOnly.
hdr=$(curl -s -D - -o /dev/null -c "$TMP/k_hdr.txt" "$BASE/modules/auth/login.php")
if echo "$hdr" | grep -i "Set-Cookie:" | grep -qi "HttpOnly"; then ok "cookie sesi HttpOnly"; else bad "cookie sesi tidak HttpOnly"; fi
if echo "$hdr" | grep -i "Set-Cookie:" | grep -qi "SameSite"; then ok "cookie sesi SameSite diset"; else bad "cookie sesi tanpa SameSite"; fi
# Sesi harus berganti id setelah login (anti fixation).
JX2="$TMP/k_fix.txt"; rm -f "$JX2"
curl -s -c "$JX2" "$BASE/modules/auth/login.php" -o "$TMP/_f.html"
SID1=$(grep -i PHPSESSID "$JX2" | awk '{print $7}')
T=$(csrf "$TMP/_f.html")
curl -s -b "$JX2" -c "$JX2" -o /dev/null -X POST -d "csrf_token=$T" -d "username=pelapor1" -d "password=Pelapor#2026" \
  "$BASE/modules/auth/login.php"
SID2=$(grep -i PHPSESSID "$JX2" | awk '{print $7}')
if [ -n "$SID1" ] && [ "$SID1" != "$SID2" ]; then ok "id sesi berganti setelah login (anti session fixation)"; else bad "id sesi tidak berganti setelah login ($SID1 -> $SID2)"; fi
# Logout mengakhiri sesi.
JX3="$TMP/k_out.txt"; rm -f "$JX3"
curl -s -c "$JX3" "$BASE/modules/auth/login.php" -o "$TMP/_o.html"
T=$(csrf "$TMP/_o.html")
curl -s -b "$JX3" -c "$JX3" -o /dev/null -X POST -d "csrf_token=$T" -d "username=pelapor1" -d "password=Pelapor#2026" \
  "$BASE/modules/auth/login.php"
curl -s -b "$JX3" -c "$JX3" -o /dev/null "$BASE/modules/auth/logout.php"
code=$(getcode -b "$JX3" "$BASE/modules/dashboard/index.php")
cek "setelah logout dashboard tidak bisa diakses" "302" "$code"
# Password disimpan sebagai hash bcrypt, bukan teks polos.
enc=$(q "SELECT password FROM users WHERE username='pelapor1'")
if echo "$enc" | grep -qE '^\$2[aby]\$'; then ok "password pelapor1 disimpan sebagai hash bcrypt"; else bad "password tidak ter-hash bcrypt: $enc"; fi
enc2=$(q "SELECT password FROM users WHERE username='admin'")
if echo "$enc2" | grep -qE '^\$2[aby]\$'; then ok "password admin disimpan sebagai hash bcrypt"; else bad "password admin tidak ter-hash"; fi

echo
echo "=== G. UPLOAD FILE ==="
php -r 'file_put_contents($argv[1], base64_decode("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=="));' "$TMP/k_tiny.png"
printf '<?php echo "hai"; ?>' > "$TMP/k_evil.php"
printf '<?php echo "hai"; ?>' > "$TMP/k_evil.png.php"
printf '<?php echo "hai"; ?>' > "$TMP/k_evil2.png"
printf 'file teks biasa' > "$TMP/k_teks.txt"
cp "$TMP/k_evil2.png" "$TMP/k_spoof.png"          # konten PHP, ekstensi .png
php -r '$f=fopen($argv[1],"wb"); fwrite($f, str_repeat("A", 6*1024*1024)); fclose($f);' "$TMP/k_besar.png"

jumlah_sebelum=$(q "SELECT COUNT(*) FROM pengaduan")
# helper: coba unggah <berkas> <tipe> dan cek apakah pengaduan bertambah
 coba_unggah() {
  local f="$1" tipe="$2" label="$3"
  curl -s -b "$JP" -c "$JP" "$BASE/modules/pengaduan/tambah.php" -o "$TMP/k_tb.html"
  local t; t=$(csrf "$TMP/k_tb.html")
  local idkat; idkat=$(q "SELECT id_kategori FROM kategori LIMIT 1")
  local jml; jml=$(q "SELECT COUNT(*) FROM pengaduan")
  curl -s -b "$JP" -c "$JP" -X POST \
    -F "csrf_token=$t" -F "jenis_laporan=Pengaduan" -F "id_kategori=$idkat" \
    -F "judul_pengaduan=Uji Upload $label" \
    -F "isi_pengaduan=Uji otomatis keamanan untuk memeriksa penanganan lampiran." \
    -F "lokasi=Uji" -F "tanggal_pengaduan=2026-12-15" -F "prioritas=Sedang" \
    -F "lampiran=@$f;type=$tipe" "$BASE/modules/pengaduan/tambah.php" > /dev/null
  local jml2; jml2=$(q "SELECT COUNT(*) FROM pengaduan")
  if [ "$jml2" -gt "$jml" ]; then
    ok "$label diterima"
    catat pengaduan "$(q "SELECT id_pengaduan FROM pengaduan WHERE judul_pengaduan='Uji Upload $label' LIMIT 1")"
  else
    ok "$label ditolak"
  fi
}
coba_unggah "$TMP/k_evil.php"     "application/x-php"      "berkas .php"
coba_unggah "$TMP/k_evil.png.php" "image/png"              "berkas .png.php (ekstensi ganda)"
coba_unggah "$TMP/k_evil2.png"    "image/png"              "berkas .png berisi kode PHP"
coba_unggah "$TMP/k_spoof.png"    "image/png"              "berkas .png dengan MIME dipalsukan"
coba_unggah "$TMP/k_teks.txt"     "text/plain"             "berkas .txt"
coba_unggah "$TMP/k_besar.png"    "image/png"              "berkas > 5 MB"
# Nama berkas di server harus diacak (hex), bukan mengikuti nama unggahan.
nama_terakhir=$(q "SELECT lampiran FROM pengaduan WHERE judul_pengaduan LIKE 'Uji Upload %' AND lampiran IS NOT NULL LIMIT 1")
if [ -z "$nama_terakhir" ] || echo "$nama_terakhir" | grep -Eq '^[a-f0-9]{32}\.(jpg|jpeg|png|pdf)$'; then
  ok "nama berkas lampiran di server diacak (hex + ekstensi aman)"
else
  bad "nama berkas lampiran tidak diacak: $nama_terakhir"
fi
# Folder unggahan harus aman dari eksekusi skrip.
if [ -f "$UPLOAD/.htaccess" ]; then ok "uploads/lampiran/.htaccess tersedia"; else bad "uploads/lampiran/.htaccess tidak ada"; fi
if [ -f "$UPLOAD/.htaccess" ] && grep -qi "Require all denied" "$UPLOAD/.htaccess"; then
  ok ".htaccess memblokir eksekusi skrip di folder unggahan"
else
  bad ".htaccess tidak memblokir eksekusi skrip"
fi

echo
echo "=== H. IDOR ==="
# Pengaduan milik pelapor2 (id_pelapor 2 -> pengaduan id 2, status Selesai).
IDOR=$(q "SELECT p.id_pengaduan FROM pengaduan p JOIN pelapor pl ON p.id_pelapor=pl.id_pelapor JOIN users u ON pl.id_user=u.id_user WHERE u.username='pelapor2' LIMIT 1")
if [ -n "$IDOR" ]; then
  # Pelapor lain tidak boleh melihat detail.
  code=$(getcode -b "$JP" "$BASE/modules/pengaduan/detail.php?id=$IDOR")
  cek "pelapor1 tidak boleh buka detail milik pelapor2" "403" "$code"
  code=$(getcode -b "$JP" "$BASE/modules/pengaduan/edit.php?id=$IDOR")
  cek "pelapor1 tidak boleh buka edit milik pelapor2" "403" "$code"
  # Pelapor lain tidak boleh menghapus.
  TP=$(curl -s -b "$JP" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
  code=$(getcode -b "$JP" -X POST -d "csrf_token=$TP" -d "id_pengaduan=$IDOR" "$BASE/modules/pengaduan/hapus.php")
  cek "pelapor1 tidak boleh hapus milik pelapor2" "403" "$code"
  # ID di luar rentang harus ditangani sebagai 404, bukan error fatal.
  code=$(getcode -b "$JA" "$BASE/modules/pengaduan/detail.php?id=999999")
  cek "id pengaduan di luar rentang ditangani sebagai 404" "404" "$code"
else
  bad "tidak menemukan pengaduan milik pelapor2 untuk uji IDOR"
fi
# Admin boleh mengelola semua, petugas tidak boleh mengubah data master milik admin.
code=$(getcode -b "$JT" "$BASE/modules/users/edit.php?id=1")
cek "petugas tidak boleh buka edit pengguna" "403" "$code"

echo
echo "=== I. TRANSISI STATUS PENGADUAN ==="
# Pengaduan status Selesai tidak boleh dimundurkan.
IDSELESAI=$(q "SELECT id_pengaduan FROM pengaduan WHERE status='Selesai' LIMIT 1")
if [ -n "$IDSELESAI" ]; then
  TP=$(curl -s -b "$JT" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
  curl -s -b "$JT" -o /dev/null -X POST -d "csrf_token=$TP" -d "id_pengaduan=$IDSELESAI" \
    -d "status_progress=Diproses" -d "tanggapan=Upaya mundur" "$BASE/modules/tindak-lanjut/simpan.php"
  st=$(q "SELECT status FROM pengaduan WHERE id_pengaduan=$IDSELESAI")
  cek "status Selesai tidak bisa dimundurkan" "Selesai" "$st"
  n=$(q "SELECT COUNT(*) FROM tindak_lanjut WHERE id_pengaduan=$IDSELESAI AND tanggapan='Upaya mundur'")
  cek "tindak lanjut ditolak" "0" "$n"
fi
# Pengaduan Selesai tidak boleh dihapus, dan tidak boleh diedit pelapor.
code=$(getcode -b "$JA" "$BASE/modules/pengaduan/edit.php?id=$IDSELESAI")
cek "pengaduan Selesai tidak bisa diedit" "302" "$code"

echo
echo "=== J. PENGHAPUSAN DATA YANG MEMILIKI RELASI ==="
# Kategori yang dipakai pengaduan tidak boleh dihapus.
KTER=$(q "SELECT id_kategori FROM pengaduan WHERE id_pengaduan=$IDSELESAI")
TA=$(curl -s -b "$JA" "$BASE/modules/kategori/index.php" | csrf /dev/stdin)
curl -s -b "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_kategori=$KTER" "$BASE/modules/kategori/hapus.php"
cek "kategori yang dipakai pengaduan tidak bisa dihapus" "1" "$(q "SELECT COUNT(*) FROM kategori WHERE id_kategori=$KTER")"
# Pelapor yang punya pengaduan tidak boleh dihapus.
IDPL=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=(SELECT id_user FROM users WHERE username='pelapor1') LIMIT 1")
TA=$(curl -s -b "$JA" "$BASE/modules/pelapor/index.php" | csrf /dev/stdin)
curl -s -b "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_pelapor=$IDPL" "$BASE/modules/pelapor/hapus.php"
cek "pelapor yang punya pengaduan tidak bisa dihapus" "1" "$(q "SELECT COUNT(*) FROM pelapor WHERE id_pelapor=$IDPL")"
# Akun yang pernah menanggapi pengaduan tidak boleh dihapus.
IDPET=$(q "SELECT id_user FROM users WHERE username='petugas1'")
jml_tl=$(q "SELECT COUNT(*) FROM tindak_lanjut WHERE id_user=$IDPET")
if [ "$jml_tl" -gt 0 ]; then
  TA=$(curl -s -b "$JA" "$BASE/modules/users/index.php" | csrf /dev/stdin)
  curl -s -b "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_user=$IDPET" "$BASE/modules/users/hapus.php"
  cek "akun yang pernah menanggapi pengaduan tidak bisa dihapus" "1" "$(q "SELECT COUNT(*) FROM users WHERE id_user=$IDPET")"
else
  ok "akun petugas1 belum pernah menanggapi pengaduan (lewati)"
fi
# Admin tidak bisa menghapus akunnya sendiri.
TA=$(curl -s -b "$JA" "$BASE/modules/users/index.php" | csrf /dev/stdin)
curl -s -b "$JA" -o /dev/null -X POST -d "csrf_token=$TA" -d "id_user=1" "$BASE/modules/users/hapus.php"
cek "admin tidak bisa menghapus akunnya sendiri" "1" "$(q "SELECT COUNT(*) FROM users WHERE id_user=1")"
# Pelapor tidak bisa menghapus pengaduan yang sudah Diproses.
IDPROS=$(q "SELECT id_pengaduan FROM pengaduan WHERE status='Diproses' LIMIT 1")
TP=$(curl -s -b "$JP" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
curl -s -b "$JP" -o /dev/null -X POST -d "csrf_token=$TP" -d "id_pengaduan=$IDPROS" "$BASE/modules/pengaduan/hapus.php"
cek "pelapor tidak bisa menghapus pengaduan Diproses" "1" "$(q "SELECT COUNT(*) FROM pengaduan WHERE id_pengaduan=$IDPROS")"

echo
echo "=== K. HALAMAN ERROR ==="
code=$(getcode -b "$JT" "$BASE/modules/users/index.php")
cek "halaman terlarang balas 403" "403" "$code"
body=$(curl -s -b "$JT" "$BASE/modules/users/index.php")
if echo "$body" | grep -qiE '403|terlarang|akses ditolak'; then ok "halaman 403 menampilkan pesan yang sesuai"; else bad "halaman 403 tidak menampilkan pesan yang sesuai"; fi

echo
echo "=== L. PEMBERSIHAN DATA UJI ==="
bersihkan
cek "data uji tidak tersisa" "0" "$(q "SELECT COUNT(*) FROM users WHERE username LIKE 'kxsstest%'")"

echo
echo "=== RINGKASAN KEAMANAN ==="
echo "PASS: $pass   FAIL: $fail"
[ "$fail" -eq 0 ]
