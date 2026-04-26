<?php
include "database/koneksi.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_FILES['file_excel'])) {
    header("Location: data_absensi.php?status=invalid");
    exit;
}

$ext = pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION);
if (!in_array($ext, ['xls','xlsx'])) {
    header("Location: data_absensi.php?status=invalid");
    exit;
}

$spreadsheet = IOFactory::load($_FILES['file_excel']['tmp_name']);
$data = $spreadsheet->getActiveSheet()->toArray();

$berhasil = 0;
$duplikat = 0;
$tidak_ditemukan = 0;

for ($i = 1; $i < count($data); $i++) {

    $nama   = mysqli_real_escape_string($conn, trim($data[$i][0]));
    $time   = mysqli_real_escape_string($conn, trim($data[$i][1]));
    $date   = mysqli_real_escape_string($conn, trim($data[$i][2]));
    $status = strtolower(trim($data[$i][3]));

    if ($nama == '' || $date == '') continue;

    // NORMALISASI STATUS
    if ($status == 'terlambat') {
        $status = 'masuk';
    }

    // AMBIL STATUS PEGAWAI DARI TABEL pegawai
    $qPegawai = mysqli_query($conn, "
        SELECT role 
        FROM pegawai 
        WHERE nama='$nama' 
        LIMIT 1
    ");

    if (mysqli_num_rows($qPegawai) == 0) {
        $miss++;
        continue; 
    }

    $p = mysqli_fetch_assoc($qPegawai);
    $role = $p['role'];


    // CEK DUPLIKAT ABSEN
    $cek = mysqli_query($conn, "
        SELECT id FROM inputabsen
        WHERE employee_name='$nama' AND date='$date'
    ");

    if (mysqli_num_rows($cek) > 0) {
        $duplikat++;
        continue;
    }

    // INSERT
    mysqli_query($conn, "
        INSERT INTO inputabsen (employee_name, role, time, date, status)
        VALUES ('$nama','$role','$time','$date','$status')
    ");

    $berhasil++;
}

header("Location: data_absensi.php?status=imported&ok=$berhasil&dup=$duplikat&miss=$tidak_ditemukan");
