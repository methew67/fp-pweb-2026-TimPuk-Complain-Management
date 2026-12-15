<?php
// modules/users/hapus.php
// Menghapus akun petugas atau admin. Hanya menerima POST.
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

verifikasi_csrf();

$id      = (int) ($_POST['id_user'] ?? 0);
$id_saya = (int) ($_SESSION['user']['id_user'] ?? 0);

if ($id <= 0) {
    set_flash('danger', 'ID pengguna tidak valid.');
    redirect(BASE_URL . '/modules/users/index.php');
}

if ($id === $id_saya) {
    set_flash('danger', 'Akun Anda sendiri tidak bisa dihapus.');
    redirect(BASE_URL . '/modules/users/index.php');
}

$stmt = $conn->prepare(
    "SELECT nama_lengkap FROM users WHERE id_user = ? AND role IN ('admin','petugas') LIMIT 1"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$akun = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$akun) {
    set_flash('danger', 'Pengguna tidak ditemukan.');
    redirect(BASE_URL . '/modules/users/index.php');
}

// BR-08: akun yang pernah menanggapi pengaduan tidak boleh dihapus.
$stmt = $conn->prepare('SELECT COUNT(*) AS jml FROM tindak_lanjut WHERE id_user = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$jumlah_tindak_lanjut = (int) ($stmt->get_result()->fetch_assoc()['jml'] ?? 0);
$stmt->close();

if ($jumlah_tindak_lanjut > 0) {
    set_flash('danger', 'Akun ini sudah pernah menanggapi pengaduan, jadi tidak bisa dihapus.');
    redirect(BASE_URL . '/modules/users/index.php');
}

$stmt = $conn->prepare('DELETE FROM users WHERE id_user = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

set_flash('success', 'Pengguna <strong>' . e($akun['nama_lengkap']) . '</strong> berhasil dihapus.');
redirect(BASE_URL . '/modules/users/index.php');
