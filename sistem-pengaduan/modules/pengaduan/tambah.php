<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['pelapor']);

$id_user = (int) ($_SESSION['user']['id_user'] ?? 0);

// Ambil id_pelapor milik akun yang sedang login
$stmt_plp = $conn->prepare("SELECT id_pelapor FROM pelapor WHERE id_user = ? LIMIT 1");
$stmt_plp->bind_param('i', $id_user);
$stmt_plp->execute();
$pelapor = $stmt_plp->get_result()->fetch_assoc();
$stmt_plp->close();

if (!$pelapor) {
    set_flash('danger', 'Data profil pelapor tidak ditemukan. Silakan hubungi admin.');
    header('Location: ' . BASE_URL . '/modules/dashboard/index.php');
    exit;
}
$id_pelapor = (int) $pelapor['id_pelapor'];

// Ambil daftar kategori untuk dropdown
$kategori_list = [];
$res_kat = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
while ($row = $res_kat->fetch_assoc()) {
    $kategori_list[] = $row;
}

$errors = [];
$old = [
    'jenis_laporan'     => 'Pengaduan',
    'id_kategori'       => '',
    'judul_pengaduan'   => '',
    'isi_pengaduan'     => '',
    'lokasi'            => '',
    'tanggal_pengaduan' => date('Y-m-d'),
    'prioritas'         => 'Sedang',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();

    $old['jenis_laporan']     = trim($_POST['jenis_laporan'] ?? '');
    $old['id_kategori']       = (int) ($_POST['id_kategori'] ?? 0);
    $old['judul_pengaduan']   = trim($_POST['judul_pengaduan'] ?? '');
    $old['isi_pengaduan']     = trim($_POST['isi_pengaduan'] ?? '');
    $old['lokasi']            = trim($_POST['lokasi'] ?? '');
    $old['tanggal_pengaduan'] = trim($_POST['tanggal_pengaduan'] ?? '');
    $old['prioritas']         = trim($_POST['prioritas'] ?? '');

    // Validasi input server-side
    if (!in_array($old['jenis_laporan'], ['Pengaduan', 'Aspirasi'], true)) {
        $errors[] = 'Jenis laporan tidak valid.';
    }
    if ($old['id_kategori'] <= 0) {
        $errors[] = 'Kategori laporan wajib dipilih.';
    }
    if (mb_strlen($old['judul_pengaduan']) < 5 || mb_strlen($old['judul_pengaduan']) > 150) {
        $errors[] = 'Judul laporan harus antara 5 hingga 150 karakter.';
    }
    if (mb_strlen($old['isi_pengaduan']) < 15) {
        $errors[] = 'Uraian laporan minimal 15 karakter.';
    }
    if (mb_strlen($old['lokasi']) > 120) {
        $errors[] = 'Lokasi maksimal 120 karakter.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $old['tanggal_pengaduan'])) {
        $errors[] = 'Format tanggal pengajuan tidak valid.';
    }
    if (!in_array($old['prioritas'], ['Rendah', 'Sedang', 'Tinggi'], true)) {
        $errors[] = 'Tingkat prioritas tidak valid.';
    }

    // Validasi lampiran wajib (BR-10: JPG, JPEG, PNG, PDF, maks 5 MB)
    $nama_file_baru = null;
    if (!isset($_FILES['lampiran']) || $_FILES['lampiran']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Bukti lampiran wajib diunggah.';
    } else {
        $file = $_FILES['lampiran'];
        $max_size = 5 * 1024 * 1024;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed_mime = ['image/jpeg', 'image/png', 'application/pdf'];

        if ($file['size'] > $max_size) {
            $errors[] = 'Ukuran file lampiran maksimal 5 MB.';
        } elseif (!in_array($ext, $allowed_ext, true) || !in_array($mime, $allowed_mime, true)) {
            $errors[] = 'Format lampiran harus JPG, JPEG, PNG, atau PDF.';
        } else {
            $nama_file_baru = bin2hex(random_bytes(16)) . '.' . $ext;
        }
    }

    if (empty($errors)) {
        $upload_dir = __DIR__ . '/../../uploads/lampiran/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $tujuan_file = $upload_dir . $nama_file_baru;

        if (!move_uploaded_file($_FILES['lampiran']['tmp_name'], $tujuan_file)) {
            $errors[] = 'Gagal menyimpan file lampiran ke server.';
        } else {
            $conn->begin_transaction();
            try {
                // Generator kode pengaduan otomatis: CT-TAHUN-NNNN (BR-07)
                $tahun = date('Y');
                $like_prefix = "CT-{$tahun}-%";
                $stmt_kode = $conn->prepare(
                    "SELECT MAX(CAST(SUBSTRING_INDEX(kode_pengaduan, '-', -1) AS UNSIGNED)) AS maks
                     FROM pengaduan WHERE kode_pengaduan LIKE ? FOR UPDATE"
                );
                $stmt_kode->bind_param('s', $like_prefix);
                $stmt_kode->execute();
                $maks = (int) ($stmt_kode->get_result()->fetch_assoc()['maks'] ?? 0);
                $stmt_kode->close();

                $kode_pengaduan = sprintf('CT-%s-%04d', $tahun, $maks + 1);
                $status_awal = 'Menunggu';
                $lokasi_val = $old['lokasi'] !== '' ? $old['lokasi'] : null;

                $stmt_ins = $conn->prepare(
                    "INSERT INTO pengaduan
                     (kode_pengaduan, id_pelapor, id_kategori, jenis_laporan, judul_pengaduan, isi_pengaduan, lokasi, tanggal_pengaduan, lampiran, prioritas, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt_ins->bind_param(
                    'siissssssss',
                    $kode_pengaduan,
                    $id_pelapor,
                    $old['id_kategori'],
                    $old['jenis_laporan'],
                    $old['judul_pengaduan'],
                    $old['isi_pengaduan'],
                    $lokasi_val,
                    $old['tanggal_pengaduan'],
                    $nama_file_baru,
                    $old['prioritas'],
                    $status_awal
                );
                $stmt_ins->execute();
                $stmt_ins->close();

                $conn->commit();
                set_flash('success', "Laporan berhasil dikirim dengan kode tiket <strong>" . e($kode_pengaduan) . "</strong>.");
                header('Location: ' . BASE_URL . '/modules/pengaduan/index.php');
                exit;
            } catch (Throwable $e) {
                $conn->rollback();
                if (file_exists($tujuan_file)) {
                    unlink($tujuan_file);
                }
                $errors[] = 'Terjadi kesalahan sistem saat menyimpan pengaduan. Silakan coba lagi.';
            }
        }
    }
}

$page_title = 'Buat Pengaduan Baru';
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <div class="page-heading">
      <div>
        <h1>Buat Pengaduan atau Aspirasi</h1>
        <p>Sampaikan laporan Anda dengan rinci agar petugas dapat segera menindaklanjuti.</p>
      </div>
      <div class="page-actions">
        <a href="<?= e(BASE_URL) ?>/modules/pengaduan/index.php" class="btn td-button td-button--secondary">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke Daftar
        </a>
      </div>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian formulir:</strong>
        <ul class="mb-0 mt-1">
          <?php foreach ($errors as $err): ?>
            <li><?= e($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="hd-create-grid">
      <form class="panel needs-validation" id="form-pengaduan" method="POST" action="" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="panel-heading">
          <div>
            <h2>Informasi Laporan</h2>
            <p>Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
          </div>
        </div>
        <div class="panel-body">
          <div class="form-grid">
            <div class="field">
              <label for="jenis_laporan">Jenis Laporan <span class="text-danger">*</span></label>
              <select class="form-select" id="jenis_laporan" name="jenis_laporan" required>
                <option value="Pengaduan" <?= $old['jenis_laporan'] === 'Pengaduan' ? 'selected' : '' ?>>Pengaduan (Keluhan / Masalah)</option>
                <option value="Aspirasi" <?= $old['jenis_laporan'] === 'Aspirasi' ? 'selected' : '' ?>>Aspirasi (Saran / Usulan)</option>
              </select>
            </div>
            <div class="field">
              <label for="id_kategori">Kategori <span class="text-danger">*</span></label>
              <select class="form-select" id="id_kategori" name="id_kategori" required>
                <option value="" disabled <?= $old['id_kategori'] === '' ? 'selected' : '' ?>>-- Pilih Kategori --</option>
                <?php foreach ($kategori_list as $kat): ?>
                  <option value="<?= (int) $kat['id_kategori'] ?>" <?= (int) $old['id_kategori'] === (int) $kat['id_kategori'] ? 'selected' : '' ?>>
                    <?= e($kat['nama_kategori']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="field">
            <label for="judul_pengaduan">Judul Laporan <span class="text-danger">*</span></label>
            <input class="form-control" id="judul_pengaduan" name="judul_pengaduan" type="text"
                   value="<?= e($old['judul_pengaduan']) ?>" placeholder="Contoh: AC Ruang Kuliah IF-104 Mati Total" required minlength="5" maxlength="150">
          </div>

          <div class="field">
            <label for="isi_pengaduan">Uraian Lengkap <span class="text-danger">*</span></label>
            <textarea id="isi_pengaduan" name="isi_pengaduan" class="form-control" rows="6" required minlength="15"
                      placeholder="Jelaskan kronologi kejadian, detail permasalahan, atau usulan aspirasi Anda..."><?= e($old['isi_pengaduan']) ?></textarea>
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="lokasi">Lokasi Kejadian / Unit Terkait</label>
              <input class="form-control" id="lokasi" name="lokasi" type="text" value="<?= e($old['lokasi']) ?>"
                     placeholder="Contoh: Gedung Teknik Informatika Lt. 2" maxlength="120">
            </div>
            <div class="field">
              <label for="tanggal_pengaduan">Tanggal Kejadian / Pengajuan <span class="text-danger">*</span></label>
              <input class="form-control" id="tanggal_pengaduan" name="tanggal_pengaduan" type="date"
                     value="<?= e($old['tanggal_pengaduan']) ?>" required>
            </div>
            <div class="field">
              <label for="prioritas">Tingkat Prioritas <span class="text-danger">*</span></label>
              <select class="form-select" id="prioritas" name="prioritas" required>
                <option value="Rendah" <?= $old['prioritas'] === 'Rendah' ? 'selected' : '' ?>>Rendah</option>
                <option value="Sedang" <?= $old['prioritas'] === 'Sedang' ? 'selected' : '' ?>>Sedang</option>
                <option value="Tinggi" <?= $old['prioritas'] === 'Tinggi' ? 'selected' : '' ?>>Tinggi</option>
              </select>
            </div>
          </div>

          <div class="field">
            <label for="lampiran">Bukti Lampiran <span class="text-danger">*</span></label>
            <input id="lampiran" name="lampiran" class="form-control" type="file"
                   accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf" required>
            <small class="text-muted">Wajib diisi. Format: <strong>JPG, JPEG, PNG, atau PDF</strong> (Maksimal <strong>5 MB</strong>).</small>
            <div class="invalid-feedback" id="lampiran-error">Lampiran wajib diunggah (JPG/PNG/PDF, maks. 5 MB).</div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Kirim Pengaduan
            </button>
            <a href="<?= e(BASE_URL) ?>/modules/pengaduan/index.php" class="text-link">Batal</a>
          </div>
        </div>
      </form>

      <aside class="stack">
        <div class="hd-create-guide">
          <span class="hd-guide-glyph"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
          <h2>Detail yang jelas.<br>Penanganan lebih cepat.</h2>
          <p>Laporan yang lengkap memudahkan petugas memverifikasi masalah.</p>
          <ol>
            <li><strong>Tulis judul spesifik</strong><span>Sebutkan inti masalah dan lokasi singkatnya.</span></li>
            <li><strong>Sertakan bukti visual</strong><span>Unggah foto kondisi lapangan atau dokumen pendukung (maks. 5 MB).</span></li>
            <li><strong>Simpan kode tiket</strong><span>Gunakan kode tiket &amp; nomor HP untuk memantau progres secara publik.</span></li>
          </ol>
        </div>
      </aside>
    </div>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>

<script>
  const form = document.getElementById('form-pengaduan');
  const fileInput = document.getElementById('lampiran');
  const fileError = document.getElementById('lampiran-error');
  const maxBytes = 5 * 1024 * 1024;
  const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];

  fileInput.addEventListener('change', () => {
    fileInput.setCustomValidity('');
    const file = fileInput.files[0];
    if (!file) return;
    if (!allowedTypes.includes(file.type)) {
      const msg = 'Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau PDF.';
      fileInput.setCustomValidity(msg);
      fileError.textContent = msg;
    } else if (file.size > maxBytes) {
      const msg = 'Ukuran file melebihi batas maksimal 5 MB.';
      fileInput.setCustomValidity(msg);
      fileError.textContent = msg;
    }
  });

  form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.classList.add('was-validated');
  });
</script>