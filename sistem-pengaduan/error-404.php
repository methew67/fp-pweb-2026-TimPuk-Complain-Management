<?php
// error-404.php  [Anggota 1]
// Dipakai halaman modul saat data tidak ditemukan:
//   http_response_code(404); require __DIR__ . '/../../error-404.php'; exit;
$page_title = 'Halaman Tidak Ditemukan';
require_once __DIR__ . '/layout/header.php';
require_once __DIR__ . '/layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <section class="panel empty-state" style="max-width: 560px; margin: 48px auto;">
      <p style="font-size: 56px; font-weight: 800; margin: 0;">404</p>
      <h1 style="font-size: 24px;">Halaman tidak ditemukan</h1>
      <p>Halaman atau data yang kamu cari tidak ada atau sudah dihapus.</p>
      <a class="btn td-button td-button--primary" href="<?= e(BASE_URL) ?>/modules/dashboard/index.php">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke dashboard
      </a>
    </section>
  </main>
  <?php require_once __DIR__ . '/layout/footer.php'; ?>
</div>