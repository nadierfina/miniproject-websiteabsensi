let deleteId = null;

function openDeletePopup(id) {
  deleteId = id;
  document.getElementById("deletePopup").style.display = "flex";
}

function closeDeletePopup() {
  deleteId = null;
  document.getElementById("deletePopup").style.display = "none";
}

document.getElementById("confirmDelete").addEventListener("click", function () {
  if (deleteId !== null) {
    window.location.href = "hps_dta_absen.php?id=" + deleteId;
  }
});
