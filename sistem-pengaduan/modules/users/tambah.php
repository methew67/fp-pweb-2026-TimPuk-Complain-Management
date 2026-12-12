<?php
// modules/users/tambah.php   (UI: Anggota 1 | proses simpan: Anggota 3)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['admin']);
// ================================================================

$page_title = 'Tambah Pengguna';
$mode  = 'tambah';
$error = '';
$nilai = ['nama_lengkap' => '', 'username' => '', 'email' => '', 'role' => 'petugas'];

// ===== [Anggota 3] LOGIKA SIMPAN DITULIS DI BLOK INI ================
// Alur: jika POST → verifikasi_csrf() → validasi ulang di server (semua wajib, email valid,
// username dan email belum dipakai, role hanya 'admin' atau 'petugas', password >= 8 karakter
// dan sama dengan konfirmasi) → password_hash() → INSERT INTO users
// → set_flash('success', '...') → header('Location: index.php'); exit;
// Jangan pernah menyimpan password mentah. Jangan isi ulang password pada form.
// =====================================================================

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <div class="page-heading">
      <div>
        <h1>Tambah Pengguna</h1>
        <p>Buat akun baru untuk petugas atau admin.</p>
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