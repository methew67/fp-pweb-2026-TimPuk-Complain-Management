<?php
// index.php   Landing page publik ComplainTrack   (UI: Anggota 1)

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helpers.php';

// Pengguna yang sudah login langsung diarahkan ke dashboard (PRD: FR-PUB-01)
if (!empty($_SESSION['user']['id_user'])) {
    redirect(BASE_URL . '/modules/dashboard/index.php');
}

$statistik = statistik_pengaduan();

$page_title = 'Beranda';
$nav_aktif  = 'beranda';
require_once __DIR__ . '/layout/publik_header.php';
?>
  <main id="main-content" tabindex="-1">

    <!-- HERO -->
    <section class="hero" aria-labelledby="hero-title">
      <div class="td-container hero-main">
        <div class="hero-copy">
          <div class="hero-greeting"><span class="greeting-line" aria-hidden="true"></span>Suaramu penting bagi kami</div>
          <h1 id="hero-title">Sampaikan pengaduan.<br>Pantau penyelesaiannya.</h1>
          <p>
            Kirim pengaduan atau aspirasi, lalu lihat sendiri progres penanganannya,
            dari Menunggu, Diproses, hingga Selesai.
          </p>

          <div class="search-area">
            <form class="help-search" action="<?= BASE_URL ?>/modules/publik/cek-status.php" method="get" role="search">
              <label class="sr-only" for="kode">Kode pengaduan</label>
              <i class="icon search-leading fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              <input id="kode" name="kode" type="search" autocomplete="off" required
                     placeholder="Cek status: masukkan kode, mis. CT-2026-0001">
              <button class="search-submit" type="submit" aria-label="Cek status pengaduan">
                <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i>
              </button>
            </form>
          </div>
        </div>

        <div class="hero-art" aria-hidden="true">
          <div class="art-orbit art-orbit--outer"></div>
          <div class="art-orbit art-orbit--inner"></div>
          <div class="question-bubble">
            <span>?</span><span class="bubble-dot bubble-dot--one"></span><span class="bubble-dot bubble-dot--two"></span>
          </div>
          <div class="answer-sheet">
            <div class="answer-sheet__top">
              <span class="mini-brand"><i class="fa-solid fa-check"></i></span>
              <span>Pengaduan diterima</span>
            </div>
            <div class="answer-sheet__title">Laporanmu tercatat.<br>Kami tindak lanjuti.</div>
            <div class="answer-lines"><span></span><span></span></div>
            <div class="answer-sheet__footer">
              <span class="answer-check"><i class="icon fa-solid fa-check" aria-hidden="true"></i></span>Status: Diproses
            </div>
          </div>
          <div class="solved-badge"><i class="icon fa-solid fa-check" aria-hidden="true"></i></div>
          <span class="art-dot art-dot--one"></span><span class="art-dot art-dot--two"></span>
        </div>
      </div>

      <div class="td-container hero-paths">
        <a href="<?= BASE_URL ?>/modules/auth/register.php">
          <i class="icon fa-solid fa-user-plus" aria-hidden="true"></i>
          <span><strong>Daftar sebagai pelapor</strong><small>Buat akun untuk mengirim pengaduan.</small></span>
          <i class="icon path-arrow fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="<?= BASE_URL ?>/modules/publik/cek-status.php">
          <i class="icon fa-solid fa-ticket" aria-hidden="true"></i>
          <span><strong>Cek status tiket</strong><small>Cukup kode pengaduan dan nomor HP.</small></span>
          <i class="icon path-arrow fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
        <a href="<?= BASE_URL ?>/modules/auth/login.php">
          <i class="icon fa-solid fa-right-to-bracket" aria-hidden="true"></i>
          <span><strong>Masuk ke akun</strong><small>Untuk pelapor, petugas, dan admin.</small></span>
          <i class="icon path-arrow fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
      </div>
    </section>

    <!-- ALUR -->
    <section class="topics-section td-container" id="alur" aria-labelledby="alur-title">
      <div class="section-heading">
        <div>
          <h2 id="alur-title">Tiga langkah, satu tujuan.</h2>
          <p>Dari laporan sampai terselesaikan, semuanya tercatat.</p>
        </div>
      </div>
      <div class="topic-grid">
        <a class="topic-card topic-card--blue" href="<?= BASE_URL ?>/modules/auth/register.php">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-user-plus" aria-hidden="true"></i></span>
            <span class="topic-count">Langkah 1</span>
          </span>
          <span class="topic-title">Daftar akun</span>
          <span class="topic-description">Buat akun pelapor dengan<br>nama, email, dan nomor HP.</span>
          <span class="topic-card__bottom">Daftar sekarang <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
        <a class="topic-card topic-card--lavender" href="<?= BASE_URL ?>/modules/auth/login.php">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-pen-to-square" aria-hidden="true"></i></span>
            <span class="topic-count">Langkah 2</span>
          </span>
          <span class="topic-title">Kirim pengaduan</span>
          <span class="topic-description">Uraikan masalahmu, pilih kategori,<br>dan lampirkan bukti.</span>
          <span class="topic-card__bottom">Masuk dan buat laporan <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
        <a class="topic-card topic-card--mint" href="<?= BASE_URL ?>/modules/publik/cek-status.php">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-ticket" aria-hidden="true"></i></span>
            <span class="topic-count">Langkah 3</span>
          </span>
          <span class="topic-title">Pantau status</span>
          <span class="topic-description">Lihat riwayat tanggapan petugas<br>hingga laporan selesai.</span>
          <span class="topic-card__bottom">Cek status tiket <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
      </div>
    </section>

    <!-- RINGKASAN -->
    <section class="topics-section td-container" id="ringkasan" aria-labelledby="ringkasan-title">
      <div class="section-heading">
        <div>
          <h2 id="ringkasan-title">Penanganan sejauh ini.</h2>
          <p>Rekap pengaduan yang sudah tercatat di sistem ComplainTrack.</p>
        </div>
      </div>
      <div class="topic-grid">
        <a class="topic-card topic-card--blue" href="<?= BASE_URL ?>/modules/pengaduan/index.php">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-ticket" aria-hidden="true"></i></span>
            <span class="topic-count"><?= (int) $statistik['total'] ?> laporan</span>
          </span>
          <span class="topic-title">Total pengaduan</span>
          <span class="topic-description">Semua laporan yang<br>sudah tercatat masuk.</span>
          <span class="topic-card__bottom">Lihat daftar pengaduan <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
        <a class="topic-card topic-card--peach" href="<?= BASE_URL ?>/modules/pengaduan/index.php?status=Menunggu">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-clock" aria-hidden="true"></i></span>
            <span class="topic-count"><?= (int) $statistik['Menunggu'] ?> laporan</span>
          </span>
          <span class="topic-title">Menunggu</span>
          <span class="topic-description">Sudah tercatat, belum<br>direspons petugas.</span>
          <span class="topic-card__bottom">Lihat yang menunggu <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
        <a class="topic-card topic-card--lavender" href="<?= BASE_URL ?>/modules/pengaduan/index.php?status=Diproses">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-spinner" aria-hidden="true"></i></span>
            <span class="topic-count"><?= (int) $statistik['Diproses'] ?> laporan</span>
          </span>
          <span class="topic-title">Diproses</span>
          <span class="topic-description">Sedang ditangani<br>oleh petugas.</span>
          <span class="topic-card__bottom">Lihat yang diproses <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
        <a class="topic-card topic-card--mint" href="<?= BASE_URL ?>/modules/pengaduan/index.php?status=Selesai">
          <span class="topic-card__top">
            <span class="topic-icon"><i class="icon fa-solid fa-circle-check" aria-hidden="true"></i></span>
            <span class="topic-count"><?= (int) $statistik['Selesai'] ?> laporan</span>
          </span>
          <span class="topic-title">Selesai</span>
          <span class="topic-description">Penanganan tuntas<br>dan riwayat tersimpan.</span>
          <span class="topic-card__bottom">Lihat yang selesai <i class="icon fa-solid fa-arrow-right" aria-hidden="true"></i></span>
        </a>
      </div>
    </section>

    <!-- FAQ -->
    <section class="faq-section td-container" id="faq" aria-labelledby="faq-title">
      <div class="faq-intro">
        <span class="faq-intro-icon" aria-hidden="true">?</span>
        <h2 id="faq-title">Pertanyaan yang<br>sering diajukan.</h2>
        <p>Kamu mungkin tidak sendirian.<br>Beberapa jawaban berikut bisa membantu.</p>
        <a class="td-link" href="<?= BASE_URL ?>/modules/auth/register.php">
          <span class="td-link__label">Mulai dengan mendaftar</span>
          <i class="icon fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
      </div>
      <div class="faq-list">
        <details open>
          <summary>Siapa yang bisa mengirim pengaduan?<span class="faq-toggle" aria-hidden="true"></span></summary>
          <div class="faq-answer"><p>Siapa pun yang sudah memiliki akun pelapor. Pendaftarannya gratis dan hanya butuh nama, email, nomor HP, dan password.</p></div>
        </details>
        <details>
          <summary>Bagaimana cara mengecek status pengaduan?<span class="faq-toggle" aria-hidden="true"></span></summary>
          <div class="faq-answer"><p>Buka halaman <a href="<?= BASE_URL ?>/modules/publik/cek-status.php">Cek Status</a>, lalu masukkan kode pengaduan dan nomor HP yang kamu daftarkan. Tidak perlu login.</p></div>
        </details>
        <details>
          <summary>Apa arti status Menunggu, Diproses, dan Selesai?<span class="faq-toggle" aria-hidden="true"></span></summary>
          <div class="faq-answer"><p><strong>Menunggu</strong>: laporan sudah tercatat dan belum ditanggapi. <strong>Diproses</strong>: petugas sedang menangani. <strong>Selesai</strong>: penanganan tuntas dan laporan tidak bisa diubah lagi.</p></div>
        </details>
        <details>
          <summary>Bukti apa yang bisa dilampirkan?<span class="faq-toggle" aria-hidden="true"></span></summary>
          <div class="faq-answer"><p>Foto (JPG atau PNG) atau dokumen PDF dengan ukuran maksimal 5 MB. Hindari mencantumkan data sensitif seperti password.</p></div>
        </details>
        <details>
          <summary>Apakah laporan yang sudah dikirim bisa diubah?<span class="faq-toggle" aria-hidden="true"></span></summary>
          <div class="faq-answer"><p>Bisa, selama statusnya masih Menunggu. Setelah petugas mulai menanggapi, laporan dikunci agar riwayat penanganannya tetap utuh.</p></div>
        </details>
      </div>
    </section>

  </main>
<?php require_once __DIR__ . '/layout/publik_footer.php'; ?>