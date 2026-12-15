<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['pelapor', 'petugas', 'admin']);

$id_pengaduan = (int) ($_GET['id'] ?? 0);
if ($id_pengaduan <= 0) {
    http_response_code(404);
    require __DIR__ . '/../../error-404.php';
    exit;
}

$role = $_SESSION['user']['role'] ?? '';
$id_user = (int) ($_SESSION['user']['id_user'] ?? 0);

// Ambil detail pengaduan + pelapor + kategori
$stmt = $conn->prepare(
    "SELECT p.*, pl.no_identitas, pl.nama_pelapor, pl.email AS email_pelapor,
            pl.no_hp, pl.alamat, pl.id_user AS pemilik_user_id, k.nama_kategori
     FROM pengaduan p
     JOIN pelapor pl ON p.id_pelapor = pl.id_pelapor
     JOIN kategori k ON p.id_kategori = k.id_kategori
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

// Anti-IDOR: Pelapor A tidak boleh membuka detail milik pelapor B
if ($role === 'pelapor' && (int) $data['pemilik_user_id'] !== $id_user) {
    http_response_code(403);
    require __DIR__ . '/../../error-403.php';
    exit;
}

// Ambil linimasa riwayat tindak lanjut
$stmt_tl = $conn->prepare(
    "SELECT tl.*, u.nama_lengkap AS nama_petugas, u.role AS role_petugas
     FROM tindak_lanjut tl
     JOIN users u ON tl.id_user = u.id_user
     WHERE tl.id_pengaduan = ?
     ORDER BY tl.tanggal_tindak_lanjut ASC, tl.id_tindak_lanjut ASC"
);
$stmt_tl->bind_param('i', $id_pengaduan);
$stmt_tl->execute();
$riwayat_tl = $stmt_tl->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_tl->close();

$is_selesai = ($data['status'] === 'Selesai');
$boleh_edit_pengaduan = !$is_selesai && (
    ($role === 'admin') ||
    ($role === 'pelapor' && (int) $data['pemilik_user_id'] === $id_user && $data['status'] === 'Menunggu')
);
$boleh_tindak_lanjut = !$is_selesai && in_array($role, ['petugas', 'admin'], true);

$badge_status = match ($data['status']) {
    'Menunggu' => 'status--amber',
    'Diproses' => 'status--blue',
    'Selesai'  => 'status--green',
    default    => 'status--slate',
};

$page_title = 'Detail Pengaduan ' . $data['kode_pengaduan'];
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) render_flash(); ?>

    <div class="page-heading">
      <div>
        <div class="page-eyebrow">Tiket #<?= e($data['kode_pengaduan']) ?> &middot; <?= e($data['jenis_laporan']) ?></div>
        <h1><?= e($data['judul_pengaduan']) ?></h1>
        <p>Dilaporkan oleh <?= e($data['nama_pelapor']) ?> &middot; <?= e(date('d M Y', strtotime($data['tanggal_pengaduan']))) ?></p>
      </div>
      <div class="page-actions">
        <a href="<?= e(BASE_URL) ?>/modules/pengaduan/index.php" class="btn td-button td-button--secondary">
          <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <?php if ($boleh_edit_pengaduan): ?>
          <a href="<?= e(BASE_URL) ?>/modules/pengaduan/edit.php?id=<?= $id_pengaduan ?>" class="btn td-button td-button--secondary">
            <i class="fa-solid fa-pen"></i> Ubah Laporan
          </a>
        <?php endif; ?>
      </div>
    </div>

    <div class="hd-detail-summary">
      <div>
        <span class="status <?= $badge_status ?>"><?= e($data['status']) ?></span>
        <span class="status <?= $data['prioritas'] === 'Tinggi' ? 'status--red' : ($data['prioritas'] === 'Sedang' ? 'status--amber' : 'status--slate') ?>">
          Prioritas <?= e($data['prioritas']) ?>
        </span>
        <span><i class="fa-solid fa-folder"></i> <?= e($data['nama_kategori']) ?></span>
      </div>
      <?php if (!empty($data['lokasi'])): ?>
        <p><i class="fa-solid fa-location-dot"></i> Lokasi: <strong><?= e($data['lokasi']) ?></strong></p>
      <?php endif; ?>
    </div>

    <div class="hd-detail-grid">
      <!-- Kolom Kiri: Uraian, Linimasa, & Form Tindak Lanjut -->
      <div class="hd-conversation-column">
        <div class="hd-conversation-label">
          <h2>Uraian Laporan &amp; Riwayat Tindak Lanjut</h2>
          <span><?= count($riwayat_tl) ?> riwayat tanggapan</span>
        </div>

        <div class="hd-messages">
          <!-- Laporan Awal -->
          <article class="hd-message">
            <div class="hd-message-heading">
              <div>
                <h2><?= e($data['nama_pelapor']) ?> <span class="badge bg-secondary ms-1">Pelapor</span></h2>
                <p><?= e($data['no_hp']) ?><?= !empty($data['email_pelapor']) ? ' &middot; ' . e($data['email_pelapor']) : '' ?></p>
              </div>
              <time><?= e(date('d M Y, H:i', strtotime($data['created_at']))) ?></time>
            </div>
            <div class="hd-message-copy">
              <p><?= nl2br(e($data['isi_pengaduan'])) ?></p>
              <?php if (!empty($data['lampiran'])): ?>
                <div class="mt-3 pt-2 border-top">
                  <span class="small text-muted d-block mb-1">Bukti Lampiran:</span>
                  <a href="<?= e(BASE_URL) ?>/uploads/lampiran/<?= e($data['lampiran']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-paperclip me-1"></i> Lihat / Unduh Lampiran
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </article>

          <!-- Linimasa Riwayat Tindak Lanjut -->
          <?php foreach ($riwayat_tl as $tl): ?>
            <?php
              $tl_badge = $tl['status_progress'] === 'Selesai' ? 'status--green' : ($tl['status_progress'] === 'Diproses' ? 'status--blue' : 'status--amber');
              $boleh_edit_tl = !$is_selesai && (
                  ($role === 'admin') ||
                  ($role === 'petugas' && (int) $tl['id_user'] === $id_user)
              );
            ?>
            <article class="hd-message hd-message--agent">
              <div class="hd-message-heading">
                <div>
                  <h2><?= e($tl['nama_petugas']) ?> <span class="status <?= $tl_badge ?>"><?= e($tl['status_progress']) ?></span></h2>
                  <p><?= ucfirst(e($tl['role_petugas'])) ?></p>
                </div>
                <div class="ms-auto d-flex align-items-center gap-2">
                  <time><?= e(date('d M Y, H:i', strtotime($tl['tanggal_tindak_lanjut']))) ?></time>
                  <?php if ($boleh_edit_tl): ?>
                    <button type="button" class="btn btn-sm btn-link text-secondary p-0 btn-edit-tanggapan"
                            data-bs-toggle="modal" data-bs-target="#modalEditTanggapan"
                            data-id="<?= (int) $tl['id_tindak_lanjut'] ?>"
                            data-tanggapan="<?= e($tl['tanggapan']) ?>"
                            title="Ubah teks tanggapan">
                      <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                  <?php endif; ?>
                </div>
              </div>
              <div class="hd-message-copy">
                <p><?= nl2br(e($tl['tanggapan'])) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($boleh_tindak_lanjut): ?>
          <form class="panel hd-reply-composer needs-validation" method="POST" action="<?= e(BASE_URL) ?>/modules/tindak-lanjut/simpan.php" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="id_pengaduan" value="<?= $id_pengaduan ?>">
            <div class="hd-composer-tabs">
              <span class="fw-semibold text-primary"><i class="fa-solid fa-reply me-1"></i> Tambah Tindak Lanjut</span>
            </div>
            <div class="p-3">
              <div class="mb-3">
                <label class="form-label fw-semibold" for="status_progress">Perbarui Status Pengaduan <span class="text-danger">*</span></label>
                <select class="form-select" id="status_progress" name="status_progress" required>
                  <!-- BR-02 & BR-04: Status hanya boleh maju (Menunggu -> Diproses/Selesai; Diproses -> Diproses/Selesai) -->
                  <option value="Diproses" selected>Diproses (Sedang dalam penanganan)</option>
                  <option value="Selesai">Selesai (Laporan tuntas &amp; dikunci)</option>
                </select>
                <div class="form-text">Status tidak dapat dimundurkan. Status <strong>Selesai</strong> bersifat final.</div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold" for="tanggapan">Isi Tanggapan <span class="text-danger">*</span></label>
                <textarea class="form-control" id="tanggapan" name="tanggapan" rows="4" required minlength="5"
                          placeholder="Tuliskan langkah penanganan atau hasil penyelesaian..."></textarea>
                <div class="invalid-feedback">Tanggapan wajib diisi minimal 5 karakter.</div>
              </div>
              <div class="d-flex justify-content-end">
                <button type="submit" class="btn td-button td-button--primary">
                  <i class="fa-solid fa-paper-plane"></i> Simpan Tindak Lanjut
                </button>
              </div>
            </div>
          </form>
        <?php elseif ($is_selesai): ?>
          <div class="callout callout--mint">
            <h3><i class="fa-solid fa-lock me-1"></i> Laporan Telah Selesai</h3>
            <p class="mb-0">Pengaduan ini berstatus <strong>Selesai</strong> dan bersifat final. Data laporan maupun tindak lanjut tidak dapat diubah lagi.</p>
          </div>
        <?php endif; ?>
      </div>

      <!-- Kolom Kanan: Metadata -->
      <aside class="hd-detail-sidebar">
        <section class="panel">
          <div class="panel-body">
            <div class="hd-sidebar-title">
              <h2>Rincian Tiket</h2>
              <i class="fa-solid fa-circle-info"></i>
            </div>
            <dl class="hd-facts">
              <div><dt>Kode Tiket</dt><dd><strong><?= e($data['kode_pengaduan']) ?></strong></dd></div>
              <div><dt>Jenis Laporan</dt><dd><?= e($data['jenis_laporan']) ?></dd></div>
              <div><dt>Kategori</dt><dd><?= e($data['nama_kategori']) ?></dd></div>
              <div><dt>Prioritas</dt><dd><?= e($data['prioritas']) ?></dd></div>
              <div><dt>Tanggal Lapor</dt><dd><?= e(date('d M Y', strtotime($data['tanggal_pengaduan']))) ?></dd></div>
              <div><dt>Status Terkini</dt><dd><span class="status <?= $badge_status ?>"><?= e($data['status']) ?></span></dd></div>
            </dl>
          </div>
        </section>

        <section class="panel">
          <div class="panel-body">
            <div class="hd-sidebar-title">
              <h2>Data Pelapor</h2>
              <i class="fa-solid fa-user"></i>
            </div>
            <div class="hd-customer-card">
              <h3><?= e($data['nama_pelapor']) ?></h3>
              <?php if (!empty($data['no_identitas'])): ?>
                <p>No. Identitas: <?= e($data['no_identitas']) ?></p>
              <?php endif; ?>
            </div>
            <dl class="hd-facts">
              <div><dt>No. HP / WA</dt><dd><?= e($data['no_hp']) ?></dd></div>
              <?php if (!empty($data['email_pelapor'])): ?>
                <div><dt>Email</dt><dd><?= e($data['email_pelapor']) ?></dd></div>
              <?php endif; ?>
              <?php if (!empty($data['alamat'])): ?>
                <div><dt>Alamat / Unit</dt><dd><?= e($data['alamat']) ?></dd></div>
              <?php endif; ?>
            </dl>
          </div>
        </section>
      </aside>
    </div>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>

