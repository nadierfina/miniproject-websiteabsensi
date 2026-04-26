<?php

include "database/koneksi.php";

// ambil data
$employee_name = $_POST["employee_name"];
$role = $_POST["role"];
$sekolah = $_POST["sekolah"];
$time = $_POST["time"];
$date = $_POST["date"];
$status = $_POST["status"];

// deteksi terlambat
$jam_masuk = "08:00";

if ($status === "Masuk" && $time > $jam_masuk) {
    $status = "Terlambat";
}

// upload gambar
$image = "";
if (!empty($_FILES["image"]["name"])) {
    $image = time() . "_" . $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/" . $image);
}

// deteksi duplikat
if (in_array($status, ["Masuk", "Terlambat"])) {
    $cek = mysqli_query($conn, "
        SELECT id FROM inputabsen
        WHERE employee_name = '$employee_name'
          AND date = '$date'
          AND status IN ('Masuk','Terlambat')
    ");

    if (mysqli_num_rows($cek) > 0) {
        header("Location: input_absen.php?status=duplicate");
        exit;
    }
}

// simpan
$query = "
INSERT INTO inputabsen (employee_name, role, sekolah, time, date, status, image)
VALUES ('$employee_name','$role','$sekolah','$time','$date','$status','$image')
";

if (mysqli_query($conn, $query)) {
    header("Location: input_absensi_k.php?status=success");
} else {
    header("Location: input_absensi_k.php?status=error");
}
exit;
