<?php
/**
 * layout/navbar.php  [Anggota 1]
 * Bilah atas (topbar). Sekaligus MEMBUKA <div class="app-frame"> dan <main>;
 * keduanya ditutup di footer.php.
 */
?>
  <div class="app-frame">
    <header class="topbar">
      <button class="btn icon-button mobile-menu" id="menu-toggle" type="button"
              aria-controls="application-nav" aria-expanded="false" aria-label="Buka navigasi">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
      <div class="topbar-breadcrumb">
        <span>ComplainTrack</span>
        <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
        <strong><?= e($judul) ?></strong>
      </div>
      <div class="topbar-actions">
        <a href="<?= BASE_URL ?>/modules/profil/index.php" class="avatar avatar--lavender"
           aria-label="Profil <?= e($nama_pengguna) ?>"><?= e($inisial) ?></a>
      </div>
    </header>
    <main class="main-content" id="main-content" tabindex="-1">
