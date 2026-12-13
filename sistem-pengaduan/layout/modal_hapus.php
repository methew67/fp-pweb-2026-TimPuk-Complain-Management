<?php
/**
 * layout/modal_hapus.php  [Anggota 1]
 * Modal konfirmasi hapus yang dipakai bersama oleh semua halaman daftar.
 *
 * Isi dua variabel ini SEBELUM meng-include file ini:
 *   $hapus_url    alamat file hapus.php modul tersebut (menerima POST)
 *   $hapus_field  nama field ID yang dikirim, mis. 'id_pelapor'
 *
 * Tombol pemicu di tabel:
 *   <button type="button" data-bs-toggle="modal" data-bs-target="#modal-hapus"
 *           data-hapus-id="5" data-hapus-nama="Budi Santoso">...</button>
 * Pengisian ID dan nama dilakukan oleh assets/js/app.js.
 */
?>
<div class="modal fade" id="modal-hapus" tabindex="-1" aria-labelledby="modal-hapus-judul" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" action="<?= e($hapus_url) ?>" class="modal-content">
      <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>
      <input type="hidden" name="<?= e($hapus_field) ?>" id="hapus-id" value="">
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="modal-hapus-judul">Hapus data?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Yakin ingin menghapus <strong id="hapus-nama">data ini</strong>?
          Tindakan ini tidak dapat dibatalkan.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn td-button td-button--secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn td-button td-button--danger">
          <i class="fa-solid fa-trash" aria-hidden="true"></i> Ya, hapus
        </button>
      </div>
    </form>
  </div>
</div>