<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "absennoprojek";

// Koneksi ke database
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ambil data dari form
$employee_name = $_POST['employee_name'];
$pegawai = $_POST['pegawai'];
$time = $_POST['time'];
$date = $_POST['date'];
$status = $_POST['status'];

// Folder tempat gambar disimpan
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

// Ambil nama file gambar
$image_name = basename($_FILES["image"]["name"]);
$target_file = $target_dir . $image_name;

// Pindahkan gambar ke folder "uploads"
if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {

    // Simpan ke database
    $query = "INSERT INTO inputabsen (employee_name, pegawai, time, date, status, image) 
              VALUES ('$employee_name', '$pegawai', '$time', '$date', '$status', '$image_name')";

    if (mysqli_query($conn, $query)) {
        header("Location: riwayat.php");
        exit;
    } else {
        echo "Gagal menyimpan ke database: " . mysqli_error($conn);
    }
} else {
    echo "Upload gambar gagal!";
}

mysqli_close($conn);
