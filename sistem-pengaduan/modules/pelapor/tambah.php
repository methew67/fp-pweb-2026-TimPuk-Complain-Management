<?php
// modules/pelapor/tambah.php   (UI: Anggota 1 | proses simpan: Anggota 3)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['admin']);
// ================================================================

$page_title = 'Tambah Pelapor';
$mode  = 'tambah';
$error = '';
$nilai = ['no_identitas' => '', 'nama_pelapor' => '', 'email' => '', 'no_hp' => '', 'alamat' => ''];

// ===== [Anggota 3] LOGIKA SIMPAN DITULIS DI BLOK INI ================
// Alur: jika POST → verifikasi_csrf() → validasi ulang di server (nama dan no. HP wajib,
// email valid bila diisi, no_identitas belum dipakai) → INSERT INTO pelapor (id_user = NULL)
// → set_flash('success', '...') → header('Location: index.php'); exit;
// Jika gagal: isi $error dan isi ulang $nilai dari $_POST agar input tidak hilang.
// =====================================================================

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <div class="page-heading">
      <div>
        <h1>Tambah Pelapor</h1>
        <p>Catat data pelapor baru (tanpa akun login).</p>
      </div>
      <div class="page-actions">
        <a href="index.php" class="btn td-button td-button--secondary">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali
        </a>
      </div>
    </div>

    <section class="panel">
      <div class="panel-heading"><div><h2>Data pelapor</h2></div></div>
      <div class="panel-body">
        <?php require __DIR__ . '/_form.php'; ?>
      </div>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>