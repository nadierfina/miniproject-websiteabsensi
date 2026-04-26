console.log("Halaman Input Absensi Aktif");

function goBack() {
  history.back();
}

function reloadPage() {
  location.reload();
}

function updatePegawai(select) {
  // Ambil option yang dipilih
  const selected = select.options[select.selectedIndex];

  // Ambil data dari atribut
  const role = selected.getAttribute("data-role");
  const sekolah = selected.getAttribute("data-sekolah");

  // Masukkan ke input
  document.getElementById("role").value = role ? role : "";
  document.getElementById("sekolah").value = sekolah ? sekolah : "";
}
