<?php
// modules/kategori/hapus.php
// Menghapus kategori. Hanya menerima POST.
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

verifikasi_csrf();

$id = (int) ($_POST['id_kategori'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'ID kategori tidak valid.');
    redirect(BASE_URL . '/modules/kategori/index.php');
}

$stmt = $conn->prepare('SELECT nama_kategori FROM kategori WHERE id_kategori = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$kategori = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$kategori) {
    set_flash('danger', 'Kategori tidak ditemukan.');
    redirect(BASE_URL . '/modules/kategori/index.php');
}

// BR-08: kategori yang dipakai pengaduan tidak boleh dihapus.
$stmt = $conn->prepare('SELECT COUNT(*) AS jml FROM pengaduan WHERE id_kategori = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$jumlah_pengaduan = (int) ($stmt->get_result()->fetch_assoc()['jml'] ?? 0);
$stmt->close();

if ($jumlah_pengaduan > 0) {
    set_flash('danger', 'Kategori ini masih dipakai oleh ' . $jumlah_pengaduan . ' pengaduan, jadi tidak bisa dihapus.');
    redirect(BASE_URL . '/modules/kategori/index.php');
}

$stmt = $conn->prepare('DELETE FROM kategori WHERE id_kategori = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

set_flash('success', 'Kategori <strong>' . e($kategori['nama_kategori']) . '</strong> berhasil dihapus.');
redirect(BASE_URL . '/modules/kategori/index.php');
