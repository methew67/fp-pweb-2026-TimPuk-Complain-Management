<?php
/**
 * config/helpers.php
 * Session, BASE_URL, dan fungsi bantu yang dipakai seluruh modul.
 * File ini tidak menyentuh database; koneksi ada di config/koneksi.php.
 */

$konfigurasi = require __DIR__ . '/env.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', rtrim((string) $konfigurasi['BASE_URL'], '/'));
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

if (!function_exists('e')) {
    // Semua nilai dari form dan database dicetak lewat fungsi ini.
    function e($teks)
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tanggal_indo')) {
    function tanggal_indo($tanggal)
    {
        $waktu = strtotime((string) $tanggal);
        if (!$waktu) {
            return '-';
        }
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        return date('j', $waktu) . ' ' . $bulan[(int) date('n', $waktu) - 1] . ' ' . date('Y', $waktu);
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function wajib_login(): void
{
    if (empty($_SESSION['user']['id_user'])) {
        set_flash('danger', 'Silakan masuk terlebih dahulu.');
        redirect(BASE_URL . '/modules/auth/login.php');
    }

    // Sesi idle 30 menit (FR-AUTH-05) diakhiri supaya tidak menggantung.
    $terakhir_aktif = (int) ($_SESSION['last_activity'] ?? time());
    if (time() - $terakhir_aktif > 1800) {
        session_unset();
        session_destroy();
        session_start();
        set_flash('danger', 'Sesi Anda berakhir karena tidak aktif selama 30 menit. Silakan masuk kembali.');
        redirect(BASE_URL . '/modules/auth/login.php');
    }
    $_SESSION['last_activity'] = time();
}

function wajib_role(array $role_boleh): void
{
    wajib_login();
    if (!in_array($_SESSION['user']['role'] ?? '', $role_boleh, true)) {
        http_response_code(403);
        require __DIR__ . '/../error-403.php';
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verifikasi_csrf(): void
{
    $kirim = (string) ($_POST['csrf_token'] ?? '');
    if ($kirim === '' || !hash_equals(csrf_token(), $kirim)) {
        http_response_code(419);
        exit('Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

// Pesan flash boleh berisi markup dari kode sendiri (mis. <strong>), jadi dicetak apa adanya.
function render_flash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    $kelas = [
        'success' => 'alert-success',
        'danger'  => 'alert-danger',
        'warning' => 'alert-warning',
        'info'    => 'alert-info',
    ][$flash['tipe']] ?? 'alert-info';

    echo '<div class="alert ' . $kelas . '" role="alert">' . $flash['pesan'] . '</div>';
}

function transisi_status_valid(string $lama, string $baru): bool
{
    $urutan = ['Menunggu' => 0, 'Diproses' => 1, 'Selesai' => 2];
    if ($lama === 'Selesai') {
        return false;   // final, tidak bisa dibuka lagi (BR-05)
    }
    return ($urutan[$baru] ?? -1) >= $urutan[$lama];
}

// Dipakai dashboard dan landing. $id_pelapor diisi untuk pelapor supaya hanya data miliknya.
function statistik_pengaduan(?int $id_pelapor = null): array
{
    $statistik = ['total' => 0, 'Menunggu' => 0, 'Diproses' => 0, 'Selesai' => 0];
    global $conn;
    if (!($conn instanceof mysqli)) {
        return $statistik;
    }

    $sql = 'SELECT status, COUNT(*) AS jml FROM pengaduan';
    if ($id_pelapor !== null) {
        $sql .= ' WHERE id_pelapor = ?';
    }
    $sql .= ' GROUP BY status';

    $stmt = $conn->prepare($sql);
    if ($id_pelapor !== null) {
        $stmt->bind_param('i', $id_pelapor);
    }
    $stmt->execute();
    $hasil = $stmt->get_result();
    while ($baris = $hasil->fetch_assoc()) {
        if (isset($statistik[$baris['status']])) {
            $statistik[$baris['status']] = (int) $baris['jml'];
        }
        $statistik['total'] += (int) $baris['jml'];
    }
    $hasil->free();
    $stmt->close();

    return $statistik;
}