<?php if (!$is_selesai && in_array($role, ['petugas', 'admin'], true)): ?>
  <div class="modal fade" id="modalEditTanggapan" tabindex="-1" aria-labelledby="modal-edit-tanggapan-judul" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form method="POST" action="<?= e(BASE_URL) ?>/modules/tindak-lanjut/edit.php" class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5" id="modal-edit-tanggapan-judul">Ubah Teks Tanggapan</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <?= csrf_field() ?>
          <input type="hidden" name="id_tindak_lanjut" id="edit-id-tindak-lanjut" value="">
          <input type="hidden" name="id_pengaduan" value="<?= $id_pengaduan ?>">
          <div class="mb-2">
            <label for="edit-teks-tanggapan" class="form-label fw-semibold">Isi Tanggapan</label>
            <textarea class="form-control" id="edit-teks-tanggapan" name="tanggapan" rows="4" required minlength="5"></textarea>
            <div class="form-text">Hanya teks tanggapan yang diperbarui tanpa mengubah riwayat status.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn td-button td-button--secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn td-button td-button--primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
  <script>
    document.querySelectorAll('.btn-edit-tanggapan').forEach(btn => {
      btn.addEventListener('click', () => {
        document.getElementById('edit-id-tindak-lanjut').value = btn.dataset.id;
        document.getElementById('edit-teks-tanggapan').value = btn.dataset.tanggapan;
      });
    });
  </script>
<?php endif; ?>