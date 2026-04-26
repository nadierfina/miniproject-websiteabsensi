<?php
// === KONEKSI LANGSUNG KE DATABASE ===
$conn = mysqli_connect("localhost", "root", "", "miniprojek"); // ubah "miniproyek" sesuai nama database kamu

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// === JIKA ADA FORM DIKIRIM ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_name = $_POST['employee_name'];
    $pegawai = $_POST['pegawai'];
    $time = $_POST['time'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    // Upload gambar
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    // Simpan ke database (ID otomatis)
    $query = "INSERT INTO inputabsen (employee_name, pegawai, time, date, status, image)
              VALUES ('$employee_name', '$pegawai', '$time', '$date', '$status', '$image')";
    mysqli_query($conn, $query);
}

// === AMBIL DATA UNTUK DITAMPILKAN ===
$result = mysqli_query($conn, "SELECT * FROM inputabsen ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Absensi Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>
    <header>
        <div class="header-left">
            <img src="Admin.png" alt="user" class="avatar">
            <h3>Portal Admin</h3>
        </div>
        <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
    </header>

    <main>
        <div class="tab-container">
            <button class="tab inactive" onclick="window.location.href='dashboard.php'">Dashboard</button>
            <button class="tab active" onclick="window.location.href='admin.php'">Data Absen</button>
        </div>

        <main class="menu-container">
            <a href="admin.php" class="menu active">Input Absensi</a>
            <a href="dashboard_analisis.php" class="menu">Dashboard Analisis</a>
            <a href="riwayat.php" class="menu">Riwayat Harian</a>
        </main>

        <!-- === FORM INPUT ABSENSI === -->
        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data">
                <label>Nama Karyawan</label>
                <input type="text" name="employee_name" placeholder="Masukkan nama karyawan" required>

                <label>Status Pegawai</label>
                <div>
                    <label><input type="radio" name="pegawai" value="Karyawan" checked> Karyawan </label>
                    <label><input type="radio" name="pegawai" value="Magang"> Magang </label>
                </div>

                <label>Waktu</label>
                <input type="time" name="time" required>

                <label>Tanggal</label>
                <input type="date" name="date" required>

                <label>Keterangan</label>
                <div class="radio-group">
                    <label><input type="radio" name="status" value="masuk" required> Masuk</label>
                    <label><input type="radio" name="status" value="izin" required> Izin</label>
                    <label><input type="radio" name="status" value="sakit" required> Sakit</label>
                </div>

                <label>Gambar</label>
                <input type="file" name="image" required>

                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </main>
</body>

</html>