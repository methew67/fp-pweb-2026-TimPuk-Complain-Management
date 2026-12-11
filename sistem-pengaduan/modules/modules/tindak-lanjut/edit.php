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

$id_tindak_lanjut = (int) ($_POST['id_tindak_lanjut'] ?? 0);
$id_pengaduan     = (int) ($_POST['id_pengaduan'] ?? 0);
$tanggapan        = trim($_POST['tanggapan'] ?? '');
$role             = $_SESSION['user']['role'] ?? '';
$id_user          = (int) ($_SESSION['user']['id_user'] ?? 0);

if ($id_tindak_lanjut <= 0 || $id_pengaduan <= 0 || mb_strlen($tanggapan) < 5) {
    set_flash('danger', 'Data tanggapan tidak valid (minimal 5 karakter).');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

$stmt = $conn->prepare(
    "SELECT tl.id_tindak_lanjut, tl.id_user, p.status
     FROM tindak_lanjut tl
     JOIN pengaduan p ON tl.id_pengaduan = p.id_pengaduan
     WHERE tl.id_tindak_lanjut = ? AND tl.id_pengaduan = ? LIMIT 1"
);
$stmt->bind_param('ii', $id_tindak_lanjut, $id_pengaduan);
$stmt->execute();
$tl = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$tl) {
    set_flash('danger', 'Data tindak lanjut tidak ditemukan.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

// BR-05 & BR-12: Tidak bisa diubah jika sudah Selesai; petugas hanya boleh ubah miliknya sendiri
if ($tl['status'] === 'Selesai') {
    set_flash('danger', 'Pengaduan sudah Selesai sehingga tanggapan tidak dapat diubah.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

if ($role === 'petugas' && (int) $tl['id_user'] !== $id_user) {
    http_response_code(403);
    require __DIR__ . '/../../error-403.php';
    exit;
}

$stmt_upd = $conn->prepare("UPDATE tindak_lanjut SET tanggapan = ? WHERE id_tindak_lanjut = ?");
$stmt_upd->bind_param('si', $tanggapan, $id_tindak_lanjut);
if ($stmt_upd->execute()) {
    set_flash('success', 'Teks tanggapan berhasil diperbarui.');
} else {
    set_flash('danger', 'Gagal memperbarui teks tanggapan.');
}
$stmt_upd->close();

header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
exit;