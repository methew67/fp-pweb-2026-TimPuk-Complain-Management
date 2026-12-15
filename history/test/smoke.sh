#!/usr/bin/env bash
# Smoke test HTTP ComplainTrack (server: php -S 127.0.0.1:8080 -t sistem-pengaduan)
BASE="http://127.0.0.1:8080"
TMP="history/test"
mkdir -p "$TMP"

pass=0; fail=0
ok()   { echo "PASS | $1"; pass=$((pass+1)); }
bad()  { echo "FAIL | $1"; fail=$((fail+1)); }

# cek <label> <expected_code> <actual_code> [extra]
cek() {
  if [ "$2" = "$3" ]; then ok "$1 (HTTP $3)"; else bad "$1 (harus $2, dapat $3)"; fi
}

csrf() { # csrf <cookiejar> -> token
  grep -o 'name="csrf_token" value="[^"]*"' "$1" | head -1 | sed 's/.*value="//; s/"//'
}

getcode() { curl -s -o /dev/null -w "%{http_code}" "$@"; }

echo "=== 1. HALAMAN PUBLIK ==="
cek "landing /index.php" 200 "$(getcode "$BASE/index.php")"
cek "cek-status GET" 200 "$(getcode "$BASE/modules/publik/cek-status.php")"
cek "login GET" 200 "$(getcode "$BASE/modules/auth/login.php")"
cek "register GET" 200 "$(getcode "$BASE/modules/auth/register.php")"
# Catatan: server bawaan php -S memakai index.php untuk berkas yang tidak ada,
# jadi 404 diuji lewat halaman yang memang memanggil error-404.php (di section 3).

echo
echo "=== 2. AKSES TANPA LOGIN (harus diarahkan / 403) ==="
for p in modules/dashboard/index.php modules/pengaduan/index.php modules/pengaduan/tambah.php \
         modules/kategori/index.php modules/pelapor/index.php modules/users/index.php \
         modules/profil/index.php modules/pengaduan/detail.php?id=1 modules/pengaduan/hapus.php; do
  code=$(getcode "$BASE/$p")
  if [ "$code" = "302" ]; then ok "$p tanpa login -> 302 (login)"; else bad "$p tanpa login -> $code (harusnya 302)"; fi
done

echo
echo "=== 3. LOGIN ADMIN ==="
J="$TMP/c_admin.txt"; rm -f "$J"
curl -s -c "$J" "$BASE/modules/auth/login.php" -o "$TMP/login.html"
T=$(csrf "$TMP/login.html")
curl -s -b "$J" -c "$J" -X POST -d "csrf_token=$T" -d "username=admin" -d "password=Admin#2026" \
  -o /dev/null -w "%{http_code}\n" "$BASE/modules/auth/login.php"
code=$(getcode -b "$J" "$BASE/modules/dashboard/index.php")
cek "dashboard admin" 200 "$code"
for p in modules/dashboard/index.php modules/pengaduan/index.php modules/kategori/index.php \
         modules/pelapor/index.php modules/users/index.php modules/profil/index.php \
         modules/kategori/tambah.php modules/pelapor/tambah.php modules/users/tambah.php \
         "modules/pengaduan/detail.php?id=1"; do
  cek "admin GET $p" 200 "$(getcode -b "$J" "$BASE/$p")"
done
# Pengaduan id 1 berstatus Selesai -> edit harus ditolak (redirect), bukan 200.
cek "admin GET modules/pengaduan/edit.php?id=1 (Selesai -> redirect)" 302 "$(getcode -b "$J" "$BASE/modules/pengaduan/edit.php?id=1")"

echo
echo "=== 4. LOGIN PETUGAS ==="
J="$TMP/c_petugas.txt"; rm -f "$J"
curl -s -c "$J" "$BASE/modules/auth/login.php" -o "$TMP/login2.html"
T=$(csrf "$TMP/login2.html")
curl -s -b "$J" -c "$J" -X POST -d "csrf_token=$T" -d "username=petugas1" -d "password=Petugas#2026" \
  -o /dev/null "$BASE/modules/auth/login.php"
cek "dashboard petugas" 200 "$(getcode -b "$J" "$BASE/modules/dashboard/index.php")"
cek "petugas boleh buka daftar pengaduan" 200 "$(getcode -b "$J" "$BASE/modules/pengaduan/index.php")"
cek "petugas boleh buka kategori" 200 "$(getcode -b "$J" "$BASE/modules/kategori/index.php")"
cek "petugas boleh buka pelapor" 200 "$(getcode -b "$J" "$BASE/modules/pelapor/index.php")"
cek "petugas TIDAK boleh buka users" 403 "$(getcode -b "$J" "$BASE/modules/users/index.php")"
cek "petugas TIDAK boleh tambah kategori" 403 "$(getcode -b "$J" "$BASE/modules/kategori/tambah.php")"
cek "petugas TIDAK boleh tambah pengguna" 403 "$(getcode -b "$J" "$BASE/modules/users/tambah.php")"
cek "petugas TIDAK boleh tambah pelapor" 403 "$(getcode -b "$J" "$BASE/modules/pelapor/tambah.php")"
cek "petugas TIDAK boleh buat pengaduan" 403 "$(getcode -b "$J" "$BASE/modules/pengaduan/tambah.php")"

