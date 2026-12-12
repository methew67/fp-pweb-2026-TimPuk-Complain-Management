<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

$kode_input = trim($_POST['kode_pengaduan'] ?? $_GET['kode'] ?? '');
$hp_input   = trim($_POST['no_hp'] ?? '');
$hasil      = null;
$riwayat    = [];
$error_msg  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();

    if ($kode_input === '' || $hp_input === '') {
        $error_msg = 'Data tidak ditemukan.';
    } else {
        // Normalisasi nomor HP (hapus spasi/tanda hubung)
        $hp_bersih = preg_replace('/[^0-9+]/', '', $hp_input);

        $stmt = $conn->prepare(
            "SELECT p.id_pengaduan, p.kode_pengaduan, p.judul_pengaduan, p.tanggal_pengaduan,
                    p.status, p.created_at, k.nama_kategori
             FROM pengaduan p
             JOIN pelapor pl ON p.id_pelapor = pl.id_pelapor
             JOIN kategori k ON p.id_kategori = k.id_kategori
             WHERE p.kode_pengaduan = ?
               AND REPLACE(REPLACE(pl.no_hp, ' ', ''), '-', '') = ?
             LIMIT 1"
        );
        $stmt->bind_param('ss', $kode_input, $hp_bersih);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$hasil) {
            // FR-PUB-03: Pesan umum tanpa membocorkan mana yang salah
            $error_msg = 'Data tidak ditemukan.';
        } else {
            $id_pgd = (int) $hasil['id_pengaduan'];
            $stmt_tl = $conn->prepare(
                "SELECT tanggal_tindak_lanjut, tanggapan, status_progress
                 FROM tindak_lanjut
                 WHERE id_pengaduan = ?
                 ORDER BY tanggal_tindak_lanjut DESC, id_tindak_lanjut DESC"
            );
            $stmt_tl->bind_param('i', $id_pgd);
            $stmt_tl->execute();
            $riwayat = $stmt_tl->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt_tl->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#2855e8">
  <title>Cek Status Pengaduan | ComplainTrack</title>
  <link rel="icon" href="<?= e(BASE_URL) ?>/assets/front/images/favicon.png">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/front/vendor/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/front/css/vendor-icons.min.css">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/front/css/action-icons.css">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/front/css/design-system.css">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/front/css/home.css">
  <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/custom.css">
  <script src="<?= e(BASE_URL) ?>/assets/front/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
</head>
<body class="td-page">
  <header class="site-header fixed-top">
    <div class="td-container header-inner">
      <a class="brand" href="<?= e(BASE_URL) ?>/index.php">
        <span class="brand-mark" aria-hidden="true">C</span>
        <span>ComplainTrack<span class="brand-dot">.</span></span>
      </a>
      <span class="header-label">Layanan Pengaduan &amp; Aspirasi</span>
      <nav class="site-navigation" id="site-navigation" aria-label="Navigasi publik">
        <a href="<?= e(BASE_URL) ?>/index.php">Beranda</a>
        <a href="<?= e(BASE_URL) ?>/modules/publik/cek-status.php" aria-current="page">Cek Status</a>
        <span class="nav-divider" aria-hidden="true"></span>
        <span class="nav-actions">
          <a class="btn td-button td-button--secondary nav-signin" href="<?= e(BASE_URL) ?>/modules/auth/login.php">
            <i class="icon fa-solid fa-right-to-bracket"></i> Masuk
          </a>
          <a class="btn td-button td-button--primary nav-contact" href="<?= e(BASE_URL) ?>/modules/auth/register.php">
            Daftar Pelapor
          </a>
        </span>
      </nav>
    </div>
  </header>

  <main id="main-content" class="td-container" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
          <div class="card-body p-4 p-md-5">
            <div class="mb-4">
              <span class="badge bg-primary-subtle text-primary mb-2">Pelacakan Tiket Publik</span>
              <h1 class="h3 fw-bold mb-1">Cek Status Pengaduan</h1>
              <p class="text-muted mb-0">Masukkan kode pengaduan dan nomor HP pelapor untuk melihat progres penanganan.</p>
            </div>

            <?php if ($error_msg !== null): ?>
              <div class="alert alert-danger" role="alert">
                <i class="fa-solid fa-circle-exclamation me-1"></i> <?= e($error_msg) ?>
              </div>
            <?php endif; ?>

            <form method="POST" action="" class="row g-3 needs-validation" novalidate>
              <?= csrf_field() ?>
              <div class="col-12 col-md-6">
                <label for="kode_pengaduan" class="form-label fw-semibold">Kode Pengaduan <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg" id="kode_pengaduan" name="kode_pengaduan"
                       value="<?= e($kode_input) ?>" placeholder="Contoh: CT-2026-0001" required>
              </div>
              <div class="col-12 col-md-6">
                <label for="no_hp" class="form-label fw-semibold">Nomor HP Pelapor <span class="text-danger">*</span></label>
                <input type="tel" class="form-control form-control-lg" id="no_hp" name="no_hp"
                       value="<?= e($hp_input) ?>" placeholder="Contoh: 081234567890" required>
              </div>
              <div class="col-12 d-grid d-md-flex justify-content-md-end mt-3">
                <button type="submit" class="btn td-button td-button--primary btn-lg px-4">
                  <i class="fa-solid fa-magnifying-glass me-2"></i> Lacak Status
                </button>
              </div>
            </form>
          </div>
        </div>

        <?php if ($hasil): ?>
          <?php
            $badge_pub = match ($hasil['status']) {
                'Menunggu' => 'text-bg-warning',
                'Diproses' => 'text-bg-primary',
                'Selesai'  => 'text-bg-success',
                default    => 'text-bg-secondary',
            };
          ?>
          <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-4 border-bottom">
                <div>
                  <div class="small text-muted mb-1">
                    Kode Tiket: <strong><?= e($hasil['kode_pengaduan']) ?></strong> &middot; Kategori: <strong><?= e($hasil['nama_kategori']) ?></strong>
                  </div>
                  <h2 class="h4 fw-bold mb-1"><?= e($hasil['judul_pengaduan']) ?></h2>
                  <div class="small text-muted">Tanggal Pengajuan: <?= e(date('d M Y', strtotime($hasil['tanggal_pengaduan']))) ?></div>
                </div>
                <span class="badge rounded-pill <?= $badge_pub ?> fs-6 px-3 py-2"><?= e($hasil['status']) ?></span>
              </div>

              <h3 class="h6 fw-bold text-uppercase text-muted mb-3">Linimasa Penanganan</h3>
              <div class="border-start border-2 border-primary ps-3 ms-2">
                <?php foreach ($riwayat as $item): ?>
                  <div class="mb-4 position-relative">
                    <div class="small text-muted"><?= e(date('d M Y, H:i', strtotime($item['tanggal_tindak_lanjut']))) ?></div>
                    <div class="fw-semibold text-primary mb-1">Status diperbarui: <?= e($item['status_progress']) ?></div>
                    <p class="mb-0 text-dark"><?= nl2br(e($item['tanggapan'])) ?></p>
                  </div>
                <?php endforeach; ?>

                <div class="position-relative">
                  <div class="small text-muted"><?= e(date('d M Y, H:i', strtotime($hasil['created_at']))) ?></div>
                  <div class="fw-semibold text-warning-emphasis mb-1">Laporan Diterima (Menunggu)</div>
                  <p class="mb-0 text-muted">Pengaduan tercatat di sistem dan menunggu peninjauan petugas.</p>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="site-footer td-container">
    <div class="footer-bottom">
      <span>&copy; 2026 ComplainTrack &mdash; TimPuk</span>
      <span>Sistem Informasi Manajemen Pengaduan &amp; Aspirasi</span>
    </div>
  </footer>
</body>
</html>