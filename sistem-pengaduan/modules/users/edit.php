<?php
// modules/users/edit.php   (UI: Anggota 1 | proses ubah: Anggota 3)

require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

$page_title = 'Ubah Pengguna';
$mode  = 'ubah';
$error = '';

$id       = (int) ($_GET['id'] ?? $_POST['id_user'] ?? 0);
$id_saya  = (int) ($_SESSION['user']['id_user'] ?? 0);
$nilai = ['id_user' => $id, 'nama_lengkap' => '', 'username' => '', 'email' => '', 'role' => 'petugas'];

if ($id > 0) {
    $stmt = $conn->prepare(
        "SELECT id_user, nama_lengkap, username, email, role FROM users WHERE id_user = ? AND role IN ('admin','petugas') LIMIT 1"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $baris = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$baris) {
        http_response_code(404);
        require __DIR__ . '/../../error-404.php';
        exit;
    }
    $nilai = $baris;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();

    $id = (int) ($_POST['id_user'] ?? 0);
    $nilai['id_user']      = $id;
    $nilai['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    $nilai['username']     = trim($_POST['username'] ?? '');
    $nilai['email']        = trim($_POST['email'] ?? '');
    $nilai['role']         = $_POST['role'] ?? '';
    $password              = (string) ($_POST['password'] ?? '');
    $konfirmasi           = (string) ($_POST['konfirmasi_password'] ?? '');

    if ($id <= 0) {
        $error = 'Pengguna tidak valid.';
    } elseif ($nilai['nama_lengkap'] === '') {
        $error = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($nilai['nama_lengkap']) < 3 || mb_strlen($nilai['nama_lengkap']) > 100) {
        $error = 'Nama lengkap harus antara 3 hingga 100 karakter.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $nilai['username'])) {
        $error = 'Username harus 3 sampai 50 karakter: huruf, angka, atau garis bawah.';
    } elseif (!filter_var($nilai['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (!in_array($nilai['role'], ['admin', 'petugas'], true)) {
        $error = 'Peran harus admin atau petugas.';
    } elseif ($id === $id_saya && $nilai['role'] !== 'admin') {
        $error = 'Peran akun Anda sendiri tidak bisa diturunkan.';
    } elseif ($password !== '' && strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== '' && $password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmt = $conn->prepare('SELECT id_user FROM users WHERE (username = ? OR email = ?) AND id_user <> ? LIMIT 1');
        $stmt->bind_param('ssi', $nilai['username'], $nilai['email'], $id);
        $stmt->execute();
        $bentrok = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($bentrok) {
            $error = 'Username atau email sudah dipakai. Silakan pakai yang lain.';
        }
    }

    if ($error === '') {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('UPDATE users SET nama_lengkap = ?, username = ?, email = ?, role = ?, password = ? WHERE id_user = ?');
            $stmt->bind_param('sssssi', $nilai['nama_lengkap'], $nilai['username'], $nilai['email'], $nilai['role'], $hash, $id);
        } else {
            $stmt = $conn->prepare('UPDATE users SET nama_lengkap = ?, username = ?, email = ?, role = ? WHERE id_user = ?');
            $stmt->bind_param('ssssi', $nilai['nama_lengkap'], $nilai['username'], $nilai['email'], $nilai['role'], $id);
        }
        $stmt->execute();
        $stmt->close();

        set_flash('success', 'Pengguna <strong>' . e($nilai['nama_lengkap']) . '</strong> berhasil diperbarui.');
        redirect(BASE_URL . '/modules/users/index.php');
    }
}

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <div class="page-heading">
      <div>
        <h1>Ubah Pengguna</h1>
        <p>Perbarui akun <?= e($nilai['nama_lengkap']) ?>.</p>
      </div>
      <div class="page-actions">
        <a href="index.php" class="btn td-button td-button--secondary">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali
        </a>
      </div>
    </div>

    <section class="panel">
      <div class="panel-heading"><div><h2>Data akun</h2></div></div>
      <div class="panel-body">
        <?php require __DIR__ . '/_form.php'; ?>
      </div>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>