<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['pelapor', 'petugas', 'admin']);

$role = $_SESSION['user']['role'] ?? '';
$id_user = (int) ($_SESSION['user']['id_user'] ?? 0);

// Jika pelapor, ambil id_pelapor miliknya (pembatasan data milik sendiri)
$id_pelapor_sesi = 0;
if ($role === 'pelapor') {
    $stmt_plp = $conn->prepare("SELECT id_pelapor FROM pelapor WHERE id_user = ? LIMIT 1");
    $stmt_plp->bind_param('i', $id_user);
    $stmt_plp->execute();
    $baris_plp = $stmt_plp->get_result()->fetch_assoc();
    $id_pelapor_sesi = (int) ($baris_plp['id_pelapor'] ?? 0);
    $stmt_plp->close();
}

// Hitung ringkasan per status untuk kartu strip atas
$counts = ['total' => 0, 'Menunggu' => 0, 'Diproses' => 0, 'Selesai' => 0];
if ($role === 'pelapor') {
    $stmt_cnt = $conn->prepare("SELECT status, COUNT(*) AS jml FROM pengaduan WHERE id_pelapor = ? GROUP BY status");
    $stmt_cnt->bind_param('i', $id_pelapor_sesi);
} else {
    $stmt_cnt = $conn->prepare("SELECT status, COUNT(*) AS jml FROM pengaduan GROUP BY status");
}
$stmt_cnt->execute();
$res_cnt = $stmt_cnt->get_result();
while ($r = $res_cnt->fetch_assoc()) {
    if (isset($counts[$r['status']])) {
        $counts[$r['status']] = (int) $r['jml'];
    }
    $counts['total'] += (int) $r['jml'];
}
$stmt_cnt->close();

// Ambil daftar kategori untuk dropdown filter
$kategori_list = [];
$res_kat = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
while ($row = $res_kat->fetch_assoc()) {
    $kategori_list[] = $row;
}

// Parameter pencarian & filter gabungan (FR-PGD-02)
$q             = trim($_GET['q'] ?? '');
$status        = trim($_GET['status'] ?? '');
$id_kategori   = (int) ($_GET['id_kategori'] ?? 0);
$prioritas     = trim($_GET['prioritas'] ?? '');
$jenis_laporan = trim($_GET['jenis_laporan'] ?? '');
$tgl_mulai     = trim($_GET['tgl_mulai'] ?? '');
$tgl_selesai   = trim($_GET['tgl_selesai'] ?? '');
$page          = max(1, (int) ($_GET['page'] ?? 1));
$limit         = 10;
$offset        = ($page - 1) * $limit;

$where = [];
$types = '';
$params = [];

if ($role === 'pelapor') {
    $where[] = "p.id_pelapor = ?";
    $types .= 'i';
    $params[] = $id_pelapor_sesi;
}

if ($q !== '') {
    $where[] = "(p.kode_pengaduan LIKE ? OR p.judul_pengaduan LIKE ? OR pl.nama_pelapor LIKE ?)";
    $like_q = "%{$q}%";
    $types .= 'sss';
    $params[] = $like_q;
    $params[] = $like_q;
    $params[] = $like_q;
}

if (in_array($status, ['Menunggu', 'Diproses', 'Selesai'], true)) {
    $where[] = "p.status = ?";
    $types .= 's';
    $params[] = $status;
}

if ($id_kategori > 0) {
    $where[] = "p.id_kategori = ?";
    $types .= 'i';
    $params[] = $id_kategori;
}

if (in_array($prioritas, ['Rendah', 'Sedang', 'Tinggi'], true)) {
    $where[] = "p.prioritas = ?";
    $types .= 's';
    $params[] = $prioritas;
}

if (in_array($jenis_laporan, ['Pengaduan', 'Aspirasi'], true)) {
    $where[] = "p.jenis_laporan = ?";
    $types .= 's';
    $params[] = $jenis_laporan;
}

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_mulai)) {
    $where[] = "p.tanggal_pengaduan >= ?";
    $types .= 's';
    $params[] = $tgl_mulai;
}

