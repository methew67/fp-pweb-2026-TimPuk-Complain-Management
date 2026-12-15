#!/usr/bin/env bash
# Menjalankan seluruh perkakas uji ComplainTrack berurutan.
#
# Prasyarat:
#   - MariaDB/MySQL XAMPP aktif di 127.0.0.1:3306 (database `complaintrack` sudah di-seed)
#   - PHP CLI tersedia di PATH
#   - (opsional) Chrome listening di --remote-debugging-port=9222 untuk pengujian visual
#
# Jalankan: bash history/test/jalankan_semua.sh
# Lewati pengujian visual: bash history/test/jalankan_semua.sh --tanpa-visual

cd "$(dirname "$0")/../.." || exit 1
BASE="http://127.0.0.1:8080"
TMP="history/test"
VISUAL=1
[ "$1" = "--tanpa-visual" ] && VISUAL=0

total_fail=0
jalankan() { # jalankan <label> <perintah...>
  local label="$1"; shift
  echo
  echo "############################################################"
  echo "# $label"
  echo "############################################################"
  "$@"
  local kode=$?
  if [ $kode -ne 0 ]; then
    total_fail=$((total_fail+1))
    echo ">>> $label GAGAL (kode keluar $kode)"
  fi
  return 0
}

echo "== PHP lint =="
jumlah=0
for f in $(find sistem-pengaduan history/test -name '*.php'); do
  php -l "$f" > /dev/null 2>&1 || { echo "SYNTAX ERROR: $f"; php -l "$f"; jumlah=$((jumlah+1)); }
done
echo "Berkas PHP diperiksa: $(find sistem-pengaduan history/test -name '*.php' | wc -l), bermasalah: $jumlah"
[ "$jumlah" -eq 0 ] || total_fail=$((total_fail+1))

# Server uji
if ! curl -s -o /dev/null --max-time 3 "$BASE/index.php"; then
  echo
  echo "Server uji belum jalan. Menjalankan: php -S 127.0.0.1:8080 -t sistem-pengaduan"
  (php -S 127.0.0.1:8080 -t sistem-pengaduan > "$TMP/server.log" 2>&1 &)
  sleep 2
fi

jalankan "Pemeriksa statis bind_param" php history/test/cek_bind_param.php
jalankan "Smoke test"        bash history/test/smoke.sh
jalankan "Fungsional 1"      bash history/test/fungsional.sh
jalankan "Fungsional 2"      bash history/test/fungsional2.sh
jalankan "Keamanan"          bash history/test/keamanan.sh

if [ "$VISUAL" -eq 1 ]; then
  if curl -s --max-time 3 http://127.0.0.1:9222/json/version > /dev/null 2>&1; then
    jalankan "Visual" node history/test/visual.js
  else
    echo
    echo ">>> Pengujian visual dilewati: Chrome tidak listening di 127.0.0.1:9222"
  fi
fi

echo
echo "== Keadaan database setelah pengujian =="
/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e \
  "SELECT 'kategori', COUNT(*) FROM kategori UNION SELECT 'pelapor', COUNT(*) FROM pelapor UNION SELECT 'pengaduan', COUNT(*) FROM pengaduan UNION SELECT 'tindak_lanjut', COUNT(*) FROM tindak_lanjut UNION SELECT 'users', COUNT(*) FROM users;"

echo
if [ "$total_fail" -eq 0 ]; then
  echo "SEMUA KELOMPOK UJI LOLOS"
else
  echo "$total_fail KELOMPOK UJI GAGAL"
fi
exit "$total_fail"
