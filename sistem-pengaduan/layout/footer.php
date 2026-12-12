<?php
/**
 * layout/footer.php  [Anggota 1]
 * Footer + wadah toast + skrip. Dipanggil DI DALAM <div class="app-frame">,
 * setelah </main>. Halaman yang menutup </div> dan menaruh modal/skrip
 * SETELAH footer tetap berada di dalam <body>, karena </body></html>
 * baru ditulis di akhir eksekusi (lihat register_shutdown_function di bawah).
 *
 * Opsional: halaman boleh mengisi $skrip_tambahan (string HTML <script>)
 * SEBELUM meng-include file ini, mis. untuk Chart.js di dashboard.
 */
?>
    <footer class="app-footer">
      <span>© <?= date('Y') ?> ComplainTrack. Dibuat oleh TimPuk.</span>
      <nav aria-label="Footer"><span>Pemrograman Web</span></nav>
    </footer>

    <div class="toast-region" id="toast-region" role="status" aria-live="polite" aria-atomic="false"></div>

    <script src="<?= BASE_URL ?>/assets/js/app.js" defer></script>
<?= $skrip_tambahan ?? '' ?>
<?php
register_shutdown_function(function () {
    echo "\n</body>\n</html>\n";
});