if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl_selesai)) {$where[] = "p.tanggal_pengaduan <= ?";
    $types .= 's';
    $params[] =$tgl_selesai;
}

$where_sql = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Hitung total baris hasil filter untuk pagination
$sql_total = "SELECT COUNT(*) AS total
              FROM pengaduan p
              JOIN pelapor pl ON p.id_pelapor = pl.id_pelapor
              JOIN kategori k ON p.id_kategori = k.id_kategori
              {$where_sql}";
$stmt_total = $conn->prepare($sql_total);
if ($types !== '') {$stmt_total->bind_param($types, ...$params);
}
$stmt_total->execute();$total_rows = (int) ($stmt_total->get_result()->fetch_assoc()['total'] ?? 0);$stmt_total->close();

$total_pages = max(1, (int) ceil($total_rows / $limit));
if ($page >$total_pages) {
    $page =$total_pages;
    $offset = ($page - 1) *$limit;
}

// Ambil data halaman aktif
$sql_data = "SELECT p.*, pl.nama_pelapor, pl.no_hp, pl.id_user AS pemilik_user_id, k.nama_kategori
             FROM pengaduan p
             JOIN pelapor pl ON p.id_pelapor = pl.id_pelapor
             JOIN kategori k ON p.id_kategori = k.id_kategori
             {$where_sql}
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?";
$stmt_data =$conn->prepare($sql_data);$types_data = $types . 'ii';$params_data = array_merge($params, [$limit, $offset]);$stmt_data->bind_param($types_data, ...$params_data);
$stmt_data->execute();$pengaduan_list = $stmt_data->get_result()->fetch_all(MYSQLI_ASSOC);$stmt_data->close();

// Helper URL pagination agar filter tetap aktif saat pindah halaman
function build_page_url(int $target_page): string {
    $query =$_GET;
    $query['page'] =$target_page;
    return '?' . http_build_query($query);
}

