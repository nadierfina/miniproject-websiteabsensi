<?php
include "database/koneksi.php";

// Ambil data pegawai
$data_pegawai = mysqli_query($conn, "SELECT * FROM pegawai ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Kehadiran</title>
    <link rel="stylesheet" href="css/input_absensi.css">
</head>

<body>

<header>
    <div class="navbar-left">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
        <h2>Portal Admin</h2>
    </div>
    <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
</header>

<main>

    <div class="sub-header">
        <div class="nav-icon-group">
            <a href="portal_admin.php">
                <img src="img/kembali.png" class="nav-icon">
            </a>
            <a href="javascript:location.reload();">
                <img src="img/reset.png" class="nav-icon">
            </a>
        </div>

        <div class="title-group">
            <img src="img/note.png" class="title-icon">
            <h3>Input Data Kehadiran</h3>
        </div>

        <div class="empty"></div>
    </div>

    <div class="form-container">
        <form action="save_absen.php" method="POST" enctype="multipart/form-data">

            <!-- PILIH PEGAWAI -->
            <div class="row">
                <label>Pilih Pegawai</label>
                <select name="employee_name" required onchange="updatePegawai(this)">
                    <option value="">-- Pilih --</option>
                    <?php while ($p = mysqli_fetch_assoc($data_pegawai)) { ?>
                        <option 
                            value="<?= htmlspecialchars($p['nama']); ?>"
                            data-role="<?= htmlspecialchars($p['role']); ?>"
                            data-sekolah="<?= htmlspecialchars($p['sekolah']); ?>"
                        >
                            <?= htmlspecialchars($p['nama']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- ROLE -->
            <div class="row">
                <label>Role / Jabatan</label>
                <input type="text" id="role" name="role" readonly>
            </div>

            <!-- SEKOLAH -->
            <div class="row">
                <label>Sekolah (Jika Magang)</label>
                <input type="text" id="sekolah" name="sekolah" readonly>
            </div>

            <!-- WAKTU -->
            <div class="row">
                <label>Waktu</label>
                <input type="time" name="time" required>
            </div>

            <!-- TANGGAL -->
            <div class="row">
                <label>Tanggal</label>
                <input type="date" name="date" required>
            </div>

            <!-- STATUS -->
            <div class="row">
                <label>Keterangan</label>
                <div class="radio-group">
                    <label><input type="radio" name="status" value="Masuk" required> Masuk</label>
                    <label><input type="radio" name="status" value="Izin"> Izin</label>
                    <label><input type="radio" name="status" value="Sakit"> Sakit</label>
                </div>
            </div>

            <!-- FOTO -->
            <div class="row">
                <label>Gambar</label>
                <div class="custom-file">
                    <label for="fileUpload" class="file-label">
                        <img src="https://cdn-icons-png.flaticon.com/512/659/659852.png">
                        Choose File
                    </label>
                    <input type="file" id="fileUpload" name="image" accept="image/*">
                </div>
            </div>

            <div class="btn-wrapper">
                <button type="submit" class="submit-btn">Simpan</button>
            </div>

        </form>
    </div>

</main>

<script src="js/input_absensi.js"></script>

<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['status'])): ?>
<script>
<?php if ($_GET['status'] === 'success'): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data kehadiran berhasil disimpan',
    width: 340,
    showConfirmButton: false,
    timer: 1900,
    backdrop: false
});
<?php elseif ($_GET['status'] === 'duplicate'): ?>
Swal.fire({
    icon: 'warning',
    title: 'Data Sudah Ada',
    text: 'Pegawai sudah melakukan absensi pada tanggal tersebut',
    width: 360,
    showConfirmButton: true,
    backdrop: false
});
<?php elseif ($_GET['status'] === 'error'): ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Data gagal disimpan',
    width: 340,
    showConfirmButton: true,
    backdrop: false
});
<?php endif; ?>
</script>
<?php endif; ?>

</body>
</html>
