<?php
// modules/dashboard/index.php   (UI: Anggota 1 | data dinamis: Anggota 3)

// ===== [Anggota 3] AKTIFKAN BARIS INI SETELAH KONEKSI SIAP =====
// require_once __DIR__ . '/../../config/koneksi.php';
// require_once __DIR__ . '/../../config/helpers.php';
// wajib_login();
// wajib_role(['pelapor', 'petugas', 'admin']);
// ================================================================

$page_title = 'Dashboard';

// ===== [Anggota 3] GANTI DATA CONTOH INI DENGAN QUERY DATABASE ======
// Admin/petugas: hitung dari SEMUA pengaduan.
// Pelapor     : hitung hanya pengaduan miliknya (WHERE id_pelapor = ...).
// Bentuk array harus tetap sama agar tampilan di bawah tidak perlu diubah.
$statistik = ['total' => 10, 'Menunggu' => 4, 'Diproses' => 3, 'Selesai' => 3];

$per_kategori = [   // jumlah pengaduan per kategori (GROUP BY id_kategori)
    ['nama' => 'Fasilitas',  'jumlah' => 4],
    ['nama' => 'Pelayanan',  'jumlah' => 3],
    ['nama' => 'Akademik',   'jumlah' => 2],
    ['nama' => 'Keamanan',   'jumlah' => 1],
];

$per_bulan = [      // 6 bulan terakhir, urut dari yang terlama
    ['bulan' => 'Jul', 'jumlah' => 1],
    ['bulan' => 'Agu', 'jumlah' => 0],
    ['bulan' => 'Sep', 'jumlah' => 2],
    ['bulan' => 'Okt', 'jumlah' => 3],
    ['bulan' => 'Nov', 'jumlah' => 2],
    ['bulan' => 'Des', 'jumlah' => 2],
];

$terbaru = [        // 5 pengaduan terbaru (ORDER BY created_at DESC LIMIT 5)
    ['id_pengaduan' => 10, 'kode_pengaduan' => 'CT-2026-0010', 'judul_pengaduan' => 'AC ruang kuliah IF-104 mati total', 'nama_kategori' => 'Fasilitas', 'status' => 'Menunggu', 'tanggal_pengaduan' => '2026-12-10'],
    ['id_pengaduan' => 9,  'kode_pengaduan' => 'CT-2026-0009', 'judul_pengaduan' => 'Wi-Fi perpustakaan sering terputus', 'nama_kategori' => 'Teknologi Informasi', 'status' => 'Diproses', 'tanggal_pengaduan' => '2026-12-08'],
    ['id_pengaduan' => 8,  'kode_pengaduan' => 'CT-2026-0008', 'judul_pengaduan' => 'Antrean layanan administrasi terlalu lama', 'nama_kategori' => 'Pelayanan', 'status' => 'Selesai', 'tanggal_pengaduan' => '2026-12-05'],
];
// =====================================================================

$kelas_status = ['Menunggu' => 'status--amber', 'Diproses' => 'status--blue', 'Selesai' => 'status--green'];

