<?php
// modules/pelapor/edit.php   (UI: Anggota 1 | proses ubah: Anggota 3)

require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

$page_title = 'Ubah Pelapor';
$mode  = 'ubah';
$error = '';

$id    = (int) ($_GET['id'] ?? $_POST['id_pelapor'] ?? 0);
$nilai = ['id_pelapor' => $id, 'no_identitas' => '', 'nama_pelapor' => '', 'email' => '', 'no_hp' => '', 'alamat' => ''];

if ($id > 0) {
    $stmt = $conn->prepare(
        "SELECT id_pelapor, COALESCE(no_identitas, '') AS no_identitas, nama_pelapor,
                COALESCE(email, '') AS email, no_hp, COALESCE(alamat, '') AS alamat
         FROM pelapor WHERE id_pelapor = ? LIMIT 1"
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

    $id = (int) ($_POST['id_pelapor'] ?? 0);
    $nilai['id_pelapor']   = $id;
    $nilai['no_identitas'] = trim($_POST['no_identitas'] ?? '');
    $nilai['nama_pelapor'] = trim($_POST['nama_pelapor'] ?? '');
    $nilai['email']       = trim($_POST['email'] ?? '');
    $nilai['no_hp']       = trim($_POST['no_hp'] ?? '');
    $nilai['alamat']      = trim($_POST['alamat'] ?? '');

    if ($id <= 0) {
        $error = 'Pelapor tidak valid.';
    } elseif ($nilai['nama_pelapor'] === '') {
        $error = 'Nama pelapor wajib diisi.';
    } elseif (mb_strlen($nilai['nama_pelapor']) < 3 || mb_strlen($nilai['nama_pelapor']) > 100) {
        $error = 'Nama pelapor harus antara 3 hingga 100 karakter.';
    } elseif ($nilai['no_hp'] === '' || !preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $nilai['no_hp'])) {
        $error = 'Masukkan nomor HP yang valid, contoh: 081234567890.';
    } elseif ($nilai['email'] !== '' && !filter_var($nilai['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($nilai['no_identitas'] !== '' && !preg_match('/^[A-Za-z0-9.\-]{5,30}$/', $nilai['no_identitas'])) {
        $error = 'No. identitas harus 5 sampai 30 karakter: huruf, angka, titik, atau strip.';
    } elseif (mb_strlen($nilai['alamat']) > 500) {
        $error = 'Alamat maksimal 500 karakter.';
    } else {
        $no_identitas = $nilai['no_identitas'] !== '' ? $nilai['no_identitas'] : null;

        if ($no_identitas !== null) {
            $stmt = $conn->prepare('SELECT id_pelapor FROM pelapor WHERE no_identitas = ? AND id_pelapor <> ? LIMIT 1');
            $stmt->bind_param('si', $no_identitas, $id);
            $stmt->execute();
            $bentrok = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($bentrok) {
                $error = 'No. identitas ini sudah dipakai pelapor lain.';
            }
        }
    }

    if ($error === '') {
        $no_identitas = $nilai['no_identitas'] !== '' ? $nilai['no_identitas'] : null;
        $email        = $nilai['email'] !== '' ? $nilai['email'] : null;
        $alamat       = $nilai['alamat'] !== '' ? $nilai['alamat'] : null;

        $stmt = $conn->prepare(
            'UPDATE pelapor SET nama_pelapor = ?, no_identitas = ?, email = ?, no_hp = ?, alamat = ? WHERE id_pelapor = ?'
        );
        $stmt->bind_param('sssssi', $nilai['nama_pelapor'], $no_identitas, $email, $nilai['no_hp'], $alamat, $id);
        $stmt->execute();
        $stmt->close();

        set_flash('success', 'Data pelapor <strong>' . e($nilai['nama_pelapor']) . '</strong> berhasil diperbarui.');
        redirect(BASE_URL . '/modules/pelapor/index.php');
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