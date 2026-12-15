<?php
// modules/kategori/edit.php   (UI: Anggota 1 | proses ubah: Anggota 3)

require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

$page_title = 'Ubah Kategori';
$mode  = 'ubah';
$error = '';

$id         = (int) ($_GET['id'] ?? $_POST['id_kategori'] ?? 0);
$nilai = ['id_kategori' => $id, 'nama_kategori' => '', 'deskripsi' => ''];

if ($id > 0) {
    $stmt = $conn->prepare(
        'SELECT id_kategori, nama_kategori, COALESCE(deskripsi, \'\') AS deskripsi FROM kategori WHERE id_kategori = ? LIMIT 1'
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

    $id = (int) ($_POST['id_kategori'] ?? 0);
    $nilai['id_kategori']   = $id;
    $nilai['nama_kategori'] = trim($_POST['nama_kategori'] ?? '');
    $nilai['deskripsi']     = trim($_POST['deskripsi'] ?? '');

    if ($id <= 0) {
        $error = 'Kategori tidak valid.';
    } elseif ($nilai['nama_kategori'] === '') {
        $error = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen($nilai['nama_kategori']) < 3 || mb_strlen($nilai['nama_kategori']) > 80) {
        $error = 'Nama kategori harus antara 3 hingga 80 karakter.';
    } elseif (mb_strlen($nilai['deskripsi']) > 255) {
        $error = 'Deskripsi maksimal 255 karakter.';
    } else {
        $stmt = $conn->prepare('SELECT id_kategori FROM kategori WHERE nama_kategori = ? AND id_kategori <> ? LIMIT 1');
        $stmt->bind_param('si', $nilai['nama_kategori'], $id);
        $stmt->execute();
        $bentrok = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($bentrok) {
            $error = 'Nama kategori sudah dipakai. Silakan pilih nama lain.';
        } else {
            $stmt = $conn->prepare('UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?');
            $deskripsi = $nilai['deskripsi'] !== '' ? $nilai['deskripsi'] : null;
            $stmt->bind_param('ssi', $nilai['nama_kategori'], $deskripsi, $id);
            $stmt->execute();
            $stmt->close();

            set_flash('success', 'Kategori <strong>' . e($nilai['nama_kategori']) . '</strong> berhasil diperbarui.');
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
        <h1>Ubah Kategori</h1>
        <p>Perbarui kategori <?= e($nilai['nama_kategori']) ?>.</p>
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