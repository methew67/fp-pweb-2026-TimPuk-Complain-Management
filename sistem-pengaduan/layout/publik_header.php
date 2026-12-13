<?php
/**
 * layout/publik_header.php  [Anggota 1]
 * Pembuka halaman PUBLIK (landing page, cek status): <head>, <body>, dan header situs.
 * Pasangannya: publik_footer.php. Halaman memakai gaya template "front".
 *
 * Isi variabel ini SEBELUM meng-include file ini:
 *   $page_title  judul tab browser, mis. 'Cek Status Pengaduan'
 *   $nav_aktif   'beranda' atau 'cek-status' (menu yang ditandai aktif)
 *
 * Halaman menulis <main> sendiri, lalu menutup dengan publik_footer.php.
 */
if (!defined('BASE_URL')) {
    define('BASE_URL', '');
}
if (!function_exists('e')) {
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

$page_title = $page_title ?? 'ComplainTrack';
$nav_aktif  = $nav_aktif ?? '';
$aset       = BASE_URL . '/assets/front';   // akar aset template front
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#2855e8">
  <meta name="description" content="ComplainTrack: sampaikan pengaduan dan aspirasi, lalu pantau penanganannya dari Menunggu hingga Selesai.">
  <title><?= e($page_title) ?> | ComplainTrack</title>
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/img/favicon.svg">
  <link rel="preload" href="<?= $aset ?>/assets/fonts/plus-jakarta-sans/PlusJakartaSans-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= $aset ?>/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/vendor-icons.min.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/action-icons.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/design-system.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/home.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/home-refinements.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/custom.css">
</head>
<body class="td-page">
  <a class="skip-link" href="#main-content">Lewati ke konten</a>
  <header class="site-header fixed-top">
    <div class="td-container header-inner">
      <a class="brand" href="<?= BASE_URL ?>/index.php" aria-label="ComplainTrack, ke beranda">
        <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
        <span>Complain<span class="brand-dot">Track</span></span>
      </a>
      <span class="header-label">Layanan Pengaduan &amp; Aspirasi</span>
      <button class="menu-toggle" id="site-menu-toggle" type="button"
              aria-controls="site-navigation" aria-expanded="false" aria-label="Buka navigasi">
        <span></span><span></span>
      </button>
      <nav class="site-navigation" id="site-navigation" aria-label="Navigasi utama">
        <a href="<?= BASE_URL ?>/index.php"<?= $nav_aktif === 'beranda' ? ' aria-current="page"' : '' ?>>Beranda</a>
        <a href="<?= BASE_URL ?>/modules/publik/cek-status.php"<?= $nav_aktif === 'cek-status' ? ' aria-current="page"' : '' ?>>Cek Status</a>
        <a href="<?= BASE_URL ?>/index.php#faq">FAQ</a>
        <span class="nav-divider" aria-hidden="true"></span>
        <span class="nav-actions">
          <a class="btn td-button td-button--secondary nav-signin" href="<?= BASE_URL ?>/modules/auth/login.php">
            <i class="icon fa-solid fa-right-to-bracket" aria-hidden="true"></i> Masuk
          </a>
          <a class="btn td-button td-button--primary nav-contact" href="<?= BASE_URL ?>/modules/auth/register.php">
            Daftar Pelapor
          </a>
        </span>
      </nav>
    </div>
  </header>