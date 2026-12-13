<?php
// modules/auth/login.php   (UI: Anggota 1 | proses login: Anggota 3)
$judul = 'Masuk';

// ============ [Anggota 3] LOGIKA LOGIN DITULIS DI BLOK INI ============
// Alur: kalau $_SERVER['REQUEST_METHOD'] === 'POST' → verifikasi CSRF → ambil
// $_POST['username'] dan $_POST['password'] → cari di tabel users (prepared
// statement) → password_verify → session_regenerate_id(true) → isi
// $_SESSION['user'] = ['id_user' => ..., 'nama_lengkap' => ..., 'role' => ...] → redirect ke dashboard.
$error = '';                    // isi pesan kesalahan; otomatis tampil di form
$nilai = ['username' => ''];    // isi ulang kolom username setelah gagal
// ============ AKHIR BLOK ANGGOTA 3 ====================================

require_once __DIR__ . '/../../layout/auth_header.php';
?>
          <div class="auth-title">
            <h1>Masuk</h1>
            <p>Masuk untuk mengirim atau menangani pengaduan.</p>
          </div>

<?php if ($error !== ''): ?>
          <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

          <form method="post" action="" id="form-login" data-validate novalidate>
            <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>

            <div class="field">
              <label for="username">Username <span aria-hidden="true">*</span></label>
              <input class="form-control" id="username" name="username" type="text"
                     placeholder="Masukkan username" value="<?= e($nilai['username']) ?>"
                     required minlength="3" maxlength="50" autocomplete="username" autofocus>
              <span class="field-error" id="username-error"></span>
            </div>

            <div class="field">
              <label for="password">Password <span aria-hidden="true">*</span></label>
              <div class="kit-password">
                <input class="form-control" id="password" name="password" type="password"
                       placeholder="Masukkan password" required minlength="8" autocomplete="current-password">
                <button class="btn kit-password-toggle" type="button" data-password="password"
                        aria-label="Tampilkan password" aria-pressed="false">
                  <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
              </div>
              <span class="field-error" id="password-error"></span>
            </div>

            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>Masuk
            </button>
          </form>

          <p class="auth-footer-link">Belum punya akun?
            <a class="text-link" href="register.php">Daftar sebagai pelapor</a></p>
<?php require_once __DIR__ . '/../../layout/auth_footer.php'; ?>