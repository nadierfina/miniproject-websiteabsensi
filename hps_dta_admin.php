<?php
include "database/koneksi.php";

$id = (int) $_GET['id'];

// Hapus data
mysqli_query($conn, "DELETE FROM users WHERE id=$id");

// Urutkan ulang ID
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
$counter = 1;
while ($row = mysqli_fetch_assoc($result)) {
    mysqli_query($conn, "UPDATE users SET id=$counter WHERE id=".$row['id']);
    $counter++;
}

// Reset AUTO_INCREMENT agar ID berikutnya berlanjut
mysqli_query($conn, "ALTER TABLE users AUTO_INCREMENT=$counter");

// Redirect ke halaman data_admin
header("Location: data_admin.php?status=deleted");
exit;
