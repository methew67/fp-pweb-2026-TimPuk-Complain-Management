<?php
/**
 * modules/users/_form.php  [Anggota 1]
 * Isi formulir pengguna, dipakai bersama oleh tambah.php dan edit.php.
 * Variabel dari halaman pemanggil:
 *   $mode   'tambah' atau 'ubah'
 *   $nilai  array nilai kolom (untuk mengisi ulang form)
 *   $error  pesan kesalahan umum ('' jika tidak ada)
 * Catatan: pada mode 'ubah', password boleh dikosongkan (berarti tidak diganti).
 */
$wajib_password = ($mode === 'tambah');
?>
<?php if ($error !== ''): ?>
  <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="" id="form-user" data-validate novalidate>
  <?php if (function_exists('csrf_field')) { echo csrf_field(); } ?>
  <?php if ($mode === 'ubah'): ?>
    <input type="hidden" name="id_user" value="<?= (int) $nilai['id_user'] ?>">
  <?php endif; ?>

  <div class="form-grid">
    <div class="field">
      <label for="nama_lengkap">Nama lengkap <span aria-hidden="true">*</span></label>
      <input class="form-control" id="nama_lengkap" name="nama_lengkap" type="text"
             value="<?= e($nilai['nama_lengkap']) ?>" placeholder="Nama petugas / admin"
             required minlength="3" maxlength="100" autocomplete="off">
      <span class="field-error" id="nama_lengkap-error"></span>
    </div>
    <div class="field">
      <label for="username">Username <span aria-hidden="true">*</span></label>
      <input class="form-control" id="username" name="username" type="text"
             value="<?= e($nilai['username']) ?>" placeholder="contoh: petugas3"
             required minlength="3" maxlength="50" pattern="[A-Za-z0-9_]{3,50}"
             data-pattern-message="Gunakan 3 sampai 50 karakter: huruf, angka, atau garis bawah (_)."
             autocomplete="off">
      <span class="field-error" id="username-error"></span>
    </div>
  </div>

  <div class="form-grid">
    <div class="field">
      <label for="email">Email <span aria-hidden="true">*</span></label>
      <input class="form-control" id="email" name="email" type="email"
             value="<?= e($nilai['email']) ?>" placeholder="nama@email.com"
             required maxlength="120" autocomplete="off">
      <span class="field-error" id="email-error"></span>
    </div>
    <div class="field">
      <label for="role">Peran <span aria-hidden="true">*</span></label>
      <select class="form-select" id="role" name="role" required>
        <option value="petugas" <?= $nilai['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
        <option value="admin" <?= $nilai['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
      </select>
      <span class="field-error" id="role-error"></span>
    </div>
  </div>

  <div class="form-grid">
    <div class="field">
      <label for="password">Password <?= $wajib_password ? '<span aria-hidden="true">*</span>' : '' ?></label>
      <div class="kit-password">
        <input class="form-control" id="password" name="password" type="password"
               <?= $wajib_password ? 'required' : '' ?> minlength="8" autocomplete="new-password"
               aria-describedby="password-hint">
        <button class="btn kit-password-toggle" type="button" data-password="password"
                aria-label="Tampilkan password" aria-pressed="false">
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </button>
      </div>
      <small id="password-hint"><?= $wajib_password ? 'Minimal 8 karakter.' : 'Kosongkan jika password tidak ingin diganti.' ?></small>
      <span class="field-error" id="password-error"></span>
    </div>
    <div class="field">
      <label for="konfirmasi_password">Konfirmasi password <?= $wajib_password ? '<span aria-hidden="true">*</span>' : '' ?></label>
      <div class="kit-password">
        <input class="form-control" id="konfirmasi_password" name="konfirmasi_password" type="password"
               <?= $wajib_password ? 'required' : '' ?> minlength="8" autocomplete="new-password"
               data-confirm="password">
        <button class="btn kit-password-toggle" type="button" data-password="konfirmasi_password"
                aria-label="Tampilkan konfirmasi password" aria-pressed="false">
          <i class="fa-solid fa-eye" aria-hidden="true"></i>
        </button>
      </div>
      <span class="field-error" id="konfirmasi_password-error"></span>
    </div>
  </div>

  <div class="d-flex gap-2 justify-content-end mt-3">
    <a href="index.php" class="btn td-button td-button--secondary">Batal</a>
    <button type="submit" class="btn td-button td-button--primary">
      <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
      <?= $mode === 'ubah' ? 'Simpan Perubahan' : 'Simpan' ?>
    </button>
  </div>
</form>