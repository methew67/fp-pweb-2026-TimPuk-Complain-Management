<?php
// modules/kategori/tambah.php   (UI: Anggota 1 | proses simpan: Anggota 3)

require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

$page_title = 'Tambah Kategori';
$mode  = 'tambah';
$error = '';
$nilai = ['nama_kategori' => '', 'deskripsi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();

    $nilai['nama_kategori'] = trim($_POST['nama_kategori'] ?? '');
    $nilai['deskripsi']     = trim($_POST['deskripsi'] ?? '');

    if ($nilai['nama_kategori'] === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($nilai['nama_kategori']) < 3 || mb_strlen($nilai['nama_kategori']) > 80) {
        $error = 'Nama kategori harus antara 3 hingga 80 karakter.';
    } elseif (mb_strlen($nilai['deskripsi']) > 255) {
        $error = 'Deskripsi maksimal 255 karakter.';
    } else {
        $stmt = $conn->prepare('SELECT id_kategori FROM kategori WHERE nama_kategori = ? LIMIT 1');
        $stmt->bind_param('s', $nilai['nama_kategori']);
        $stmt->execute();
        $bentrok = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($bentrok) {
            $error = 'Nama kategori sudah dipakai. Silakan pilih nama lain.';
        } else {
            $stmt = $conn->prepare('INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)');
            $deskripsi = $nilai['deskripsi'] !== '' ? $nilai['deskripsi'] : null;
            $stmt->bind_param('ss', $nilai['nama_kategori'], $deskripsi);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Kategori <strong>' . e($nilai['nama_kategori']) . '</strong> berhasil ditambahkan.');
            redirect(BASE_URL . '/modules/kategori/index.php');
        }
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
        <h1>Tambah Kategori</h1>
        <p>Buat kategori baru untuk mengelompokkan pengaduan.</p>
      </div>
      <div class="page-actions">
        <a href="index.php" class="btn td-button td-button--secondary">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali
        </a>
      </div>
    </div>

    <section class="panel">
      <div class="panel-heading"><div><h2>Data kategori</h2></div></div>
      <div class="panel-body">
        <?php require __DIR__ . '/_form.php'; ?>
      </div>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>