// Skrip grafik (Chart.js) dikirim ke footer.php lewat $skrip_tambahan
ob_start();
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  (function () {
    if (typeof Chart === 'undefined') { return; }   // CDN gagal dimuat: halaman tetap jalan tanpa grafik
    var perKategori = <?= json_encode($per_kategori, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    var perBulan    = <?= json_encode($per_bulan, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    var biru = '#2855e8';

    new Chart(document.getElementById('chart-kategori'), {
      type: 'bar',
      data: {
        labels: perKategori.map(function (k) { return k.nama; }),
        datasets: [{ label: 'Jumlah pengaduan', data: perKategori.map(function (k) { return k.jumlah; }),
                     backgroundColor: biru, borderRadius: 6, maxBarThickness: 44 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });

    new Chart(document.getElementById('chart-bulan'), {
      type: 'line',
      data: {
        labels: perBulan.map(function (b) { return b.bulan; }),
        datasets: [{ label: 'Pengaduan masuk', data: perBulan.map(function (b) { return b.jumlah; }),
                     borderColor: biru, backgroundColor: 'rgba(40, 85, 232, 0.12)',
                     fill: true, tension: 0.35, pointRadius: 4 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  })();
</script>
<?php
$skrip_tambahan = ob_get_clean();

require_once __DIR__ . '/../../layout/header.php';
require_once __DIR__ . '/../../layout/sidebar.php';
?>
<div class="app-frame">
  <?php require_once __DIR__ . '/../../layout/navbar.php'; ?>
  <main class="main-content" id="main-content" tabindex="-1">
    <?php if (function_exists('render_flash')) { render_flash(); } ?>

    <div class="page-heading">
      <div>
        <h1>Halo, <?= e(explode(' ', trim($nama_pengguna))[0]) ?></h1>
        <p><?= $role === 'pelapor'
            ? 'Ringkasan pengaduan yang pernah kamu kirim.'
            : 'Ringkasan seluruh pengaduan dan aspirasi yang masuk.' ?></p>
      </div>
      <div class="page-actions">
        <?php if ($role === 'pelapor'): ?>
          <a href="<?= e(BASE_URL) ?>/modules/pengaduan/tambah.php" class="btn td-button td-button--primary">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Buat Pengaduan
          </a>
        <?php else: ?>
          <a href="<?= e(BASE_URL) ?>/modules/pengaduan/index.php?status=Menunggu" class="btn td-button td-button--primary">
            <i class="fa-solid fa-clock" aria-hidden="true"></i> Tangani yang menunggu
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Kartu statistik -->
    <div style="margin-bottom: 24px;">
      <section class="metric-strip" aria-label="Ringkasan status pengaduan">
        <div class="metric">
          <div class="metric-label"><i class="fa-solid fa-ticket" aria-hidden="true"></i>Total pengaduan</div>
          <div class="metric-value"><?= (int) $statistik['total'] ?></div>
          <div class="metric-trend">Semua laporan yang tercatat</div>
        </div>
        <div class="metric">
          <div class="metric-label"><i class="fa-solid fa-clock" aria-hidden="true"></i>Menunggu</div>
          <div class="metric-value"><?= (int) $statistik['Menunggu'] ?></div>
          <div class="metric-trend">Belum ditanggapi petugas</div>
        </div>
        <div class="metric">
          <div class="metric-label"><i class="fa-solid fa-spinner" aria-hidden="true"></i>Diproses</div>
          <div class="metric-value"><?= (int) $statistik['Diproses'] ?></div>
          <div class="metric-trend">Sedang ditangani</div>
        </div>
        <div class="metric">
          <div class="metric-label"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Selesai</div>
          <div class="metric-value"><?= (int) $statistik['Selesai'] ?></div>
          <div class="metric-trend">Sudah dituntaskan</div>
        </div>
      </section>
    </div>

    <!-- Grafik -->
    <div class="row g-3 mb-3">
      <div class="col-12 col-lg-7">
        <section class="panel" aria-labelledby="judul-chart-kategori">
          <div class="panel-heading"><div><h2 id="judul-chart-kategori">Pengaduan per kategori</h2></div></div>
          <div class="panel-body">
            <div style="position: relative; height: 260px;">
              <canvas id="chart-kategori" role="img" aria-label="Grafik batang jumlah pengaduan per kategori"></canvas>
            </div>
          </div>
        </section>
      </div>
      <div class="col-12 col-lg-5">
        <section class="panel" aria-labelledby="judul-chart-bulan">
          <div class="panel-heading"><div><h2 id="judul-chart-bulan">Pengaduan per bulan</h2></div></div>
          <div class="panel-body">
            <div style="position: relative; height: 260px;">
              <canvas id="chart-bulan" role="img" aria-label="Grafik garis jumlah pengaduan masuk per bulan"></canvas>
            </div>
          </div>
        </section>
      </div>
    </div>

    <!-- Pengaduan terbaru -->
    <section class="panel" aria-labelledby="judul-terbaru">
      <div class="panel-heading">
        <div><h2 id="judul-terbaru">Pengaduan terbaru</h2></div>
        <a class="btn td-button td-button--secondary" href="<?= e(BASE_URL) ?>/modules/pengaduan/index.php">Lihat semua</a>
      </div>
      <div class="table-wrap table-responsive" tabindex="0" role="region" aria-label="Tabel pengaduan terbaru">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">Kode &amp; Judul</th>
              <th scope="col">Kategori</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($terbaru)): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengaduan.</td></tr>
            <?php else: foreach ($terbaru as $p): ?>
              <tr>
                <td>
                  <a class="hd-ticket-subject" href="<?= e(BASE_URL) ?>/modules/pengaduan/detail.php?id=<?= (int) $p['id_pengaduan'] ?>">
                    <?= e($p['judul_pengaduan']) ?>
                  </a>
                  <span class="hd-row-meta"><?= e($p['kode_pengaduan']) ?></span>
                </td>
                <td><?= e($p['nama_kategori']) ?></td>
                <td><?= e(tanggal_indo($p['tanggal_pengaduan'])) ?></td>
                <td><span class="status <?= $kelas_status[$p['status']] ?? 'status--slate' ?>"><?= e($p['status']) ?></span></td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
  <?php require_once __DIR__ . '/../../layout/footer.php'; ?>
</div>