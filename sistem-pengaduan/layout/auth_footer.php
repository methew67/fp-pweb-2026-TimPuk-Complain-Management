<?php
/**
 * layout/auth_footer.php  [Anggota 1]
 * Penutup halaman login/registrasi: footer kecil + panel ilustrasi di kanan.
 */
?>
        </div>
        <footer class="auth-main-footer">
          <span>© <?= date('Y') ?> ComplainTrack</span>
          <span>TimPuk · Pemrograman Web</span>
        </footer>
      </section>

      <aside class="auth-story" aria-label="Tentang ComplainTrack">
        <div class="auth-story-top">
          <i class="fa-solid fa-comments" aria-hidden="true"></i>
          <span>Pengaduan tercatat. Penanganan terlihat.</span>
        </div>
        <div class="auth-conversation" aria-hidden="true">
          <div class="auth-bubble-question">
            <span class="auth-bubble-avatar">P</span>
            <div><span class="auth-art-line"></span><span class="auth-art-line short"></span></div>
            <span class="auth-question">?</span>
          </div>
          <div class="auth-bubble-answer">
            <span class="auth-answer-check"><i class="fa-solid fa-check"></i></span>
            <strong>Sedang kami tangani.</strong>
            <span class="auth-art-line"></span><span class="auth-art-line short"></span>
            <div class="auth-art-people"><span>A</span><span>M</span><span>I</span><em>Lebih tertib, bersama.</em></div>
          </div>
          <span class="auth-art-spark">✦</span><span class="auth-art-dot"></span><span class="auth-art-ring"></span>
        </div>
        <div class="auth-story-copy">
          <h2>Setiap pengaduan.<br>Dicatat, ditanggapi, dituntaskan.</h2>
          <p>Kirim pengaduan atau aspirasi, pantau statusnya dari Menunggu, Diproses, hingga Selesai.</p>
        </div>
        <div class="auth-story-foot"><span>Sistem pengaduan dan aspirasi</span><span>Transparan dan tertib</span></div>
      </aside>
    </div>
  </main>

  <div class="toast-region" id="toast-region" role="status" aria-live="polite" aria-atomic="false"></div>
  <script src="<?= BASE_URL ?>/assets/js/app.js" defer></script>
</body>
</html>