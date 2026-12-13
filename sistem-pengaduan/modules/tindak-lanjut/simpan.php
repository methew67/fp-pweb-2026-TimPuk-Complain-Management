<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['petugas', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

verifikasi_csrf();

$id_pengaduan    = (int) ($_POST['id_pengaduan'] ?? 0);
$status_progress = trim($_POST['status_progress'] ?? '');
$tanggapan       = trim($_POST['tanggapan'] ?? '');
$id_user         = (int) ($_SESSION['user']['id_user'] ?? 0);

if ($id_pengaduan <= 0) {
    set_flash('danger', 'ID pengaduan tidak valid.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
    exit;
}

if (!in_array($status_progress, ['Diproses', 'Selesai'], true)) {
    set_flash('danger', 'Pilihan status tindak lanjut tidak valid (wajib Diproses atau Selesai).');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

if (mb_strlen($tanggapan) < 5) {
    set_flash('danger', 'Isi tanggapan minimal 5 karakter.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

// Cek status pengaduan saat ini
$stmt = $conn->prepare("SELECT status FROM pengaduan WHERE id_pengaduan = ? LIMIT 1");
$stmt->bind_param('i', $id_pengaduan);
$stmt->execute();
$pengaduan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pengaduan) {
    set_flash('danger', 'Data pengaduan tidak ditemukan.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
    exit;
}

$status_lama = $pengaduan['status'];

// BR-02, BR-04, BR-05: Cek transisi status sah
$valid_transisi = function_exists('transisi_status_valid')
    ? transisi_status_valid($status_lama, $status_progress)
    : ($status_lama !== 'Selesai' && in_array($status_progress, ['Diproses', 'Selesai'], true));

if (!$valid_transisi) {
    set_flash('danger', 'Perubahan status tidak diizinkan oleh aturan sistem.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

// FR-TL-02: Simpan tindak_lanjut & perbarui pengaduan.status dalam satu transaksi
$conn->begin_transaction();
try {
    $stmt_ins = $conn->prepare(
        "INSERT INTO tindak_lanjut (id_pengaduan, id_user, tanggapan, status_progress)
         VALUES (?, ?, ?, ?)"
    );
    $stmt_ins->bind_param('iiss', $id_pengaduan, $id_user, $tanggapan, $status_progress);
    $stmt_ins->execute();
    $stmt_ins->close();

    $stmt_upd = $conn->prepare("UPDATE pengaduan SET status = ? WHERE id_pengaduan = ?");
    $stmt_upd->bind_param('si', $status_progress, $id_pengaduan);
    $stmt_upd->execute();
    $stmt_upd->close();

    $conn->commit();
    set_flash('success', 'Tindak lanjut berhasil disimpan dan status diperbarui menjadi <strong>' . e($status_progress) . '</strong>.');
} catch (Throwable $e) {
    $conn->rollback();
    set_flash('danger', 'Terjadi kesalahan saat menyimpan tindak lanjut.');
}

header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
exit;