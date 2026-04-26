console.log("Halaman Input Pegawai Aktif");

function goBack() {
  history.back();
}

function reloadPage() {
  location.reload();
}

document.addEventListener("DOMContentLoaded", function () {
  const magangRadio = document.querySelector('input[value="Magang"]');
  const karyawanRadio = document.querySelector('input[value="Karyawan"]');
  const sekolahRow = document.getElementById("row-sekolah");

  sekolahRow.style.display = "none";

  magangRadio.addEventListener("change", function () {
    sekolahRow.style.display = "grid";
  });

  karyawanRadio.addEventListener("change", function () {
    sekolahRow.style.display = "none";
  });
});
