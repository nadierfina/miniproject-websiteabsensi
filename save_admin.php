<?php
include "database/koneksi.php";

// Ambil data dari form dan escape
$nama_admin = mysqli_real_escape_string($conn, $_POST['nama_admin']);
$username   = mysqli_real_escape_string($conn, $_POST['username']);
$password   = $_POST['password'];
$keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

// Validasi
if (empty($nama_admin) || empty($username) || empty($password) || empty($keterangan)) {
    header("Location: input_admin.php?status=error");
    exit;
}

// Hash password
$hashPassword = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database
$query = mysqli_query($conn, "
    INSERT INTO users (nama_admin, username, password, keterangan)
    VALUES ('$nama_admin', '$username', '$hashPassword', '$keterangan')
");

// Redirect dengan status
if ($query) {
    header("Location: input_admin.php?status=success");
    exit;
} else {
    header("Location: input_admin.php?status=error");
    exit;
}
