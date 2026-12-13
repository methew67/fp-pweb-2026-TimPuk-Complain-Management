<?php
// modules/pelapor/edit.php   (UI: Anggota 1 | proses ubah: Anggota 3)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['admin']);
// ================================================================

$page_title = 'Ubah Pelapor';
$mode  = 'ubah';
$error = '';

// ===== [Anggota 3] AMBIL DATA DARI DATABASE DAN TULIS LOGIKA UBAH ===
// 1) $id = (int) ($_GET['id'] ?? 0); SELECT pelapor WHERE id_pelapor = ?
//    Jika tidak ada: http_response_code(404); require __DIR__ . '/../../error-404.php'; exit;
// 2) Isi $nilai dengan baris hasil query (kunci sama seperti di bawah).
// 3) Jika POST → verifikasi_csrf() → validasi ulang → UPDATE pelapor
//    → set_flash('success', '...') → header('Location: index.php'); exit;
$nilai = [
    'id_pelapor'   => 1,
    'no_identitas' => '5025251001',
    'nama_pelapor' => 'Budi Santoso',
    'email'        => 'budi@mail.com',
    'no_hp'        => '081234567890',
    'alamat'       => 'Surabaya',
];
// =====================================================================

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <div class="page-heading">
      <div>
        <h1>Ubah Pelapor</h1>
        <p>Perbarui data <?= e($nilai['nama_pelapor']) ?>.</p>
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