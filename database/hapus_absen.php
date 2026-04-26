<?php

include "database/riwayat.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM inputabsen WHERE id = '$id'");
}

header("Location: riwayat.php");
exit();
