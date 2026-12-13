<?php
/**
 * layout/publik_footer.php  [Anggota 1]
 * Penutup halaman PUBLIK: footer situs, skrip, </body></html>.
 * Dipanggil setelah </main> pada landing page dan cek status.
 */
?>
  <footer class="site-footer td-container">
    <div class="footer-main">
      <a class="brand" href="<?= BASE_URL ?>/index.php" aria-label="ComplainTrack, ke beranda">
        <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-check"></i></span>
        <span>Complain<span class="brand-dot">Track</span></span>
      </a>
      <p>Pengaduan tercatat. Penanganan terlihat.</p>
      <nav aria-label="Navigasi footer">
        <a href="<?= BASE_URL ?>/index.php">Beranda</a>
        <a href="<?= BASE_URL ?>/modules/publik/cek-status.php">Cek Status</a>
        <a href="<?= BASE_URL ?>/modules/auth/login.php">Masuk</a>
        <a href="<?= BASE_URL ?>/modules/auth/register.php">Daftar</a>
      </nav>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> ComplainTrack. Dibuat oleh TimPuk.</span>
      <span>Sistem Informasi Manajemen Pengaduan &amp; Aspirasi</span>
    </div>
  </footer>

  <script src="<?= BASE_URL ?>/assets/js/app.js" defer></script>
</body>
</html>