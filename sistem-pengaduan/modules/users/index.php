<?php
// modules/users/index.php   (UI: Anggota 1 | query dan proses: Anggota 3)
// Halaman KHUSUS ADMIN: mengelola akun petugas dan admin.
// (Akun pelapor dibuat lewat registrasi, bukan dari halaman ini.)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['admin']);
// ================================================================

$page_title = 'Pengguna';

// ===== [Anggota 3] GANTI DATA CONTOH INI DENGAN QUERY DATABASE ======
// Hanya tampilkan users dengan role 'admin' atau 'petugas'.
// Pencarian ($q): LIKE pada nama_lengkap, username, email. Filter $filter_role: 'admin' / 'petugas' / ''.
// jumlah_tindak_lanjut: COUNT tindak_lanjut per user (LEFT JOIN + GROUP BY).
// $id_saya: id user yang sedang login ($_SESSION['user']['id_user']).
$q           = trim($_GET['q'] ?? '');
$filter_role = $_GET['role_filter'] ?? '';
$id_saya     = (int) ($_SESSION['user']['id_user'] ?? 1);

$daftar = [
    ['id_user' => 1, 'nama_lengkap' => 'Administrator Sistem', 'username' => 'admin',    'email' => 'admin@complaintrack.test',    'role' => 'admin',   'jumlah_tindak_lanjut' => 0, 'created_at' => '2026-10-01 08:00:00'],
    ['id_user' => 2, 'nama_lengkap' => 'Matthew Adrian',       'username' => 'petugas1', 'email' => 'petugas1@complaintrack.test', 'role' => 'petugas', 'jumlah_tindak_lanjut' => 5, 'created_at' => '2026-10-02 09:30:00'],
    ['id_user' => 3, 'nama_lengkap' => 'Irsyad Akbar',         'username' => 'petugas2', 'email' => 'petugas2@complaintrack.test', 'role' => 'petugas', 'jumlah_tindak_lanjut' => 0, 'created_at' => '2026-10-02 09:35:00'],
];
// =====================================================================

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