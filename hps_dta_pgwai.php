<?php
include "database/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pegawai WHERE id='$id'");

header("Location: data_pegawai.php?status=deleted");
exit;
