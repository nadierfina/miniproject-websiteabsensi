<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "absennoprojek";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$employee_name = $_POST['employee_name'];
$pegawai = $_POST['pegawai'];
$time = $_POST['time'];
$date = $_POST['date'];
$status = $_POST['status'];

$sql = "INSERT INTO inputabsen (employee_name, pegawai, time, date, status)
        VALUES ('$employee_name', '$pegawai', '$time', '$date', '$status')";

if ($conn->query($sql) === true) {
    // redirect ke halaman form dengan parameter sukses
    header("Location: karyawan.php?success=true");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
