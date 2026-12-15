<?php
/**
 * config/koneksi.php
 * Koneksi MySQLi dan BASE_URL. Semua halaman yang butuh data memuat file ini.
 */

require_once __DIR__ . '/helpers.php';

$konfigurasi = require __DIR__ . '/env.php';

date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        $konfigurasi['DB_HOST'],
        $konfigurasi['DB_USER'],
        $konfigurasi['DB_PASS'],
        $konfigurasi['DB_NAME'],
        (int) $konfigurasi['DB_PORT']
    );
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $kesalahan) {
    http_response_code(500);
    exit(
        '<h1>Database tidak tersedia</h1>'
        . '<p>Periksa konfigurasi di <code>config/env.php</code>, lalu pastikan database '
        . '<code>' . e($konfigurasi['DB_NAME']) . '</code> sudah di-import.</p>'
    );
}
