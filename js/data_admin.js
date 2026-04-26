// KELUAR
function keluar() {
  Swal.fire({
    title: "Keluar?",
    text: "Anda akan kembali ke halaman awal",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Ya",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = "awalan.php";
    }
  });
}

// HAPUS ADMIN
function hapusAdmin(id) {
  Swal.fire({
    title: "Yakin hapus?",
    text: "Data admin tidak bisa dikembalikan!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#e63946",
    confirmButtonText: "Hapus",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = "hps_dta_admin.php?id=" + id;
    }
  });
}
