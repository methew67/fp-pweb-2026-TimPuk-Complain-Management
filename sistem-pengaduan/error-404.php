<?php
// error-404.php
// Halaman mandiri untuk data atau halaman yang tidak ditemukan.
// Dipakai dari modul:
//   http_response_code(404); require __DIR__ . '/../../error-404.php'; exit;
// Markup mengikuti template/admin/error-404.html (kelas & CSS sudah ada di template).

require_once __DIR__ . '/config/helpers.php';

$aset = BASE_URL . '/assets/admin';
?>
<!doctype html>
<html lang="id" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Halaman ComplainTrack yang tidak ditemukan.">
  <meta name="theme-color" content="#2855e8">
  <title>404 — Halaman tidak ditemukan | ComplainTrack</title>
  <link rel="icon" href="<?= BASE_URL ?>/assets/img/favicon.svg">
  <link rel="preload" href="<?= $aset ?>/assets/fonts/plus-jakarta-sans/PlusJakartaSans-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= $aset ?>/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/vendor-icons.min.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/action-icons.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/design-system.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/admin.css">
  <link rel="stylesheet" href="<?= $aset ?>/assets/css/kit.css">
  <script src="<?= $aset ?>/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
  <script src="<?= $aset ?>/assets/js/admin.js" defer></script>
  <script src="<?= $aset ?>/assets/js/kit.js" defer></script>
</head>
<body class="td-page td-admin standalone-page error-page" data-page="error-404">
  <a class="skip-link" href="#main-content">Lewati ke konten</a>
  <noscript><div class="no-js-note">Anda tetap dapat menjelajah halaman. Aktifkan JavaScript untuk memakai interaksi dan formulir.</div></noscript>
  <main id="main-content" tabindex="-1"><div class="error-layout"><header class="error-header"><a class="kit-brand" href="<?= BASE_URL ?>/modules/dashboard/index.php" aria-label="Beranda ComplainTrack"><span class="kit-brand-mark" aria-hidden="true">C</span><span>Complain<span class="kit-brand-dot">.</span>Track</span></a><a href="<?= BASE_URL ?>/modules/dashboard/index.php" class="text-link">Ke dasbor <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a></header><div class="error-main"><div class="error-art error-art--404" aria-hidden="true"><span class="error-code">404</span><span class="error-bubble"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span><span class="error-art-orbit"></span><span class="error-art-star">✦</span><span class="error-art-note">Sedikit tersesat.</span></div><div class="error-copy"><span class="status status--blue">Error 404</span><h1>Sedikit keluar jalur.</h1><p>Halaman atau data yang Anda cari tidak ada. Mungkin sudah dipindahkan, atau tautannya perlu diperiksa lagi.</p><div class="form-actions"><a href="<?= BASE_URL ?>/modules/dashboard/index.php" class="btn td-button td-button--primary"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali ke dasbor</a><a href="<?= BASE_URL ?>/modules/pengaduan/index.php" class="btn td-button td-button--secondary">Lihat daftar pengaduan</a></div></div></div><footer class="error-footer"><span>© <?= date('Y') ?> ComplainTrack</span><span>Selalu ada jalan keluar.</span><a href="<?= BASE_URL ?>/modules/dashboard/index.php">Kembali ke dasbor</a></footer></div></main>
  <div class="toast-region" id="toast-region" role="status" aria-live="polite" aria-atomic="false"></div>
</body>
</html>
