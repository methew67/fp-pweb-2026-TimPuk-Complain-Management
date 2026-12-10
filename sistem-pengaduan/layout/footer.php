<?php
/**
 * layout/footer.php  [Anggota 1]
 * Menutup <main>, <div class="app-frame">, memuat skrip, lalu menutup halaman.
 *
 * Opsional: halaman boleh mengisi $skrip_tambahan (string HTML <script>)
 * SEBELUM meng-include file ini, mis. untuk Chart.js di dashboard.
 */
?>
    </main>
    <footer class="app-footer">
      <span>© <?= date('Y') ?> ComplainTrack. Dibuat oleh TimPuk.</span>
      <nav aria-label="Footer"><span>Pemrograman Web</span></nav>
    </footer>
  </div>

  <div class="toast-region" id="toast-region" role="status" aria-live="polite" aria-atomic="false"></div>

  <script src="<?= BASE_URL ?>/assets/js/app.js" defer></script>
<?= $skrip_tambahan ?? '' ?>
</body>
</html>
