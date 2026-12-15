<?php
// modules/pelapor/hapus.php
// Menghapus pelapor. Hanya menerima POST.
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

verifikasi_csrf();

$id = (int) ($_POST['id_pelapor'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'ID pelapor tidak valid.');
    redirect(BASE_URL . '/modules/pelapor/index.php');
}

$stmt = $conn->prepare('SELECT nama_pelapor, id_user FROM pelapor WHERE id_pelapor = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$pelapor = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pelapor) {
    set_flash('danger', 'Data pelapor tidak ditemukan.');
    redirect(BASE_URL . '/modules/pelapor/index.php');
}

// BR-08: pelapor yang punya pengaduan tidak boleh dihapus.
$stmt = $conn->prepare('SELECT COUNT(*) AS jml FROM pengaduan WHERE id_pelapor = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$jumlah_pengaduan = (int) ($stmt->get_result()->fetch_assoc()['jml'] ?? 0);
$stmt->close();

if ($jumlah_pengaduan > 0) {
    set_flash('danger', 'Pelapor ini masih memiliki ' . $jumlah_pengaduan . ' pengaduan, jadi tidak bisa dihapus.');
    redirect(BASE_URL . '/modules/pelapor/index.php');
}

$id_user = $pelapor['id_user'] !== null ? (int) $pelapor['id_user'] : 0;

$conn->begin_transaction();
try {
    if ($id_user > 0) {
        // Akun yang pernah menanggapi pengaduan tidak boleh dihapus (BR-08).
        $stmt = $conn->prepare('SELECT COUNT(*) AS jml FROM tindak_lanjut WHERE id_user = ?');
        $stmt->bind_param('i', $id_user);
        $stmt->execute();
        $jumlah_tindak_lanjut = (int) ($stmt->get_result()->fetch_assoc()['jml'] ?? 0);
        $stmt->close();

        if ($jumlah_tindak_lanjut > 0) {
            throw new RuntimeException('Akun pelapor ini pernah menanggapi pengaduan, jadi tidak bisa dihapus.');
        }

        $stmt = $conn->prepare('DELETE FROM users WHERE id_user = ?');
        $stmt->bind_param('i', $id_user);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $conn->prepare('DELETE FROM pelapor WHERE id_pelapor = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();

    $conn->commit();
} catch (RuntimeException $kesalahan) {
    $conn->rollback();
    set_flash('danger', $kesalahan->getMessage());
    redirect(BASE_URL . '/modules/pelapor/index.php');
} catch (mysqli_sql_exception $kesalahan) {
    $conn->rollback();
    set_flash('danger', 'Gagal menghapus pelapor. Silakan coba lagi.');
    redirect(BASE_URL . '/modules/pelapor/index.php');
}

set_flash('success', 'Pelapor <strong>' . e($pelapor['nama_pelapor']) . '</strong> berhasil dihapus.');
redirect(BASE_URL . '/modules/pelapor/index.php');
