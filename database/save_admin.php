<?php

include "koneksi.php";

// Ambil data dari form
$nama_admin = $_POST['nama_admin'];
$username   = $_POST['username'];
$password   = password_hash($_POST['password'], PASSWORD_DEFAULT);
$keterangan = $_POST['ket'];

// Simpan ke database
$sql = "INSERT INTO users (nama_admin, username, password, keterangan)
        VALUES ('$nama_admin', '$username', '$password', '$keterangan')";

mysqli_query($conn, $sql);

// Kembali ke halaman portal admin
header("Location: portal_admin.php");
exit;
