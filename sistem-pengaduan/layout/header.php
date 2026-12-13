<?php
/**
 * layout/header.php  [Anggota 1]
 * Membuka halaman: <head> dan <body>. Sidebar dan navbar di-include terpisah.
 *
 * POLA HALAMAN PANEL (dipakai semua halaman setelah login):
 *
 *   <?php
 *   require_once __DIR__ . '/../../config/koneksi.php';    // Anggota 3
 *   require_once __DIR__ . '/../../config/helpers.php';    // Anggota 3
 *   wajib_login();
 *   $page_title = 'Judul Halaman';        // tampil di tab browser dan breadcrumb
 *   require_once __DIR__ . '/../../layout/header.php';
 *   require_once __DIR__ . '/../../layout/sidebar.php';
 *   ?>
 *   <div class="app-frame">
 *     <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
 *     <main class="main-content" id="main-content" tabindex="-1">
 *       ... isi halaman ...
 *     </main>
 *     <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
 *   </div>
 *
 * Opsional: $skrip_tambahan (string HTML <script>) diisi SEBELUM footer.php.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

// Cadangan sementara (dilewati otomatis jika koneksi.php / helpers.php sudah di-include lebih dulu)
if (!defined('BASE_URL')) {
    define('BASE_URL', '');   // '' = situs berada di akar (php -S ... -t sistem-pengaduan)
}
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}
if (!function_exists('tanggal_indo')) {
    // 2026-12-10 atau 2026-12-10 08:30:00  →  10 Des 2026
    function tanggal_indo($tanggal)
    {
        $waktu = strtotime((string) $tanggal);
        if (!$waktu) {
            return '-';
        }
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
    }
}

// Data pengguna untuk sidebar/navbar. Format session mengikuti kode modul pengaduan:
//   $_SESSION['user'] = ['id_user' => ..., 'nama_lengkap' => ..., 'role' => 'admin|petugas|pelapor']
// TODO-HAPUS: fallback "?role=" hanya untuk pratinjau tampilan tanpa login.
// Hapus bagian ($_GET['role'] ?? 'admin') setelah login Anggota 3 berfungsi.
$role = $_SESSION['user']['role'] ?? $_SESSION['role'] ?? ($_GET['role'] ?? 'admin');
if (!in_array($role, ['admin', 'petugas', 'pelapor'], true)) {
    $role = 'admin';
}
$nama_pengguna = $_SESSION['user']['nama_lengkap'] ?? $_SESSION['nama_lengkap'] ?? 'Pengguna Contoh';
$label_role    = ['admin' => 'Administrator', 'petugas' => 'Petugas', 'pelapor' => 'Pelapor'][$role];

// Inisial untuk avatar (maks. 2 huruf dari 2 kata pertama nama)
$inisial = '';
foreach (array_slice(preg_split('/\s+/', trim($nama_pengguna)), 0, 2) as $kata) {
    $inisial .= strtoupper(substr($kata, 0, 1));
}

// Judul halaman: boleh diisi lewat $page_title (pola baru) atau $judul
$judul = $page_title ?? $judul ?? 'Halaman';

// Menu sidebar yang disorot: otomatis dari alamat halaman, kecuali $menu_aktif diisi manual
if (empty($menu_aktif)) {
    $menu_aktif = '';
    $alamat = $_SERVER['SCRIPT_NAME'] ?? '';
    foreach (['dashboard', 'pengaduan', 'tindak-lanjut', 'pelapor', 'kategori', 'users', 'profil'] as $kunci) {
        if (strpos($alamat, "/modules/$kunci/") !== false) {
            $menu_aktif = ($kunci === 'tindak-lanjut') ? 'pengaduan' : $kunci;
            break;
        }
    }
    if ($menu_aktif === 'pengaduan' && $role === 'pelapor' && substr($alamat, -10) === 'tambah.php') {
        $menu_aktif = 'pengaduan-baru';
    }
}
$aset = BASE_URL . '/assets/admin';   // akar aset template admin
?>
<!doctype html>
<html lang="id" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#2855e8">
  <title><?= e($judul) ?> | ComplainTrack</title>
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/img/favicon.svg">
  <link rel="preload" href="<?= $aset ?>/assets/fonts/plus-jakarta-sans/PlusJakartaSans-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= $aset ?>/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/vendor-icons.min.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/action-icons.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/design-system.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/admin.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/helpdesk.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">

  <script src="<?= $aset ?>/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
  <script src="<?= $aset ?>/assets/js/admin.js" defer></script>
</head>
<body class="td-page td-admin" data-page="<?= e($menu_aktif) ?>">
  <a class="skip-link" href="#main-content">Lewati ke konten</a>
  <noscript><div class="no-js-note">Aktifkan JavaScript agar semua fitur halaman ini berfungsi.</div></noscript>