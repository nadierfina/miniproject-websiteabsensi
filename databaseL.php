<?php

$servername = "localhost";
$dbname = "absennoprojek";
$user = "root";
$pass = "";

$conn = mysqli_connect($servername, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = "VALUES ('Admin', 'admin123')";

    if (mysqli_query($conn, $query)) {
        header("Location: admin.php");
    } else {
        echo "Gagal memasukkan data: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
