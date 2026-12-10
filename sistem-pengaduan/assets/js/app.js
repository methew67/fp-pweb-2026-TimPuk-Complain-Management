/* assets/js/app.js  [Anggota 1]
   JavaScript milik aplikasi (dimuat di semua halaman lewat footer.php / auth_footer.php).
   Validasi form memakai atribut data-validate dari template (lihat admin.js).
   Isi berikutnya: modal konfirmasi hapus (Hari 4) dan grafik dashboard. */
(function () {
  "use strict";

  // Tombol mata di kolom password: tampilkan / sembunyikan isi password.
  // Pemakaian: <button data-password="id_input_password">
  document.querySelectorAll("[data-password]").forEach(function (tombol) {
    tombol.addEventListener("click", function () {
      var input = document.getElementById(tombol.dataset.password);
      if (!input) {
        return;
      }
      var tampil = input.type === "password";
      input.type = tampil ? "text" : "password";
      tombol.setAttribute("aria-pressed", String(tampil));
      tombol.setAttribute(
        "aria-label",
        (tampil ? "Sembunyikan" : "Tampilkan") + " password",
      );
      tombol.innerHTML =
        '<i class="fa-solid fa-' +
        (tampil ? "eye-slash" : "eye") +
        '" aria-hidden="true"></i>';
    });
  });
})();
