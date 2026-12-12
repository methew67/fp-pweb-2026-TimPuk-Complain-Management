<?php
// modules/kategori/index.php   (UI: Anggota 1 | query dan proses: Anggota 3)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['admin', 'petugas']);
// ================================================================

$page_title = 'Kategori';

// ===== [Anggota 3] GANTI DATA CONTOH INI DENGAN QUERY DATABASE ======
// Pencarian ($q): LIKE pada nama_kategori dan deskripsi (prepared statement).
// jumlah_pengaduan: COUNT pengaduan per kategori (LEFT JOIN + GROUP BY).
// Jumlah kategori sedikit, jadi tidak memakai pagination.
$q = trim($_GET['q'] ?? '');

$daftar = [
    ['id_kategori' => 1, 'nama_kategori' => 'Fasilitas',           'deskripsi' => 'Sarana dan prasarana: ruang kelas, AC, toilet, parkir.', 'jumlah_pengaduan' => 4, 'created_at' => '2026-10-01 08:00:00'],
    ['id_kategori' => 2, 'nama_kategori' => 'Pelayanan',           'deskripsi' => 'Layanan administrasi dan sikap petugas.',                'jumlah_pengaduan' => 3, 'created_at' => '2026-10-01 08:00:00'],
    ['id_kategori' => 3, 'nama_kategori' => 'Akademik',            'deskripsi' => 'Perkuliahan, jadwal, nilai, dan dosen.',                 'jumlah_pengaduan' => 2, 'created_at' => '2026-10-01 08:00:00'],
    ['id_kategori' => 4, 'nama_kategori' => 'Keamanan',            'deskripsi' => '',                                                       'jumlah_pengaduan' => 1, 'created_at' => '2026-10-01 08:00:00'],
    ['id_kategori' => 5, 'nama_kategori' => 'Teknologi Informasi', 'deskripsi' => 'Jaringan, Wi-Fi, dan sistem informasi kampus.',          'jumlah_pengaduan' => 0, 'created_at' => '2026-10-01 08:00:00'],
];
// =====================================================================

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';

$boleh_ubah  = ($role === 'admin');    // petugas hanya boleh melihat
$hapus_url   = BASE_URL . '/modules/kategori/hapus.php';
$hapus_field = 'id_kategori';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) { render_flash(); } ?>

    <div class="page-heading">
      <div>
        <h1>Kategori Pengaduan</h1>
        <p>Pengelompokan pengaduan dan aspirasi berdasarkan topiknya.</p>
      </div>
      <?php if ($boleh_ubah): ?>
        <div class="page-actions">
          <a href="tambah.php" class="btn td-button td-button--primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Kategori
          </a>
        </div>
      <?php endif; ?>
    </div>

    <section class="panel hd-ticket-panel" aria-label="Tabel kategori">
      <form method="get" action="index.php" class="p-3 border-bottom">
        <div class="row g-2 align-items-end">
          <div class="col-12 col-md-8">
            <label class="form-label small fw-semibold mb-1" for="q">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                   placeholder="Nama atau deskripsi kategori...">
          </div>
          <div class="col-12 col-md-4 d-flex gap-2 justify-content-md-end">
            <a href="index.php" class="btn td-button td-button--secondary">Reset</a>
            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari
            </button>
          </div>
        </div>
      </form>

      <div class="table-wrap table-responsive" tabindex="0" role="region" aria-label="Tabel kategori">
        <table class="data-table hd-ticket-table">
          <thead>
            <tr>
              <th scope="col">Kategori</th>
              <th scope="col">Pengaduan</th>
              <th scope="col">Dibuat</th>
              <?php if ($boleh_ubah): ?><th scope="col" class="text-end">Aksi</th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($daftar)): ?>
              <tr>
                <td colspan="<?= $boleh_ubah ? 4 : 3 ?>" class="text-center py-5 text-muted">
                  <i class="fa-solid fa-folder-open fa-2x mb-2 d-block" aria-hidden="true"></i>
                  Belum ada kategori<?= $q !== '' ? ' yang cocok dengan pencarian' : '' ?>.
                </td>
              </tr>
            <?php else: foreach ($daftar as $k): ?>
              <?php $dipakai = (int) $k['jumlah_pengaduan'] > 0; ?>
              <tr>
                <td>
                  <strong><?= e($k['nama_kategori']) ?></strong>
                  <span class="hd-row-meta"><?= e($k['deskripsi'] !== '' ? $k['deskripsi'] : 'Tanpa deskripsi') ?></span>
                </td>
                <td><span class="status <?= $dipakai ? 'status--blue' : 'status--slate' ?>"><?= (int) $k['jumlah_pengaduan'] ?> laporan</span></td>
                <td class="hd-updated"><?= e(tanggal_indo($k['created_at'])) ?></td>
                <?php if ($boleh_ubah): ?>
                  <td class="text-end text-nowrap">
                    <a href="edit.php?id=<?= (int) $k['id_kategori'] ?>" class="btn btn-sm btn-outline-secondary" title="Ubah">
                      <i class="fa-solid fa-pen" aria-hidden="true"></i>
                    </a>
                    <?php if ($dipakai): ?>
                      <button type="button" class="btn btn-sm btn-outline-danger" disabled
                              title="Tidak bisa dihapus: kategori ini masih dipakai pengaduan">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                      </button>
                    <?php else: ?>
                      <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                              data-bs-toggle="modal" data-bs-target="#modal-hapus"
                              data-hapus-id="<?= (int) $k['id_kategori'] ?>"
                              data-hapus-nama="<?= e($k['nama_kategori']) ?>">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                      </button>
                    <?php endif; ?>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>

      <?php if (!empty($daftar)): ?>
        <div class="hd-pagination">
          <p class="mb-0 text-muted small">Total <strong><?= count($daftar) ?></strong> kategori</p>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>
<?php if ($boleh_ubah) { require __DIR__ . '/../../layout/modal_hapus.php'; } ?>