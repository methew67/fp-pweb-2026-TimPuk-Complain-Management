<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['pelapor', 'admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

verifikasi_csrf();

$id_pengaduan = (int) ($_POST['id_pengaduan'] ?? 0);
if ($id_pengaduan <= 0) {
    set_flash('danger', 'ID pengaduan tidak valid.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
    exit;
}

$role = $_SESSION['user']['role'] ?? '';
$id_user = (int) ($_SESSION['user']['id_user'] ?? 0);

// Ambil data pengaduan untuk validasi kepemilikan, status, dan nama file lampiran
$stmt = $conn->prepare(
    "SELECT p.id_pengaduan, p.kode_pengaduan, p.status, p.lampiran, pl.id_user AS pemilik_user_id
     FROM pengaduan p
     JOIN pelapor pl ON p.id_pelapor = pl.id_pelapor
     WHERE p.id_pengaduan = ? LIMIT 1"
);
$stmt->bind_param('i', $id_pengaduan);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    set_flash('danger', 'Data pengaduan tidak ditemukan.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
    exit;
}

// BR-06 & Matriks 5.2: Pelapor hanya bisa menghapus miliknya saat Menunggu.
// IDOR dicek lebih dulu supaya pelapor selalu mendapat 403 untuk pengaduan orang lain.
if ($role === 'pelapor') {
    if ((int) $data['pemilik_user_id'] !== $id_user) {
        http_response_code(403);
        require __DIR__ . '/../../error-403.php';
        exit;
    }
}

// BR-05: Status Selesai bersifat final
if ($data['status'] === 'Selesai') {
    set_flash('danger', 'Pengaduan yang sudah Selesai tidak dapat dihapus.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
    exit;
}

if ($role === 'pelapor' && $data['status'] !== 'Menunggu') {
    set_flash('danger', 'Pengaduan yang sudah diproses tidak dapat dihapus oleh pelapor.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
    exit;
}

// Hapus record (tindak_lanjut otomatis terhapus via ON DELETE CASCADE)
$stmt_del = $conn->prepare("DELETE FROM pengaduan WHERE id_pengaduan = ?");
$stmt_del->bind_param('i', $id_pengaduan);

if ($stmt_del->execute()) {
    $stmt_del->close();

    // BR-09: Hapus file lampiran fisik di uploads/lampiran/
    if (!empty($data['lampiran'])) {
        $file_path = __DIR__ . '/../../uploads/lampiran/' . basename($data['lampiran']);
        if (is_file($file_path)) {
            unlink($file_path);
        }
    }

    set_flash('success', 'Pengaduan <strong>' . e($data['kode_pengaduan']) . '</strong> berhasil dihapus.');
} else {
    $stmt_del->close();
    set_flash('danger', 'Gagal menghapus pengaduan. Silakan coba lagi.');
}

header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
exit;