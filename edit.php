<?php
include "database/koneksi.php";

/* ================== AMBIL ID ================== */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); window.location='riwayat.php';</script>";
    exit;
}

/* ================== AMBIL DATA ================== */
$stmt = mysqli_prepare($conn, "SELECT * FROM inputabsen WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location='riwayat.php';</script>";
    exit;
}

/* ================== PROSES UPDATE ================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_name = $_POST['employee_name'];
    $role          = $_POST['role'];
    $time          = $_POST['time'];
    $date          = $_POST['date'];
    $status        = $_POST['status'];

    /* ==== UPLOAD GAMBAR (OPSIONAL) ==== */
    if (!empty($_FILES['image']['name'])) {

        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }

        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");

        $sql = "UPDATE inputabsen 
                SET employee_name=?, role=?, time=?, date=?, status=?, image=?
                WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "ssssssi",
            $employee_name,
            $role,
            $time,
            $date,
            $status,
            $image,
            $id,
        );

    } else {

        $sql = "UPDATE inputabsen 
                SET employee_name=?, role=?, time=?, date=?, status=?
                WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $employee_name,
            $role,
            $time,
            $date,
            $status,
            $id,
        );
    }

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data absensi berhasil diperbarui'); window.location='riwayat.php';</script>";
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kehadiran</title>
    <link rel="stylesheet" href="css/input_absensi.css">
</head>

<body>

<header>
    <div class="navbar-left">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
        <h2>Portal Admin</h2>
    </div>
    <button class="logout" onclick="location.href='awalan.php'">KELUAR</button>
</header>

<main>

<div class="form-container">
<form method="post" enctype="multipart/form-data">

    <div class="row">
        <label>ID</label>
        <input type="number" value="<?= $data['id']; ?>" readonly>
    </div>

    <div class="row">
        <label>Nama Karyawan</label>
        <input type="text" name="employee_name" value="<?= htmlspecialchars($data['employee_name']); ?>" required>
    </div>

    <div class="row">
        <label>Status Pegawai</label>
        <div class="radio-group">
            <label><input type="radio" name="role" value="Karyawan" <?= $data['role'] == 'Karyawan' ? 'checked' : ''; ?>> Karyawan</label>
            <label><input type="radio" name="role" value="Magang" <?= $data['role'] == 'Magang' ? 'checked' : ''; ?>> Magang</label>
        </div>
    </div>

    <div class="row">
        <label>Waktu</label>
        <input type="time" name="time" value="<?= $data['time']; ?>" required>
    </div>

    <div class="row">
        <label>Tanggal</label>
        <input type="date" name="date" value="<?= $data['date']; ?>" required>
    </div>

    <div class="row">
        <label>Keterangan</label>
        <div class="radio-group">
            <label><input type="radio" name="status" value="Masuk" <?= $data['status'] == 'Masuk' ? 'checked' : ''; ?>> Masuk</label>
            <label><input type="radio" name="status" value="Izin" <?= $data['status'] == 'Izin' ? 'checked' : ''; ?>> Izin</label>
            <label><input type="radio" name="status" value="Sakit" <?= $data['status'] == 'Sakit' ? 'checked' : ''; ?>> Sakit</label>
        </div>
    </div>

    <div class="row">
        <label>Gambar</label>
        <input type="file" name="image" accept="image/*">
        <?php if (!empty($data['image'])): ?>
            <br><img src="uploads/<?= $data['image']; ?>" width="120">
        <?php endif; ?>
    </div>

    <div class="btn-wrapper">
        <button class="submit-btn">Simpan</button>
    </div>

</form>
</div>

</main>
</body>
</html>
