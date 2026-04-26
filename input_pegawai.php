<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Pegawai</title>
    <link rel="stylesheet" href="css/input_pegawai.css">
</head>

<body>

<!-- ================= HEADER ================= -->
<header>
    <div class="navbar-left">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
        <h2>Portal Admin</h2>
    </div>

    <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
</header>

<main>

    <!-- ================= SUB HEADER ================= -->
    <div class="sub-header">
        <div class="nav-icon-group">
            <a href="portal_admin.php">
                <img src="img/kembali.png" class="nav-icon" title="Kembali">
            </a>
            <a href="javascript:location.reload();">
                <img src="img/reset.png" class="nav-icon" title="Muat Ulang">
            </a>
        </div>

        <div class="title-group">
            <img src="img/pegawai.png" class="title-icon">
            <h3>Input Data Pegawai</h3>
        </div>

        <div class="right-placeholder"></div>
    </div>

    <!-- ================= FORM ================= -->
    <div class="form-container">
        <form action="save_pegawai.php" method="POST">

            <!-- ROW: Nama -->
            <div class="row">
                <label>Nama Pegawai</label>
                <input type="text" name="nama" required>
            </div>

            <!-- ROW: Role -->
            <div class="row">
                <label>Role / Jabatan</label>
                <div class="radio-group">
                    <label><input type="radio" name="role" value="Karyawan" required> Karyawan</label>
                    <label><input type="radio" name="role" value="Magang" required> Magang</label>
                </div>
            </div>

            <!-- ROW: Sekolah -->
            <div class="row" id="row-sekolah" style="display:none;">
                <label>Sekolah (Jika Magang)</label>
                <input type="text" name="sekolah" placeholder="Isi jika Magang">
            </div>

            <!-- SUBMIT BUTTON -->
            <div class="btn-wrapper">
                <button type="submit" class="submit-btn">Simpan</button>
            </div>

        </form>
    </div>

</main>

<script src="js/input_pegawai.js"></script>

<!-- ================= SWEETALERT ================= -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['status'])): ?>
<script>
<?php if ($_GET['status'] === 'success'): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data pegawai berhasil disimpan',
    width: 340,
    showConfirmButton: false,
    timer: 1900,
    backdrop: false
});
<?php elseif ($_GET['status'] === 'error'): ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Data pegawai gagal disimpan',
    width: 340,
    showConfirmButton: true,
    backdrop: false
});
<?php endif; ?>
</script>
<?php endif; ?>

</body>
</html>