$page_title = 'Daftar Pengaduan';
require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) render_flash(); ?>

    <div class="page-heading">
      <div>
        <h1><?= $role === 'pelapor' ? 'Pengaduan Saya' : 'Daftar Pengaduan & Aspirasi' ?></h1>
        <p>Pantau dan kelola laporan yang masuk secara terstruktur.</p>
      </div>
      <?php if ($role === 'pelapor'): ?>
        <div class="page-actions">
          <a href="<?= e(BASE_URL) ?>/modules/pengaduan/tambah.php" class="btn td-button td-button--primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Buat Pengaduan
          </a>
        </div>
      <?php endif; ?>
    </div>

    <!-- Strip Filter Cepat per Status -->
    <div class="hd-queue-strip" aria-label="Ringkasan status pengaduan">
      <a href="index.php" class="btn hd-queue-item <?= $status === '' ? 'is-active' : '' ?>">
        <span class="stat-icon hd-bg-blue"><i class="fa-solid fa-inbox"></i></span>
        <span>Semua Laporan<strong><?= $counts['total'] ?></strong></span>
      </a>
      <a href="index.php?status=Menunggu" class="btn hd-queue-item <?= $status === 'Menunggu' ? 'is-active' : '' ?>">
        <span class="stat-icon hd-bg-peach"><i class="fa-solid fa-clock"></i></span>
        <span>Menunggu<strong><?= $counts['Menunggu'] ?></strong></span>
      </a>
      <a href="index.php?status=Diproses" class="btn hd-queue-item <?= $status === 'Diproses' ? 'is-active' : '' ?>">
        <span class="stat-icon hd-bg-lavender"><i class="fa-solid fa-spinner"></i></span>
        <span>Diproses<strong><?= $counts['Diproses'] ?></strong></span>
      </a>
      <a href="index.php?status=Selesai" class="btn hd-queue-item <?= $status === 'Selesai' ? 'is-active' : '' ?>">
        <span class="stat-icon hd-bg-mint"><i class="fa-solid fa-circle-check"></i></span>
        <span>Selesai<strong><?= $counts['Selesai'] ?></strong></span>
      </a>
    </div>

    <section class="panel hd-ticket-panel" aria-label="Tabel daftar pengaduan">
      <form method="GET" action="index.php" class="p-3 border-bottom">
        <div class="row g-2 align-items-end">
          <div class="col-12 col-md-4">
            <label class="form-label small fw-semibold mb-1" for="q">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                   placeholder="Kode tiket, judul, atau nama pelapor...">
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1" for="status">Status</label>
            <select class="form-select" id="status" name="status">
              <option value="">Semua Status</option>
              <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $st): ?>
                <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1" for="id_kategori">Kategori</label>
            <select class="form-select" id="id_kategori" name="id_kategori">
              <option value="">Semua Kategori</option>
              <?php foreach ($kategori_list as$kat): ?>
                <option value="<?= (int) $kat['id_kategori'] ?>" <?= $id_kategori === (int)$kat['id_kategori'] ? 'selected' : '' ?>>
                  <?= e($kat['nama_kategori']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1" for="prioritas">Prioritas</label>
            <select class="form-select" id="prioritas" name="prioritas">
              <option value="">Semua Prioritas</option>
              <?php foreach (['Rendah', 'Sedang', 'Tinggi'] as $pr): ?>
                <option value="<?= $pr ?>" <?= $prioritas === $pr ? 'selected' : '' ?>><?= $pr ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1" for="jenis_laporan">Jenis</label>
            <select class="form-select" id="jenis_laporan" name="jenis_laporan">
              <option value="">Semua Jenis</option>
              <option value="Pengaduan" <?= $jenis_laporan === 'Pengaduan' ? 'selected' : '' ?>>Pengaduan</option>
              <option value="Aspirasi" <?= $jenis_laporan === 'Aspirasi' ? 'selected' : '' ?>>Aspirasi</option>
            </select>
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1" for="tgl_mulai">Dari Tanggal</label>
            <input type="date" class="form-control" id="tgl_mulai" name="tgl_mulai" value="<?= e($tgl_mulai) ?>">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1" for="tgl_selesai">Sampai Tanggal</label>
            <input type="date" class="form-control" id="tgl_selesai" name="tgl_selesai" value="<?= e($tgl_selesai) ?>">
          </div>
          <div class="col-12 col-md-6 d-flex gap-2 justify-content-md-end mt-2 mt-md-0">
            <a href="index.php" class="btn td-button td-button--secondary">Reset</a>
            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-filter"></i> Terapkan Filter
            </button>
          </div>
        </div>
      </form>

      <div class="table-wrap table-responsive" tabindex="0" role="region" aria-label="Tabel pengaduan">
        <table class="data-table hd-ticket-table">
          <thead>
            <tr>
              <th scope="col">Kode &amp; Judul</th>
              <th scope="col">Kategori</th>
              <th scope="col">Pelapor</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Prioritas</th>
              <th scope="col">Status</th>
              <th scope="col" class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($pengaduan_list)): ?>
              <tr>
                <td colspan="7" class="text-center py-5 text-muted">
                  <i class="fa-solid fa-folder-open fa-2x mb-2 d-block"></i>
                  Belum ada data pengaduan atau aspirasi yang sesuai filter.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($pengaduan_list as$row): ?>
                <?php
                  $badge_status = match ($row['status']) {
                      'Menunggu' => 'status--amber',
                      'Diproses' => 'status--blue',
                      'Selesai'  => 'status--green',
                      default    => 'status--slate',
                  };
                  $badge_prioritas = match ($row['prioritas']) {
                      'Tinggi' => 'status--red',
                      'Sedang' => 'status--amber',
                      default  => 'status--slate',
                  };
                  $boleh_ubah_hapus = ($row['status'] !== 'Selesai') && (
                      ($role === 'admin') ||
                      ($role === 'pelapor' && (int)$row['pemilik_user_id'] === $id_user &&$row['status'] === 'Menunggu')
                  );
                ?>
                <tr>
                  <td>
                    <a class="hd-ticket-subject" href="detail.php?id=<?= (int) $row['id_pengaduan'] ?>">
                      <?= e($row['judul_pengaduan']) ?>
                    </a>
                    <span class="hd-row-meta">
                      <strong><?= e($row['kode_pengaduan']) ?></strong> &middot;
                      <span class="badge bg-light text-dark border"><?= e($row['jenis_laporan']) ?></span>
                    </span>
                  </td>
                  <td><?= e($row['nama_kategori']) ?></td>
                  <td>
                    <div class="hd-person">
                      <span><?= e($row['nama_pelapor']) ?><small><?= e($row['no_hp']) ?></small></span>
                    </div>
                  </td>
                  <td class="hd-updated"><?= e(date('d M Y', strtotime($row['tanggal_pengaduan']))) ?></td>
                  <td><span class="status <?= $badge_prioritas ?>"><?= e($row['prioritas']) ?></span></td>
                  <td><span class="status <?= $badge_status ?>"><?= e($row['status']) ?></span></td>
                  <td class="text-end text-nowrap">
                    <a href="detail.php?id=<?= (int) $row['id_pengaduan'] ?>" class="btn btn-sm btn-outline-primary" title="Detail">
                      <i class="fa-solid fa-eye"></i>
                    </a>
                    <?php if ($boleh_ubah_hapus): ?>
                      <a href="edit.php?id=<?= (int) $row['id_pengaduan'] ?>" class="btn btn-sm btn-outline-secondary" title="Ubah">
                        <i class="fa-solid fa-pen"></i>
                      </a>
                      <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-pengaduan"
                              data-bs-toggle="modal" data-bs-target="#modalHapusPengaduan"
                              data-id="<?= (int) $row['id_pengaduan'] ?>"
                              data-kode="<?= e($row['kode_pengaduan']) ?>"
                              data-judul="<?= e($row['judul_pengaduan']) ?>"
                              title="Hapus">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <?php if ($total_rows > 0): ?>
        <div class="hd-pagination d-flex flex-wrap justify-content-between align-items-center gap-2">
          <p class="mb-0 text-muted small">
            Menampilkan <strong><?= $offset + 1 ?>–<?= min($offset +$limit, $total_rows) ?></strong> dari <strong><?=$total_rows ?></strong> laporan
          </p>
          <nav aria-label="Navigasi halaman pengaduan">
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $page > 1 ? e(build_page_url($page - 1)) : '#' ?>">Sebelumnya</a>
              </li>
              <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                <li class="page-item <?= $p ===$page ? 'active' : '' ?>">
                  <a class="page-link" href="<?= e(build_page_url($p)) ?>"><?= $p ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?= $page >=$total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $page < $total_pages ? e(build_page_url($page + 1)) : '#' ?>">Berikutnya</a>
              </li>
            </ul>
          </nav>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapusPengaduan" tabindex="-1" aria-labelledby="modal-hapus-pengaduan-judul" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="hapus.php" class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="modal-hapus-pengaduan-judul">Konfirmasi Hapus Pengaduan</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <?= csrf_field() ?>
        <input type="hidden" name="id_pengaduan" id="hapus-id-pengaduan" value="">
        <p class="mb-2">Apakah Anda yakin ingin menghapus laporan berikut?</p>
        <div class="p-3 bg-light rounded border">
          <div class="small text-muted" id="hapus-kode-pengaduan"></div>
          <strong id="hapus-judul-pengaduan"></strong>
        </div>
        <p class="small text-danger mt-2 mb-0">
          <i class="fa-solid fa-triangle-exclamation me-1"></i> Tindakan ini permanen dan menghapus seluruh riwayat tanggapan serta file lampirannya.
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn td-button td-button--secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, Hapus Permanen</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.querySelectorAll('.btn-hapus-pengaduan').forEach(btn => {
    btn.addEventListener('click', () => {
      document.getElementById('hapus-id-pengaduan').value = btn.dataset.id;
      document.getElementById('hapus-kode-pengaduan').textContent = btn.dataset.kode;
      document.getElementById('hapus-judul-pengaduan').textContent = btn.dataset.judul;
    });
  });
</script>