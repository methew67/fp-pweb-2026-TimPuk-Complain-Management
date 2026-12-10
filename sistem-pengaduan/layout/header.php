<?php
/**
 * layout/header.php  [Anggota 1]
 * Membuka halaman: <head>, <body>, lalu memuat sidebar.php dan navbar.php.
 *
 * Halaman WAJIB mengisi dua variabel ini SEBELUM meng-include file ini:
 *   $judul       (string)  judul halaman: tampil di tab browser dan breadcrumb
 *   $menu_aktif  (string)  kunci menu sidebar yang disorot, contoh: 'dashboard'
 *
 * Urutan include di setiap halaman (penting!):
 *   1) config/koneksi.php dan config/helpers.php  (milik Anggota 3, bila sudah ada)
 *   2) layout/header.php
 *   3) isi halaman
 *   4) layout/footer.php
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

// Cadangan sementara. Jika koneksi.php milik Anggota 3 sudah di-include lebih dulu,
// bagian-bagian ini otomatis dilewati.
if (!defined('BASE_URL')) {
    define('BASE_URL', '');   // '' = situs berada di akar (php -S ... -t sistem-pengaduan)
}
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

// Data pengguna untuk sidebar/navbar. Kunci session disepakati dengan Anggota 3:
//   $_SESSION['id_user'], $_SESSION['nama_lengkap'], $_SESSION['role']
// TODO-HAPUS: fallback "?role=" di bawah hanya untuk pratinjau tampilan tanpa login.
// Hapus fallback-nya setelah login Anggota 3 berfungsi.
$role_valid = ['admin', 'petugas', 'pelapor'];
$role = $_SESSION['role'] ?? ($_GET['role'] ?? 'admin');
if (!in_array($role, $role_valid, true)) {
    $role = 'admin';
}
$nama_pengguna = $_SESSION['nama_lengkap'] ?? 'Pengguna Contoh';

$label_role = ['admin' => 'Administrator', 'petugas' => 'Petugas', 'pelapor' => 'Pelapor'][$role];

// Inisial untuk avatar (maks. 2 huruf dari 2 kata pertama nama)
$inisial = '';
foreach (array_slice(preg_split('/\s+/', trim($nama_pengguna)), 0, 2) as $kata) {
    $inisial .= strtoupper(substr($kata, 0, 1));
}

$judul      = $judul      ?? 'Halaman';
$menu_aktif = $menu_aktif ?? '';
$aset       = BASE_URL . '/assets/admin';   // akar aset template admin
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
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">

  <script src="<?= $aset ?>/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
  <script src="<?= $aset ?>/assets/js/admin.js" defer></script>
</head>
<body class="td-page td-admin" data-page="<?= e($menu_aktif) ?>">
  <a class="skip-link" href="#main-content">Lewati ke konten</a>
  <noscript><div class="no-js-note">Aktifkan JavaScript agar semua fitur halaman ini berfungsi.</div></noscript>
<?php
require __DIR__ . '/sidebar.php';
require __DIR__ . '/navbar.php';
