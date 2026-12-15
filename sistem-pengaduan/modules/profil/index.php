<?php
// modules/profil/index.php   (UI: Anggota 1 | proses simpan: Anggota 3)
// Dipakai SEMUA role: ubah data diri dan ganti password.

require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin', 'petugas', 'pelapor']);

$page_title = 'Profil Saya';
$error_profil   = '';   // pesan kesalahan untuk kartu "Data diri"
$error_password = '';   // pesan kesalahan untuk kartu "Ganti password"

$id_user = (int) ($_SESSION['user']['id_user'] ?? 0);
$role    = $_SESSION['user']['role'] ?? '';

$stmt = $conn->prepare('SELECT id_user, username, nama_lengkap, email FROM users WHERE id_user = ? LIMIT 1');
$stmt->bind_param('i', $id_user);
$stmt->execute();
$akun = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$akun) {
    http_response_code(404);
    require __DIR__ . '/../../error-404.php';
    exit;
}

$nilai = [
    'nama_lengkap' => $akun['nama_lengkap'],
    'username'     => $akun['username'],
    'email'        => $akun['email'],
    'no_hp'        => '',
];

if ($role === 'pelapor') {
    $stmt = $conn->prepare('SELECT COALESCE(no_hp, \'\') AS no_hp FROM pelapor WHERE id_user = ? LIMIT 1');
    $stmt->bind_param('i', $id_user);
    $stmt->execute();
    $baris_plp = $stmt->get_result()->fetch_assoc();
    $nilai['no_hp'] = (string) ($baris_plp['no_hp'] ?? '');
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();

    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'profil') {
        $nilai['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
        $nilai['email']        = trim($_POST['email'] ?? '');
        if ($role === 'pelapor') {
            $nilai['no_hp'] = trim($_POST['no_hp'] ?? '');
        }

        if ($nilai['nama_lengkap'] === '') {
            $error_profil = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($nilai['nama_lengkap']) < 3 || mb_strlen($nilai['nama_lengkap']) > 100) {
            $error_profil = 'Nama lengkap harus antara 3 hingga 100 karakter.';
        } elseif (!filter_var($nilai['email'], FILTER_VALIDATE_EMAIL)) {
            $error_profil = 'Format email tidak valid.';
        } elseif ($role === 'pelapor' && !preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $nilai['no_hp'])) {
            $error_profil = 'Masukkan nomor HP yang valid, contoh: 081234567890.';
        } else {
            $stmt = $conn->prepare('SELECT id_user FROM users WHERE email = ? AND id_user <> ? LIMIT 1');
            $stmt->bind_param('si', $nilai['email'], $id_user);
            $stmt->execute();
            $bentrok = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($bentrok) {
                $error_profil = 'Email ini sudah dipakai akun lain.';
            } else {
                $stmt = $conn->prepare('UPDATE users SET nama_lengkap = ?, email = ? WHERE id_user = ?');
                $stmt->bind_param('ssi', $nilai['nama_lengkap'], $nilai['email'], $id_user);
                $stmt->execute();
                $stmt->close();

                if ($role === 'pelapor') {
                    $stmt = $conn->prepare('UPDATE pelapor SET nama_pelapor = ?, email = ?, no_hp = ? WHERE id_user = ?');
                    $stmt->bind_param('sssi', $nilai['nama_lengkap'], $nilai['email'], $nilai['no_hp'], $id_user);
                    $stmt->execute();
                    $stmt->close();
                }

                // Sidebar menampilkan nama dari session, jadi ikut diperbarui.
                $_SESSION['user']['nama_lengkap'] = $nilai['nama_lengkap'];

                set_flash('success', 'Data profil berhasil disimpan.');
                redirect(BASE_URL . '/modules/profil/index.php');
            }
        }
    } elseif ($aksi === 'password') {
        $password_lama = (string) ($_POST['password_lama'] ?? '');
        $password_baru = (string) ($_POST['password_baru'] ?? '');
        $konfirmasi    = (string) ($_POST['konfirmasi_baru'] ?? '');

        $stmt = $conn->prepare('SELECT password FROM users WHERE id_user = ? LIMIT 1');
        $stmt->bind_param('i', $id_user);
        $stmt->execute();
        $baris_hash = $stmt->get_result()->fetch_assoc();
        $hash = (string) ($baris_hash['password'] ?? '');
        $stmt->close();

        if (!password_verify($password_lama, $hash)) {
            $error_password = 'Password saat ini salah.';
        } elseif (strlen($password_baru) < 8) {
            $error_password = 'Password baru minimal 8 karakter.';
        } elseif ($password_baru !== $konfirmasi) {
            $error_password = 'Konfirmasi password baru tidak cocok.';
        } else {
            $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id_user = ?');
            $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt->bind_param('si', $hash_baru, $id_user);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Password berhasil diganti.');
            redirect(BASE_URL . '/modules/profil/index.php');
        }
    }
}

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) { render_flash(); } ?>

    <div class="page-heading">
      <div>
        <h1>Profil Saya</h1>
        <p>Perbarui data diri dan keamanan akunmu.</p>
      </div>
    </div>

    <div class="row g-3">
      <!-- Kartu 1: data diri -->
      <div class="col-12 col-lg-7">
        <section class="panel" aria-labelledby="judul-data-diri">
          <div class="panel-heading">
            <div><h2 id="judul-data-diri">Data diri</h2></div>
            <span class="status status--blue"><?= e($label_role) ?></span>
          </div>
          <div class="panel-body">
            <?php if ($error_profil !== ''): ?>
              <div class="alert alert-danger" role="alert"><?= e($error_profil) ?></div>
            <?php endif; ?>

            <form method="post" action="" id="form-profil" data-validate novalidate>
              <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>
              <input type="hidden" name="aksi" value="profil">

              <div class="field">
                <label for="username">Username</label>
                <input class="form-control" id="username" type="text" value="<?= e($nilai['username']) ?>" disabled>
                <small>Username tidak dapat diubah.</small>
              </div>

              <div class="field">
                <label for="nama_lengkap">Nama lengkap <span aria-hidden="true">*</span></label>
                <input class="form-control" id="nama_lengkap" name="nama_lengkap" type="text"
                       value="<?= e($nilai['nama_lengkap']) ?>" required minlength="3" maxlength="100"
                       autocomplete="name">
                <span class="field-error" id="nama_lengkap-error"></span>
              </div>

              <div class="field">
                <label for="email">Email <span aria-hidden="true">*</span></label>
                <input class="form-control" id="email" name="email" type="email"
                       value="<?= e($nilai['email']) ?>" required maxlength="120" autocomplete="email">
                <span class="field-error" id="email-error"></span>
              </div>

              <?php if ($role === 'pelapor'): ?>
                <div class="field">
                  <label for="no_hp">No. HP / WhatsApp <span aria-hidden="true">*</span></label>
                  <input class="form-control" id="no_hp" name="no_hp" type="tel"
                         value="<?= e($nilai['no_hp']) ?>" required maxlength="20"
                         pattern="(\+62|62|0)8[0-9]{8,12}"
                         data-pattern-message="Masukkan nomor HP yang valid, contoh: 081234567890."
                         autocomplete="tel">
                  <span class="field-error" id="no_hp-error"></span>
                </div>
              <?php endif; ?>

              <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn td-button td-button--primary">
                  <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan Perubahan
                </button>
              </div>
            </form>
          </div>
        </section>
      </div>

      <!-- Kartu 2: ganti password -->
      <div class="col-12 col-lg-5">
        <section class="panel" aria-labelledby="judul-ganti-password">
          <div class="panel-heading"><div><h2 id="judul-ganti-password">Ganti password</h2></div></div>
          <div class="panel-body">
            <?php if ($error_password !== ''): ?>
              <div class="alert alert-danger" role="alert"><?= e($error_password) ?></div>
            <?php endif; ?>

            <form method="post" action="" id="form-password" data-validate novalidate>
              <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>
              <input type="hidden" name="aksi" value="password">

              <div class="field">
                <label for="password_lama">Password saat ini <span aria-hidden="true">*</span></label>
                <div class="kit-password">
                  <input class="form-control" id="password_lama" name="password_lama" type="password"
                         required autocomplete="current-password">
                  <button class="btn kit-password-toggle" type="button" data-password="password_lama"
                          aria-label="Tampilkan password" aria-pressed="false">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                  </button>
                </div>
                <span class="field-error" id="password_lama-error"></span>
              </div>

              <div class="field">
                <label for="password_baru">Password baru <span aria-hidden="true">*</span></label>
                <div class="kit-password">
                  <input class="form-control" id="password_baru" name="password_baru" type="password"
                         required minlength="8" autocomplete="new-password" aria-describedby="password-baru-hint">
                  <button class="btn kit-password-toggle" type="button" data-password="password_baru"
                          aria-label="Tampilkan password baru" aria-pressed="false">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                  </button>
                </div>
                <small id="password-baru-hint">Minimal 8 karakter.</small>
                <span class="field-error" id="password_baru-error"></span>
              </div>

              <div class="field">
                <label for="konfirmasi_baru">Konfirmasi password baru <span aria-hidden="true">*</span></label>
                <div class="kit-password">
                  <input class="form-control" id="konfirmasi_baru" name="konfirmasi_baru" type="password"
                         required minlength="8" autocomplete="new-password" data-confirm="password_baru">
                  <button class="btn kit-password-toggle" type="button" data-password="konfirmasi_baru"
                          aria-label="Tampilkan konfirmasi password" aria-pressed="false">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                  </button>
                </div>
                <span class="field-error" id="konfirmasi_baru-error"></span>
              </div>

              <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn td-button td-button--primary">
                  <i class="fa-solid fa-key" aria-hidden="true"></i> Ganti Password
                </button>
              </div>
            </form>
          </div>
        </section>
      </div>
    </div>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>