<?php
include "database/koneksi.php";

/* ===== AMBIL ID DARI URL ===== */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'ID tidak valid',
            showConfirmButton: true
        }).then(() => window.location='data_absensi.php');
    </script>";
    exit;
}

/* ===== AMBIL DATA LAMA ===== */
$q = mysqli_query($conn, "SELECT * FROM inputabsen WHERE id=$id");
$data = mysqli_fetch_assoc($q);
if (!$data) {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Data tidak ditemukan',
            showConfirmButton: true
        }).then(() => window.location='data_absensi.php');
    </script>";
    exit;
}

/* ===== PROSES UPDATE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $employee_name = mysqli_real_escape_string($conn, $_POST['employee_name']);
    $role          = mysqli_real_escape_string($conn, $_POST['role']);
    $time          = mysqli_real_escape_string($conn, $_POST['time']);
    $date          = mysqli_real_escape_string($conn, $_POST['date']);
    $status_input  = mysqli_real_escape_string($conn, $_POST['status']);

    // ===== DETEKSI TERLAMBAT =====
    $status_final = $status_input;
    if ($status_input === "Masuk") {
        // jika lebih dari jam 08:00, ubah status menjadi Terlambat
        if (strtotime($time) > strtotime("08:00:00")) {
            $status_final = "Terlambat";
        }
    }

    /* ===== UPLOAD FOTO (OPSIONAL) ===== */
    if (!empty($_FILES['foto']['name'])) {

        $foto = time() . "_" . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/$foto");

        $sql = "UPDATE inputabsen SET
                    employee_name='$employee_name',
                    role='$role',
                    time='$time',
                    date='$date',
                    status='$status_final',
                    image='$foto'
                WHERE id=$id";
    } else {

        $sql = "UPDATE inputabsen SET
                    employee_name='$employee_name',
                    role='$role',
                    time='$time',
                    date='$date',
                    status='$status_final'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: edt_dta_absen.php?id=$id&status=updated");
        exit;
    } else {
        header("Location: edt_dta_absen.php?id=$id&status=error");
        exit;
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        <div class="sub-header">
            <div class="nav-icon-group">
                <a href="portal_admin.php">
                    <img src="img/kembali.png" class="nav-icon" title="Kembali">
                </a>
                <a href="javascript:location.reload();">
                    <img src="img/reset.png" class="nav-icon" title="Muat Ulang Halaman">
                </a>
            </div>

            <div class="title-group">
                <img src="img/admin-.png" class="title-icon">
                <h3>Edit Data Admin</h3>
            </div>

            <div class="empty"></div>
        </div>
            
        <div class="form-container">
            <form method="post" enctype="multipart/form-data">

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
                    <div class="custom-file">
                        <label for="fileUpload" class="file-label">
                            <img src="https://cdn-icons-png.flaticon.com/512/659/659852.png"> Choose File
                        </label>
                        <input type="file" id="fileUpload" name="foto" accept="image/*">
                    </div>

                    <?php if (!empty($data['image'])): ?>
                        <label>Gambar saat ini:</label><br>
                        <img src="uploads/<?= $data['image']; ?>" width="120">
                    <?php endif; ?>
                </div>

                <div class="btn-wrapper">
                    <button class="submit-btn">Simpan</button>
                </div>
            </form>
        </div>
    </main>

    <!-- SweetAlert2 otomatis menutup dan redirect -->
    <?php if (isset($_GET['status'])): ?>
    <script>
    <?php if ($_GET['status'] === 'updated'): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data absensi berhasil diperbarui',
        width: 340,
        showConfirmButton: false,
        timer: 1500,
        backdrop: false
    }).then(() => {
        window.location.href = 'data_absensi.php';
    });
    <?php elseif ($_GET['status'] === 'error'): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Data absensi gagal diperbarui',
        width: 340,
        showConfirmButton: true,
        backdrop: false
    });
    <?php endif; ?>
    </script>
    <?php endif; ?>

</body>
</html>
