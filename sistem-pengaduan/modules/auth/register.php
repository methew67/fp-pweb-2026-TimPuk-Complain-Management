<?php
// modules/auth/register.php   (UI: Anggota 1 | proses registrasi: Anggota 3)
$judul          = 'Daftar';
$layout_panjang = true;

// ============ [Anggota 3] LOGIKA REGISTRASI DITULIS DI BLOK INI ========
// Alur: POST → verifikasi CSRF → validasi ulang di server (wajib diisi,
// email valid, no. HP valid, password >= 8 karakter, konfirmasi cocok,
// username/email belum dipakai) → password_hash → dalam SATU transaksi:
// INSERT users (role 'pelapor') lalu INSERT pelapor (id_user = id user baru)
// → redirect ke login.php dengan pesan sukses.
$error = '';                    // isi pesan kesalahan; otomatis tampil di form
$nilai = ['nama_lengkap' => '', 'username' => '', 'email' => '', 'no_hp' => ''];
// ============ AKHIR BLOK ANGGOTA 3 =====================================

require_once __DIR__ . '/../../layout/auth_header.php';
?>
          <div class="auth-title">
            <h1>Buat akun pelapor</h1>
            <p>Daftar untuk mengirim pengaduan dan memantau statusnya.</p>
          </div>

<?php if ($error !== ''): ?>
          <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

          <form method="post" action="" id="form-register" data-validate novalidate>
            <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>

            <div class="form-grid">
              <div class="field">
                <label for="nama_lengkap">Nama lengkap <span aria-hidden="true">*</span></label>
                <input class="form-control" id="nama_lengkap" name="nama_lengkap" type="text"
                       placeholder="Nama sesuai identitas" value="<?= e($nilai['nama_lengkap']) ?>"
                       required minlength="3" maxlength="100" autocomplete="name">
                <span class="field-error" id="nama_lengkap-error"></span>
              </div>
              <div class="field">
                <label for="username">Username <span aria-hidden="true">*</span></label>
                <input class="form-control" id="username" name="username" type="text"
                       placeholder="contoh: budi_santoso" value="<?= e($nilai['username']) ?>"
                       required minlength="3" maxlength="30" pattern="[A-Za-z0-9_]{3,30}"
                       data-pattern-message="Gunakan 3 sampai 30 karakter: huruf, angka, atau garis bawah (_)."
                       autocomplete="username">
                <span class="field-error" id="username-error"></span>
              </div>
            </div>

            <div class="form-grid">
              <div class="field">
                <label for="email">Email <span aria-hidden="true">*</span></label>
                <input class="form-control" id="email" name="email" type="email"
                       placeholder="nama@email.com" value="<?= e($nilai['email']) ?>"
                       required maxlength="120" autocomplete="email">
                <span class="field-error" id="email-error"></span>
              </div>
              <div class="field">
                <label for="no_hp">No. HP / WhatsApp <span aria-hidden="true">*</span></label>
                <input class="form-control" id="no_hp" name="no_hp" type="tel"
                       placeholder="081234567890" value="<?= e($nilai['no_hp']) ?>"
                       required maxlength="20" pattern="(\+62|62|0)8[0-9]{8,12}"
                       data-pattern-message="Masukkan nomor HP yang valid, contoh: 081234567890."
                       autocomplete="tel">
                <span class="field-error" id="no_hp-error"></span>
              </div>
            </div>

            <div class="field">
              <label for="password">Password <span aria-hidden="true">*</span></label>
              <div class="kit-password">
                <input class="form-control" id="password" name="password" type="password"
                       required minlength="8" autocomplete="new-password" aria-describedby="password-hint">
                <button class="btn kit-password-toggle" type="button" data-password="password"
                        aria-label="Tampilkan password" aria-pressed="false">
                  <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
              </div>
              <small id="password-hint">Minimal 8 karakter.</small>
              <span class="field-error" id="password-error"></span>
            </div>

            <div class="field">
              <label for="konfirmasi_password">Konfirmasi password <span aria-hidden="true">*</span></label>
              <div class="kit-password">
                <input class="form-control" id="konfirmasi_password" name="konfirmasi_password" type="password"
                       required minlength="8" autocomplete="new-password" data-confirm="password">
                <button class="btn kit-password-toggle" type="button" data-password="konfirmasi_password"
                        aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                  <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
              </div>
              <span class="field-error" id="konfirmasi_password-error"></span>
            </div>

            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-user-plus" aria-hidden="true"></i>Daftar
            </button>
          </form>

          <p class="auth-footer-link">Sudah punya akun?
            <a class="text-link" href="login.php">Masuk</a></p>
<?php require_once __DIR__ . '/../../layout/auth_footer.php'; ?>