/* assets/js/app.js  [Anggota 1]
   JavaScript milik aplikasi (dimuat di semua halaman lewat footer.php / auth_footer.php).
   Validasi form memakai atribut data-validate dari template (lihat admin.js). */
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

  // Konfirmasi password yang password-nya opsional (mis. form ubah pengguna):
  // kolom konfirmasi otomatis menjadi wajib begitu password diisi.
  document.querySelectorAll("[data-confirm]").forEach(function (konfirmasi) {
    var sumber = document.getElementById(konfirmasi.dataset.confirm);
    if (!sumber || konfirmasi.required) {
      return;
    }
    sumber.addEventListener("input", function () {
      konfirmasi.required = sumber.value !== "";
    });
  });

  // Menu mobile di halaman publik (layout/publik_header.php): buka/tutup navigasi.
  var tombolMenu = document.getElementById("site-menu-toggle");
  var navPublik = document.getElementById("site-navigation");
  var headerPublik = document.querySelector(".site-header");
  if (tombolMenu && navPublik && headerPublik) {
    var aturMenu = function (buka) {
      tombolMenu.setAttribute("aria-expanded", String(buka));
      tombolMenu.setAttribute(
        "aria-label",
        buka ? "Tutup navigasi" : "Buka navigasi",
      );
      navPublik.classList.toggle("is-open", buka);
    };
    headerPublik.classList.add("is-enhanced");
    tombolMenu.addEventListener("click", function () {
      aturMenu(tombolMenu.getAttribute("aria-expanded") !== "true");
    });
    navPublik.addEventListener("click", function (event) {
      if (event.target.closest("a")) {
        aturMenu(false);
      }
    });
  }

  // Modal konfirmasi hapus (layout/modal_hapus.php): isi ID dan nama data
  // dari tombol yang diklik sebelum modal tampil.
  var modalHapus = document.getElementById("modal-hapus");
  if (modalHapus) {
    modalHapus.addEventListener("show.bs.modal", function (event) {
      var tombol = event.relatedTarget;
      if (!tombol) {
        return;
      }
      document.getElementById("hapus-id").value =
        tombol.getAttribute("data-hapus-id") || "";
      document.getElementById("hapus-nama").textContent =
        tombol.getAttribute("data-hapus-nama") || "data ini";
    });
  }
})();
