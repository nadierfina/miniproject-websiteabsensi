<?php
include "database/koneksi.php";

// Ambil data dari form
$nama    = $_POST['nama'];
$role    = $_POST['role'];
$sekolah = $_POST['sekolah'] ?? '';

// ===== Query Simpan Pegawai =====
$query = "INSERT INTO pegawai (nama, role, sekolah)
          VALUES ('$nama', '$role', '$sekolah')";

if (mysqli_query($conn, $query)) {
    header("Location: input_pegawai.php?status=success");
} else {
    header("Location: input_pegawai.php?status=error");
}
exit;
