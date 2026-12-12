<?php
/**
 * modules/pelapor/_form.php  [Anggota 1]
 * Isi formulir pelapor, dipakai bersama oleh tambah.php dan edit.php.
 * Variabel dari halaman pemanggil:
 *   $mode   'tambah' atau 'ubah'
 *   $nilai  array nilai kolom (untuk mengisi ulang form)
 *   $error  pesan kesalahan umum ('' jika tidak ada)
 */
?>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="" id="form-pelapor" data-validate novalidate>
  <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>
  <?php if ($mode === 'ubah'): ?>
    <input type="hidden" name="id_pelapor" value="<?= (int) $nilai['id_pelapor'] ?>">
  <?php endif; ?>

  <div class="form-grid">
    <div class="field">
      <label for="nama_pelapor">Nama lengkap <span aria-hidden="true">*</span></label>
      <input class="form-control" id="nama_pelapor" name="nama_pelapor" type="text"
             value="<?= e($nilai['nama_pelapor']) ?>" placeholder="Nama sesuai identitas"
             required minlength="3" maxlength="100">
      <span class="field-error" id="nama_pelapor-error"></span>
    </div>
    <div class="field">
      <label for="no_identitas">No. identitas (NIK / NIM / NIP)</label>
      <input class="form-control" id="no_identitas" name="no_identitas" type="text"
             value="<?= e($nilai['no_identitas']) ?>" placeholder="Opsional"
             maxlength="30" pattern="[A-Za-z0-9.\-]{5,30}"
             data-pattern-message="Gunakan 5 sampai 30 karakter: huruf, angka, titik, atau strip.">
      <span class="field-error" id="no_identitas-error"></span>
    </div>
  </div>

  <div class="form-grid">
    <div class="field">
      <label for="email">Email</label>
      <input class="form-control" id="email" name="email" type="email"
             value="<?= e($nilai['email']) ?>" placeholder="Opsional, contoh: nama@email.com" maxlength="120">
      <span class="field-error" id="email-error"></span>
    </div>
    <div class="field">
      <label for="no_hp">No. HP / WhatsApp <span aria-hidden="true">*</span></label>
      <input class="form-control" id="no_hp" name="no_hp" type="tel"
             value="<?= e($nilai['no_hp']) ?>" placeholder="081234567890"
             required maxlength="20" pattern="(\+62|62|0)8[0-9]{8,12}"
             data-pattern-message="Masukkan nomor HP yang valid, contoh: 081234567890.">
      <span class="field-error" id="no_hp-error"></span>
    </div>
  </div>

  <div class="field">
    <label for="alamat">Alamat / unit asal</label>
    <textarea class="form-control" id="alamat" name="alamat" rows="3" maxlength="500"
              placeholder="Opsional"><?= e($nilai['alamat']) ?></textarea>
    <span class="field-error" id="alamat-error"></span>
  </div>

  <div class="d-flex gap-2 justify-content-end mt-3">
    <a href="index.php" class="btn td-button td-button--secondary">Batal</a>
    <button type="submit" class="btn td-button td-button--primary">
      <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
      <?= $mode === 'ubah' ? 'Simpan Perubahan' : 'Simpan' ?>
    </button>
  </div>
</form>