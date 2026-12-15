<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['pelapor', 'admin']);

$id_pengaduan = (int) ($_GET['id'] ?? 0);
if ($id_pengaduan <= 0) {
    http_response_code(404);
    require __DIR__ . '/../../error-404.php';
    exit;
}

$role = $_SESSION['user']['role'] ?? '';
$id_user = (int) ($_SESSION['user']['id_user'] ?? 0);

// Ambil data pengaduan + id_user pemiliknya
$stmt = $conn->prepare(
    "SELECT p.*, pl.id_user AS pemilik_user_id
     FROM pengaduan p
     JOIN pelapor pl ON p.id_pelapor = pl.id_pelapor
     WHERE p.id_pengaduan = ? LIMIT 1"
);
$stmt->bind_param('i', $id_pengaduan);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    http_response_code(404);
    require __DIR__ . '/../../error-404.php';
    exit;
}

// Cek hak akses & aturan bisnis (BR-05 & BR-06)
// IDOR dicek lebih dulu supaya pelapor selalu mendapat 403 untuk pengaduan orang lain,
// apa pun statusnya (tidak boleh ada bocor status lewat perbedaan respons).
if ($role === 'pelapor' && (int) $data['pemilik_user_id'] !== $id_user) {
    http_response_code(403);
    require __DIR__ . '/../../error-403.php';
    exit;
}

if ($data['status'] === 'Selesai') {
    set_flash('danger', 'Pengaduan yang sudah Selesai bersifat final dan tidak dapat diubah.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

if ($role === 'pelapor' && $data['status'] !== 'Menunggu') {
    set_flash('danger', 'Pengaduan yang sudah diproses tidak dapat diubah oleh pelapor.');
    header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
    exit;
}

$kategori_list = [];
$res_kat = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
while ($row = $res_kat->fetch_assoc()) {
    $kategori_list[] = $row;
}

$errors = [];
$old = [
    'jenis_laporan'     => $data['jenis_laporan'],
    'id_kategori'       => (int) $data['id_kategori'],
    'judul_pengaduan'   => $data['judul_pengaduan'],
    'isi_pengaduan'     => $data['isi_pengaduan'],
    'lokasi'            => $data['lokasi'] ?? '',
    'tanggal_pengaduan' => $data['tanggal_pengaduan'],
    'prioritas'         => $data['prioritas'],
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

    // Lampiran bersifat opsional saat edit (jika diisi, validasi & ganti file lama)
    $ganti_lampiran = false;
    $nama_file_baru = $data['lampiran'];

    if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['lampiran']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Terjadi kesalahan saat mengunggah file lampiran baru.';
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
                $ganti_lampiran = true;
                $nama_file_baru = bin2hex(random_bytes(16)) . '.' . $ext;
            }
        }
    }

    if (empty($errors)) {
        $upload_dir = __DIR__ . '/../../uploads/lampiran/';
        $tujuan_baru = $upload_dir . $nama_file_baru;

        if ($ganti_lampiran && !move_uploaded_file($_FILES['lampiran']['tmp_name'], $tujuan_baru)) {
            $errors[] = 'Gagal mengunggah file lampiran baru.';
        } else {
            $lokasi_val = $old['lokasi'] !== '' ? $old['lokasi'] : null;
            $stmt_upd = $conn->prepare(
                "UPDATE pengaduan
                 SET id_kategori = ?, jenis_laporan = ?, judul_pengaduan = ?, isi_pengaduan = ?,
                     lokasi = ?, tanggal_pengaduan = ?, lampiran = ?, prioritas = ?
                 WHERE id_pengaduan = ?"
            );
            $stmt_upd->bind_param(
                'isssssssi',
                $old['id_kategori'],
                $old['jenis_laporan'],
                $old['judul_pengaduan'],
                $old['isi_pengaduan'],
                $lokasi_val,
                $old['tanggal_pengaduan'],
                $nama_file_baru,
                $old['prioritas'],
                $id_pengaduan
            );

            if ($stmt_upd->execute()) {
                // Hapus file lampiran lama jika berhasil diganti (FR-PGD-05)
                if ($ganti_lampiran && !empty($data['lampiran'])) {
                    $file_lama = $upload_dir . basename($data['lampiran']);
                    if (is_file($file_lama)) {
                        unlink($file_lama);
                    }
                }
                $stmt_upd->close();
                set_flash('success', 'Perubahan pengaduan <strong>' . e($data['kode_pengaduan']) . '</strong> berhasil disimpan.');
                header('Location: ' . BASE_URL . '/modules/pengaduan/detail.php?id=' . $id_pengaduan);
                exit;
            } else {
                $stmt_upd->close();
                if ($ganti_lampiran && is_file($tujuan_baru)) {
                    unlink($tujuan_baru);
                }
                $errors[] = 'Gagal memperbarui data pengaduan.';
            }
        }
    }
}

$page_title = 'Ubah Pengaduan ' . $data['kode_pengaduan'];
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <div class="page-heading">
      <div>
        <div class="page-eyebrow">Tiket #<?= e($data['kode_pengaduan']) ?></div>
        <h1>Ubah Pengaduan atau Aspirasi</h1>
        <p>Perbarui rincian laporan sebelum status laporan selesai.</p>
      </div>
      <div class="page-actions">
        <a href="<?= e(BASE_URL) ?>/modules/pengaduan/detail.php?id=<?= $id_pengaduan ?>" class="btn td-button td-button--secondary">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke Detail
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
      <form class="panel needs-validation" id="form-edit-pengaduan" method="POST" action="" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <div class="panel-heading">
          <div>
            <h2>Formulir Perubahan Laporan</h2>
            <p>Biarkan kolom lampiran kosong jika tidak ingin mengganti bukti sebelumnya.</p>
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
                   value="<?= e($old['judul_pengaduan']) ?>" required minlength="5" maxlength="150">
          </div>

          <div class="field">
            <label for="isi_pengaduan">Uraian Lengkap <span class="text-danger">*</span></label>
            <textarea id="isi_pengaduan" name="isi_pengaduan" class="form-control" rows="6" required minlength="15"><?= e($old['isi_pengaduan']) ?></textarea>
          </div>

          <div class="form-grid">
            <div class="field">
              <label for="lokasi">Lokasi Kejadian / Unit Terkait</label>
              <input class="form-control" id="lokasi" name="lokasi" type="text" value="<?= e($old['lokasi']) ?>" maxlength="120">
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
            <label for="lampiran">Ganti Bukti Lampiran (Opsional)</label>
            <input id="lampiran" name="lampiran" class="form-control" type="file"
                   accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
            <small class="text-muted">Format: <strong>JPG, JPEG, PNG, atau PDF</strong> (Maksimal <strong>5 MB</strong>). File lama akan otomatis terhapus jika diganti.</small>
            <?php if (!empty($data['lampiran'])): ?>
              <div class="mt-2">
                <a href="<?= e(BASE_URL) ?>/uploads/lampiran/<?= e($data['lampiran']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                  <i class="fa-solid fa-paperclip me-1"></i> Lihat Lampiran Saat Ini
                </a>
              </div>
            <?php endif; ?>
            <div class="invalid-feedback" id="lampiran-error">Format atau ukuran file tidak sesuai (JPG/PNG/PDF, maks. 5 MB).</div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Simpan Perubahan
            </button>
            <a href="<?= e(BASE_URL) ?>/modules/pengaduan/detail.php?id=<?= $id_pengaduan ?>" class="text-link">Batal</a>
          </div>
        </div>
      </form>
    </div>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>

<script>
  const form = document.getElementById('form-edit-pengaduan');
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