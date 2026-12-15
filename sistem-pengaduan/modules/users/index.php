<?php
// modules/users/index.php   (UI: Anggota 1 | query dan proses: Anggota 3)
// Halaman KHUSUS ADMIN: mengelola akun petugas dan admin.
// (Akun pelapor dibuat lewat registrasi, bukan dari halaman ini.)

require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/helpers.php';

wajib_login();
wajib_role(['admin']);

$page_title = 'Pengguna';

$q           = trim($_GET['q'] ?? '');
$filter_role = in_array($_GET['role_filter'] ?? '', ['admin', 'petugas'], true) ? $_GET['role_filter'] : '';
$id_saya     = (int) ($_SESSION['user']['id_user'] ?? 0);

$sql = "SELECT u.id_user, u.nama_lengkap, u.username, u.email, u.role, u.created_at,
               COUNT(t.id_tindak_lanjut) AS jumlah_tindak_lanjut
        FROM users u
        LEFT JOIN tindak_lanjut t ON t.id_user = u.id_user
        WHERE u.role IN ('admin', 'petugas')";

if ($q !== '') {
    $sql .= ' AND (u.nama_lengkap LIKE ? OR u.username LIKE ? OR u.email LIKE ?)';
}
if ($filter_role !== '') {
    $sql .= ' AND u.role = ?';
}
$sql .= ' GROUP BY u.id_user, u.nama_lengkap, u.username, u.email, u.role, u.created_at
          ORDER BY u.nama_lengkap ASC';

$stmt = $conn->prepare($sql);
if ($q !== '' && $filter_role !== '') {
    $kunci = "%{$q}%";
    $stmt->bind_param('ssss', $kunci, $kunci, $kunci, $filter_role);
} elseif ($q !== '') {
    $kunci = "%{$q}%";
    $stmt->bind_param('sss', $kunci, $kunci, $kunci);
} elseif ($filter_role !== '') {
    $stmt->bind_param('s', $filter_role);
}
$stmt->execute();
$daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';

$hapus_url   = BASE_URL . '/modules/users/hapus.php';
$hapus_field = 'id_user';
$kelas_role  = ['admin' => 'status--red', 'petugas' => 'status--blue'];
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) { render_flash(); } ?>

    <div class="page-heading">
      <div>
        <h1>Pengguna</h1>
        <p>Kelola akun admin dan petugas yang menangani pengaduan.</p>
      </div>
      <div class="page-actions">
        <a href="tambah.php" class="btn td-button td-button--primary">
          <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Pengguna
        </a>
      </div>
    </div>

    <section class="panel hd-ticket-panel" aria-label="Tabel pengguna">
      <form method="get" action="index.php" class="p-3 border-bottom">
        <div class="row g-2 align-items-end">
          <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold mb-1" for="q">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                   placeholder="Nama, username, atau email...">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small fw-semibold mb-1" for="role_filter">Peran</label>
            <select class="form-select" id="role_filter" name="role_filter">
              <option value="">Semua peran</option>
              <option value="admin" <?= $filter_role === 'admin' ? 'selected' : '' ?>>Admin</option>
              <option value="petugas" <?= $filter_role === 'petugas' ? 'selected' : '' ?>>Petugas</option>
            </select>
          </div>
          <div class="col-6 col-md-3 d-flex gap-2 justify-content-md-end">
            <a href="index.php" class="btn td-button td-button--secondary">Reset</a>
            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari
            </button>
          </div>
        </div>
      </form>

      <div class="table-wrap table-responsive" tabindex="0" role="region" aria-label="Tabel pengguna">
        <table class="data-table hd-ticket-table">
          <thead>
            <tr>
              <th scope="col">Pengguna</th>
              <th scope="col">Username</th>
              <th scope="col">Peran</th>
              <th scope="col">Tanggapan</th>
              <th scope="col">Dibuat</th>
              <th scope="col" class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($daftar)): ?>
              <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                  <i class="fa-solid fa-folder-open fa-2x mb-2 d-block" aria-hidden="true"></i>
                  Belum ada pengguna yang cocok.
                </td>
              </tr>
            <?php else: foreach ($daftar as $u): ?>
              <?php
                $inisial_u = '';
                foreach (array_slice(preg_split('/\s+/', trim($u['nama_lengkap'])), 0, 2) as $kata) {
                    $inisial_u .= strtoupper(substr($kata, 0, 1));
                }
                $akun_saya = ((int) $u['id_user'] === $id_saya);
                $pernah    = (int) $u['jumlah_tindak_lanjut'] > 0;
              ?>
              <tr>
                <td>
                  <div class="hd-person">
                    <span class="avatar avatar--lavender" aria-hidden="true"><?= e($inisial_u) ?></span>
                    <span>
                      <?= e($u['nama_lengkap']) ?><?= $akun_saya ? ' <span class="status status--green">Anda</span>' : '' ?>
                      <small><?= e($u['email']) ?></small>
                    </span>
                  </div>
                </td>
                <td><?= e($u['username']) ?></td>
                <td><span class="status <?= $kelas_role[$u['role']] ?? 'status--slate' ?>"><?= e(ucfirst($u['role'])) ?></span></td>
                <td><?= (int) $u['jumlah_tindak_lanjut'] ?> kali</td>
                <td class="hd-updated"><?= e(tanggal_indo($u['created_at'])) ?></td>
                <td class="text-end text-nowrap">
                  <a href="edit.php?id=<?= (int) $u['id_user'] ?>" class="btn btn-sm btn-outline-secondary" title="Ubah">
                    <i class="fa-solid fa-pen" aria-hidden="true"></i>
                  </a>
                  <?php if ($akun_saya || $pernah): ?>
                    <button type="button" class="btn btn-sm btn-outline-danger" disabled
                            title="<?= $akun_saya ? 'Tidak bisa menghapus akun sendiri' : 'Tidak bisa dihapus: akun ini sudah pernah menanggapi pengaduan' ?>">
                      <i class="fa-solid fa-trash" aria-hidden="true"></i>
                    </button>
                  <?php else: ?>
                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                            data-bs-toggle="modal" data-bs-target="#modal-hapus"
                            data-hapus-id="<?= (int) $u['id_user'] ?>"
                            data-hapus-nama="<?= e($u['nama_lengkap']) ?>">
                      <i class="fa-solid fa-trash" aria-hidden="true"></i>
                    </button>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>

      <?php if (!empty($daftar)): ?>
        <div class="hd-pagination">
          <p class="mb-0 text-muted small">Total <strong><?= count($daftar) ?></strong> pengguna</p>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>
<?php require __DIR__ . '/../../layout/modal_hapus.php'; ?>