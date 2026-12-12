<?php
// modules/pelapor/index.php   (UI: Anggota 1 | query dan proses: Anggota 3)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['admin', 'petugas']);
// ================================================================

$page_title = 'Data Pelapor';

// ===== [Anggota 3] GANTI DATA CONTOH INI DENGAN QUERY DATABASE ======
// Pencarian ($q): LIKE pada nama_pelapor, no_identitas, email, no_hp (prepared statement).
// Pagination   : LIMIT $per_halaman OFFSET $offset.
// jumlah_pengaduan: COUNT pengaduan milik tiap pelapor (LEFT JOIN + GROUP BY).
$q           = trim($_GET['q'] ?? '');
$halaman     = max(1, (int) ($_GET['page'] ?? 1));
$per_halaman = 10;
$total_data  = 4;   // hasil COUNT(*) dengan filter pencarian yang sama

$daftar = [
    ['id_pelapor' => 1, 'no_identitas' => '5025251001', 'nama_pelapor' => 'Budi Santoso',  'email' => 'budi@mail.com',  'no_hp' => '081234567890', 'jumlah_pengaduan' => 3, 'created_at' => '2026-11-02 09:12:00'],
    ['id_pelapor' => 2, 'no_identitas' => '',           'nama_pelapor' => 'Siti Aisyah',   'email' => 'siti@mail.com',  'no_hp' => '081298765432', 'jumlah_pengaduan' => 1, 'created_at' => '2026-11-10 14:30:00'],
    ['id_pelapor' => 3, 'no_identitas' => '5025251033', 'nama_pelapor' => 'Rizky Pratama', 'email' => '',               'no_hp' => '085711223344', 'jumlah_pengaduan' => 0, 'created_at' => '2026-11-21 08:05:00'],
    ['id_pelapor' => 4, 'no_identitas' => '',           'nama_pelapor' => 'Dewi Lestari',  'email' => 'dewi@mail.com',  'no_hp' => '082255667788', 'jumlah_pengaduan' => 2, 'created_at' => '2026-12-01 16:45:00'],
];
// =====================================================================

// Nilai turunan (tidak perlu diubah)
$total_halaman = max(1, (int) ceil($total_data / $per_halaman));
$halaman       = min($halaman, $total_halaman);
$offset        = ($halaman - 1) * $per_halaman;

// Alamat halaman lain dengan pencarian tetap aktif
function url_halaman(int $tujuan): string
{
    $param = $_GET;
    $param['page'] = $tujuan;
    return '?' . http_build_query($param);
}

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';

