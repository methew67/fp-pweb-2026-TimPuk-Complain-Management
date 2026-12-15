<?php
// modules/auth/login.php   (UI: Anggota 1 | proses login: Anggota 3)
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

$judul = 'Masuk';
$error = '';                    // isi pesan kesalahan; otomatis tampil di form
$nilai = ['username' => ''];    // isi ulang kolom username setelah gagal

// Sudah login? Tidak perlu melihat halaman ini.
if (!empty($_SESSION['user']['id_user'])) {
    redirect(BASE_URL . '/modules/dashboard/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $nilai['username'] = $username;

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare(
            'SELECT id_user, username, nama_lengkap, password, role FROM users WHERE username = ? LIMIT 1'
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $akun = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // Pesan umum supaya tidak membocorkan apakah username-nya terdaftar.
        if (!$akun || !password_verify($password, $akun['password'])) {
            $error = 'Username atau password salah.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id_user'      => (int) $akun['id_user'],
                'username'     => $akun['username'],
                'nama_lengkap' => $akun['nama_lengkap'],
                'role'         => $akun['role'],
            ];
            $_SESSION['last_activity'] = time();
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            redirect(BASE_URL . '/modules/dashboard/index.php');
        }
    }
}

require_once __DIR__ . '/../../layout/auth_header.php';
?>
          <div class="auth-title">
            <h1>Masuk</h1>
            <p>Masuk untuk mengirim atau menangani pengaduan.</p>
          </div>

<?php if (function_exists('render_flash')) { render_flash(); } ?>

<?php if ($error !== ''): ?>
          <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

          <form method="post" action="" id="form-login" data-validate novalidate>
            <?= csrf_field() ?>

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
