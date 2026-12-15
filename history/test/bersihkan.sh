#!/usr/bin/env bash
# Pembersihan data pengujian.
#
# Prinsip: HANYA menghapus data yang ID-nya dicatat oleh skrip uji (file .uji_ids).
# Data demo dan data pengguna asli tidak pernah ikut terhapus karena tidak
# pernah dicatat di sini.
#
# Dipakai dengan: source history/test/bersihkan.sh

REPO="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
MYSQL="/c/xampp/mysql/bin/mysql.exe -u root -h 127.0.0.1 -P 3306 complaintrack -N -B -e"
IDS="$REPO/history/test/.uji_ids"
UPLOAD="$REPO/sistem-pengaduan/uploads/lampiran"

q() { $MYSQL "$1" 2>/dev/null; }

# catat <tipe> <id>   tipe: pengaduan | pelapor | pengguna
catat() {
    [ -z "$2" ] && return 0
    echo "$1 $2" >> "$IDS"
}

# Catat semua pengaduan milik seorang pelapor (dipakai setelah registrasi).
catat_pengaduan_pelapor() {
    local idpel="$1" id
    for id in $(q "SELECT id_pengaduan FROM pengaduan WHERE id_pelapor=$idpel"); do
        catat pengaduan "$id"
    done
}

hapus_pengaduan() {
    local id="$1" lamp
    [ -z "$id" ] && return 0
    lamp=$(q "SELECT lampiran FROM pengaduan WHERE id_pengaduan=$id")
    if [ -n "$lamp" ] && [ -f "$UPLOAD/$lamp" ]; then
        rm -f "$UPLOAD/$lamp"
    fi
    q "DELETE FROM pengaduan WHERE id_pengaduan=$id"
}

hapus_pengguna() {
    local iduser="$1" idpel idpg
    [ -z "$iduser" ] && return 0
    idpel=$(q "SELECT id_pelapor FROM pelapor WHERE id_user=$iduser")
    for idpg in $(q "SELECT id_pengaduan FROM pengaduan WHERE id_pelapor=$idpel"); do
        hapus_pengaduan "$idpg"
    done
    q "DELETE FROM pelapor WHERE id_user=$iduser"
    q "DELETE FROM users WHERE id_user=$iduser"
}

# Membersihkan semua data yang tercatat. Aman dipanggil berulang kali.
bersihkan() {
    if [ ! -f "$IDS" ]; then
        echo "  (tidak ada data uji yang tercatat)"
        return 0
    fi
    local n=0
    while read -r tipe id; do
        case "$tipe" in
            pengaduan) hapus_pengaduan "$id"; n=$((n+1)) ;;
            pelapor)   hapus_pengguna "$(q "SELECT id_user FROM pelapor WHERE id_pelapor=$id")"; n=$((n+1)) ;;
            pengguna)  hapus_pengguna "$id"; n=$((n+1)) ;;
        esac
    done < "$IDS"
    rm -f "$IDS"
    echo "  ($n entri data uji dibersihkan)"
}

# Hapus pengaduan sementara yang dibuat langsung lewat SQL (mis. CT-2099-*).
hapus_kode_pola() {
    local pola="$1" id
    for id in $(q "SELECT id_pengaduan FROM pengaduan WHERE kode_pengaduan LIKE '$pola'"); do
        hapus_pengaduan "$id"
    done
}
