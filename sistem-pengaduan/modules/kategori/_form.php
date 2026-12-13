<?php
/**
 * modules/kategori/_form.php  [Anggota 1]
 * Isi formulir kategori, dipakai bersama oleh tambah.php dan edit.php.
 * Variabel dari halaman pemanggil:
 *   $mode   'tambah' atau 'ubah'
 *   $nilai  array nilai kolom (untuk mengisi ulang form)
 *   $error  pesan kesalahan umum ('' jika tidak ada)
 */
?>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="" id="form-kategori" data-validate novalidate>
  <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>
  <?php if ($mode === 'ubah'): ?>
    <input type="hidden" name="id_kategori" value="<?= (int) $nilai['id_kategori'] ?>">
  <?php endif; ?>

  <div class="field">
    <label for="nama_kategori">Nama kategori <span aria-hidden="true">*</span></label>
    <input class="form-control" id="nama_kategori" name="nama_kategori" type="text"
           value="<?= e($nilai['nama_kategori']) ?>" placeholder="Contoh: Fasilitas"
           required minlength="3" maxlength="80">
    <span class="field-error" id="nama_kategori-error"></span>
  </div>

  <div class="field">
    <label for="deskripsi">Deskripsi</label>
    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="255"
              placeholder="Opsional: jelaskan cakupan kategori ini"><?= e($nilai['deskripsi']) ?></textarea>
    <span class="field-error" id="deskripsi-error"></span>
  </div>

  <div class="d-flex gap-2 justify-content-end mt-3">
    <a href="index.php" class="btn td-button td-button--secondary">Batal</a>
    <button type="submit" class="btn td-button td-button--primary">
      <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
      <?= $mode === 'ubah' ? 'Simpan Perubahan' : 'Simpan' ?>
    </button>
  </div>
</form>