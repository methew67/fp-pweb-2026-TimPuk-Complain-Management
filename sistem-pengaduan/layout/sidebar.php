<?php
/**
 * layout/sidebar.php  [Anggota 1]
 * Menu samping. Isi menu ditentukan oleh $role (diset di header.php).
 * Menambah menu baru = menambah satu baris di array $menu di bawah.
 */
$u = BASE_URL . '/modules';   // akar URL modul

// kunci => dipakai untuk menyorot menu aktif ($menu_aktif di halaman)
$menu = [
    ['grup' => 'Menu Utama', 'kunci' => 'dashboard',      'label' => 'Dashboard',
        'ikon' => 'fa-grip',         'url' => "$u/dashboard/index.php",
        'role' => ['admin', 'petugas', 'pelapor']],
    ['grup' => 'Menu Utama', 'kunci' => 'pengaduan',      'label' => ($role === 'pelapor' ? 'Pengaduan Saya' : 'Pengaduan'),
        'ikon' => 'fa-ticket',       'url' => "$u/pengaduan/index.php",
        'role' => ['admin', 'petugas', 'pelapor']],
    ['grup' => 'Menu Utama', 'kunci' => 'pengaduan-baru', 'label' => 'Buat Pengaduan',
        'ikon' => 'fa-plus',         'url' => "$u/pengaduan/tambah.php",
        'role' => ['pelapor']],

    ['grup' => 'Data Master', 'kunci' => 'pelapor',  'label' => 'Data Pelapor',
        'ikon' => 'fa-address-book', 'url' => "$u/pelapor/index.php",
        'role' => ['admin', 'petugas']],
    ['grup' => 'Data Master', 'kunci' => 'kategori', 'label' => 'Kategori',
        'ikon' => 'fa-tags',         'url' => "$u/kategori/index.php",
        'role' => ['admin', 'petugas']],
    ['grup' => 'Data Master', 'kunci' => 'users',    'label' => 'Pengguna',
        'ikon' => 'fa-user-group',   'url' => "$u/users/index.php",
        'role' => ['admin']],

    ['grup' => 'Akun', 'kunci' => 'profil', 'label' => 'Profil Saya',
        'ikon' => 'fa-user', 'url' => "$u/profil/index.php",
        'role' => ['admin', 'petugas', 'pelapor']],
];

// Kelompokkan menu yang boleh dilihat role ini, sesuai urutan di atas
$grup_menu = [];
foreach ($menu as $m) {
    if (in_array($role, $m['role'], true)) {
        $grup_menu[$m['grup']][] = $m;
    }
}
?>
  <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>
  <aside class="sidebar" id="application-nav" aria-label="Navigasi utama">
    <div class="sidebar-head">
      <div class="sidebar-brand-row">
        <a class="brand" href="<?= $u ?>/dashboard/index.php" aria-label="Ke dashboard">
          <span class="brand-mark"><i class="fa-solid fa-check" aria-hidden="true"></i></span><span>Complain<span class="brand-dot">Track</span></span>
        </a>
        <button class="btn icon-button sidebar-close" type="button" id="sidebar-close" aria-label="Tutup navigasi">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <nav class="sidebar-scroll" aria-label="Halaman aplikasi">
<?php foreach ($grup_menu as $nama_grup => $item_grup): ?>
      <div class="nav-group">
        <p class="nav-label"><?= e($nama_grup) ?></p>
<?php foreach ($item_grup as $m): ?>
        <a class="nav-link" href="<?= $m['url'] ?>"<?= $m['kunci'] === $menu_aktif ? ' aria-current="page"' : '' ?>>
          <i class="fa-solid <?= $m['ikon'] ?>" aria-hidden="true"></i><span><?= e($m['label']) ?></span>
        </a>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </nav>

    <div class="sidebar-bottom">
      <div class="sidebar-user">
        <span class="avatar avatar--lavender" aria-hidden="true"><?= e($inisial) ?></span>
        <span><strong><?= e($nama_pengguna) ?></strong><small><?= e($label_role) ?></small></span>
        <a class="btn icon-button icon-button--plain" href="<?= $u ?>/auth/logout.php" aria-label="Keluar">
          <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </aside>