$boleh_ubah  = ($role === 'admin');    // petugas hanya boleh melihat
$hapus_url   = BASE_URL . '/modules/pelapor/hapus.php';
$hapus_field = 'id_pelapor';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) { render_flash(); } ?>

    <div class="page-heading">
      <div>
        <h1>Data Pelapor</h1>
        <p>Daftar pelapor yang terdaftar beserta jumlah pengaduannya.</p>
      </div>
      <?php if ($boleh_ubah): ?>
        <div class="page-actions">
          <a href="tambah.php" class="btn td-button td-button--primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Tambah Pelapor
          </a>
        </div>
      <?php endif; ?>
    </div>

    <section class="panel hd-ticket-panel" aria-label="Tabel data pelapor">
      <form method="get" action="index.php" class="p-3 border-bottom">
        <div class="row g-2 align-items-end">
          <div class="col-12 col-md-8">
            <label class="form-label small fw-semibold mb-1" for="q">Pencarian</label>
            <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                   placeholder="Nama, no. identitas, email, atau no. HP...">
          </div>
          <div class="col-12 col-md-4 d-flex gap-2 justify-content-md-end">
            <a href="index.php" class="btn td-button td-button--secondary">Reset</a>
            <button type="submit" class="btn td-button td-button--primary">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari
            </button>
          </div>
        </div>
      </form>

      <div class="table-wrap table-responsive" tabindex="0" role="region" aria-label="Tabel pelapor">
        <table class="data-table hd-ticket-table">
          <thead>
            <tr>
              <th scope="col">Pelapor</th>
              <th scope="col">No. Identitas</th>
              <th scope="col">No. HP</th>
              <th scope="col">Pengaduan</th>
              <th scope="col">Terdaftar</th>
              <?php if ($boleh_ubah): ?><th scope="col" class="text-end">Aksi</th><?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($daftar)): ?>
              <tr>
                <td colspan="<?= $boleh_ubah ? 6 : 5 ?>" class="text-center py-5 text-muted">
                  <i class="fa-solid fa-folder-open fa-2x mb-2 d-block" aria-hidden="true"></i>
                  Belum ada data pelapor<?= $q !== '' ? ' yang cocok dengan pencarian' : '' ?>.
                </td>
              </tr>
            <?php else: foreach ($daftar as $p): ?>
              <?php
                $inisial_p = '';
                foreach (array_slice(preg_split('/\s+/', trim($p['nama_pelapor'])), 0, 2) as $kata) {
                    $inisial_p .= strtoupper(substr($kata, 0, 1));
                }
                $dipakai = (int) $p['jumlah_pengaduan'] > 0;
              ?>
              <tr>
                <td>
                  <div class="hd-person">
                    <span class="avatar avatar--lavender" aria-hidden="true"><?= e($inisial_p) ?></span>
                    <span><?= e($p['nama_pelapor']) ?><small><?= e($p['email'] !== '' ? $p['email'] : '-') ?></small></span>
                  </div>
                </td>
                <td><?= e($p['no_identitas'] !== '' ? $p['no_identitas'] : '-') ?></td>
                <td><?= e($p['no_hp']) ?></td>
                <td><span class="status <?= $dipakai ? 'status--blue' : 'status--slate' ?>"><?= (int) $p['jumlah_pengaduan'] ?> laporan</span></td>
                <td class="hd-updated"><?= e(tanggal_indo($p['created_at'])) ?></td>
                <?php if ($boleh_ubah): ?>
                  <td class="text-end text-nowrap">
                    <a href="edit.php?id=<?= (int) $p['id_pelapor'] ?>" class="btn btn-sm btn-outline-secondary" title="Ubah">
                      <i class="fa-solid fa-pen" aria-hidden="true"></i>
                    </a>
                    <?php if ($dipakai): ?>
                      <button type="button" class="btn btn-sm btn-outline-danger" disabled
                              title="Tidak bisa dihapus: pelapor ini masih memiliki pengaduan">
                        <i class="fa-solid fa-trash" aria-hidden="true"></i>
                      </button>
                    <?php else: ?>
                      <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                              data-bs-toggle="modal" data-bs-target="#modal-hapus"
                              data-hapus-id="<?= (int) $p['id_pelapor'] ?>"
                              data-hapus-nama="<?= e($p['nama_pelapor']) ?>">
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

      <?php if ($total_data > 0): ?>
        <div class="hd-pagination d-flex flex-wrap justify-content-between align-items-center gap-2">
          <p class="mb-0 text-muted small">
            Menampilkan <strong><?= $offset + 1 ?>–<?= min($offset + $per_halaman, $total_data) ?></strong>
            dari <strong><?= $total_data ?></strong> pelapor
          </p>
          <nav aria-label="Navigasi halaman pelapor">
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $halaman > 1 ? e(url_halaman($halaman - 1)) : '#' ?>">Sebelumnya</a>
              </li>
              <?php for ($n = 1; $n <= $total_halaman; $n++): ?>
                <li class="page-item <?= $n === $halaman ? 'active' : '' ?>">
                  <a class="page-link" href="<?= e(url_halaman($n)) ?>"><?= $n ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?= $halaman >= $total_halaman ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $halaman < $total_halaman ? e(url_halaman($halaman + 1)) : '#' ?>">Berikutnya</a>
              </li>
            </ul>
          </nav>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>
<?php if ($boleh_ubah) { require __DIR__ . '/../../layout/modal_hapus.php'; } ?>