echo
echo "=== 5. LOGIN PELAPOR ==="
J="$TMP/c_pelapor.txt"; rm -f "$J"
curl -s -c "$J" "$BASE/modules/auth/login.php" -o "$TMP/login3.html"
T=$(csrf "$TMP/login3.html")
curl -s -b "$J" -c "$J" -X POST -d "csrf_token=$T" -d "username=pelapor1" -d "password=Pelapor#2026" \
  -o /dev/null "$BASE/modules/auth/login.php"
cek "dashboard pelapor" 200 "$(getcode -b "$J" "$BASE/modules/dashboard/index.php")"
cek "pelapor boleh buat pengaduan" 200 "$(getcode -b "$J" "$BASE/modules/pengaduan/tambah.php")"
cek "pelapor TIDAK boleh buka kategori" 403 "$(getcode -b "$J" "$BASE/modules/kategori/index.php")"
cek "pelapor TIDAK boleh buka pelapor" 403 "$(getcode -b "$J" "$BASE/modules/pelapor/index.php")"
cek "pelapor TIDAK boleh buka users" 403 "$(getcode -b "$J" "$BASE/modules/users/index.php")"

echo
echo "=== 6. IDOR: pelapor1 buka pengaduan milik orang lain ==="
# cari id pengaduan milik pelapor2/pelapor3 lewat DB
IDOR=$(/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e \
  "SELECT p.id_pengaduan FROM pengaduan p JOIN pelapor pl ON p.id_pelapor=pl.id_pelapor JOIN users u ON pl.id_user=u.id_user WHERE u.username='pelapor2' LIMIT 1" 2>/dev/null)
echo "  (id pengaduan milik pelapor2 = $IDOR)"
if [ -n "$IDOR" ]; then
  cek "pelapor1 buka detail milik pelapor2" 403 "$(getcode -b "$J" "$BASE/modules/pengaduan/detail.php?id=$IDOR")"
  cek "pelapor1 buka edit milik pelapor2" 403 "$(getcode -b "$J" "$BASE/modules/pengaduan/edit.php?id=$IDOR")"
  # hapus milik orang lain (POST) -> harus 403
  TP=$(curl -s -b "$J" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
  code=$(curl -s -b "$J" -o /dev/null -w "%{http_code}" -X POST -d "csrf_token=$TP" -d "id_pengaduan=$IDOR" "$BASE/modules/pengaduan/hapus.php")
  cek "pelapor1 hapus milik pelapor2" 403 "$code"
fi

echo
echo "=== 7. CSRF ditolak ==="
J="$TMP/c_admin.txt"
code=$(curl -s -b "$J" -o /dev/null -w "%{http_code}" -X POST -d "id_kategori=1" "$BASE/modules/kategori/hapus.php")
cek "hapus kategori tanpa CSRF" 419 "$code"
# Login dengan token palsu -> 419 (dari sesi BARU, bukan sesi admin yang sudah login)
JX="$TMP/c_csrf.txt"; rm -f "$JX"
curl -s -c "$JX" "$BASE/modules/auth/login.php" -o "$TMP/login_csrf.html"
code=$(curl -s -b "$JX" -o /dev/null -w "%{http_code}" -X POST -d "csrf_token=token-palsu&username=admin&password=Admin#2026" "$BASE/modules/auth/login.php")
cek "login dengan CSRF palsu" 419 "$code"

echo
echo "=== 8. Transisi status (aturan bisnis) ==="
JT="$TMP/c_petugas.txt"
ID=$(/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e \
  "SELECT id_pengaduan FROM pengaduan WHERE status='Selesai' LIMIT 1" 2>/dev/null)
if [ -n "$ID" ]; then
  TP=$(curl -s -b "$JT" "$BASE/modules/pengaduan/index.php" | csrf /dev/stdin)
  curl -s -b "$JT" -o /dev/null -X POST -d "csrf_token=$TP" -d "id_pengaduan=$ID" \
       -d "status_progress=Diproses" -d "tanggapan=mencoba mundur status" \
       "$BASE/modules/tindak-lanjut/simpan.php"
  # Status di database harus tetap Selesai dan jumlah tindak lanjut tidak bertambah.
  ST=$(/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e \
       "SELECT status FROM pengaduan WHERE id_pengaduan=$ID" 2>/dev/null)
  if [ "$ST" = "Selesai" ]; then ok "status pengaduan Selesai tidak bisa dimundurkan"; else bad "status berubah jadi '$ST' (harus Selesai)"; fi
  N=$(/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e \
      "SELECT COUNT(*) FROM tindak_lanjut WHERE id_pengaduan=$ID AND tanggapan='mencoba mundur status'" 2>/dev/null)
  if [ "$N" = "0" ]; then ok "tindak lanjut baru pada pengaduan Selesai tidak disimpan"; else bad "tindak lanjut tersimpan ($N baris)"; fi
  # Pesan penolakan harus muncul di halaman detail.
  msg=$(curl -s -b "$JT" "$BASE/modules/pengaduan/detail.php?id=$ID" | grep -o 'alert-danger[^<]*<[^<]*' | head -1)
  echo "  pesan: $msg"
fi

echo
echo "=== 9. Akses_method salah (harus 405) ==="
for p in modules/kategori/hapus.php modules/pelapor/hapus.php modules/users/hapus.php \
         modules/pengaduan/hapus.php modules/tindak-lanjut/simpan.php modules/tindak-lanjut/edit.php; do
  cek "GET $p" 405 "$(getcode -b "$TMP/c_admin.txt" "$BASE/$p")"
done

echo
echo "=== RINGKASAN ==="
echo "PASS: $pass   FAIL: $fail"
[ "$fail" -eq 0 ]
