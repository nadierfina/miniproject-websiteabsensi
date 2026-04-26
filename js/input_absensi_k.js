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

const form = document.querySelector("form");

if (form) {
  form.addEventListener("submit", function (e) {
    const employee = document.querySelector("[name='employee_name']").value;
    const role = document.querySelector("#role").value;
    const sekolah = document.querySelector("#sekolah").value;
    const time = document.querySelector("[name='time']").value;
    const date = document.querySelector("[name='date']").value;
    const status = document.querySelector("input[name='status']:checked");
    const image = document.querySelector("[name='image']").value;

    if (
      employee === "" ||
      role === "" ||
      sekolah === "" ||
      time === "" ||
      date === "" ||
      !status ||
      image === ""
    ) {
      e.preventDefault();

      Swal.fire({
        icon: "warning",
        title: "Form Belum Lengkap",
        text: "Semua data WAJIB diisi sebelum disimpan!",
        width: 360,
        confirmButtonText: "OK",
        backdrop: false,
      });
    }
  });
}
