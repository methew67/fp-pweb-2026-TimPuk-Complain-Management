<?php
// error-403.php  [Anggota 1]
// Dipakai halaman modul saat akses ditolak:
//   http_response_code(403); require __DIR__ . '/../../error-403.php'; exit;
$page_title = 'Akses Ditolak';
require_once __DIR__ . '/layout/header.php';
require_once __DIR__ . '/layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <section class="panel empty-state" style="max-width: 560px; margin: 48px auto;">
      <p style="font-size: 56px; font-weight: 800; margin: 0;">403</p>
      <h1 style="font-size: 24px;">Akses ditolak</h1>
      <p>Kamu tidak memiliki izin untuk membuka halaman ini.</p>
      <a class="btn td-button td-button--primary" href="<?= e(BASE_URL) ?>/modules/dashboard/index.php">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke dashboard
      </a>
    </section>
  </main>
  <?php require_once __DIR__ . '/layout/footer.php'; ?>
</div>