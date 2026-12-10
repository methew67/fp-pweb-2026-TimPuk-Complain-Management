<?php
/**
 * layout/auth_header.php  [Anggota 1]
 * Pembuka halaman tanpa sidebar (login, registrasi). Pasangannya: auth_footer.php.
 *
 * Isi $judul sebelum meng-include file ini.
 * Opsional: $layout_panjang = true untuk form yang panjang (registrasi).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

// Cadangan sementara (dilewati otomatis jika koneksi.php Anggota 3 sudah di-include lebih dulu)
if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

$judul          = $judul ?? 'Masuk';
$layout_panjang = $layout_panjang ?? false;
$aset           = BASE_URL . '/assets/admin';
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
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/kit.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">

  <script src="<?= $aset ?>/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
  <script src="<?= $aset ?>/assets/js/admin.js" defer></script>
</head>
<body class="td-page td-admin standalone-page auth-page">
  <a class="skip-link" href="#main-content">Lewati ke konten</a>
  <noscript><div class="no-js-note">Aktifkan JavaScript agar semua fitur halaman ini berfungsi.</div></noscript>
  <main id="main-content" tabindex="-1">
    <div class="auth-layout<?= $layout_panjang ? ' auth-layout--long' : '' ?>">
      <section class="auth-main">
        <header class="auth-header">
          <a class="kit-brand" href="<?= BASE_URL ?>/index.php" aria-label="ComplainTrack, ke beranda">
            <span class="kit-brand-mark" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
            <span>Complain<span class="kit-brand-dot">Track</span></span>
          </a>
          <a class="text-link" href="<?= BASE_URL ?>/index.php">
            Kembali ke beranda <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
          </a>
        </header>
        <div class="auth-content">