<?php
// modules/dashboard/index.php (halaman uji layout, akan diganti di Hari 3)
$judul      = 'Dashboard';
$menu_aktif = 'dashboard';
require_once __DIR__ . '/../../layout/header.php';
?>
      <div class="page-heading">
        <div>
          <h1>Dashboard</h1>
          <p>Layout berhasil dimuat. Role pratinjau saat ini: <strong><?= e($role) ?></strong></p>
        </div>
      </div>

      <section class="panel">
        <div class="panel-heading"><div><h2>Uji layout</h2><p>Coba ganti role lewat URL</p></div></div>
        <div class="panel-body">
          <p>
            <a href="?role=admin">admin</a> ·
            <a href="?role=petugas">petugas</a> ·
            <a href="?role=pelapor">pelapor</a>
          </p>
        </div>
      </section>
<?php require_once __DIR__ . '/../../layout/footer.php'; ?>
