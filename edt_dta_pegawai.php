<?php
include "database/koneksi.php";

/* ===== AMBIL ID ===== */
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($conn, "SELECT * FROM pegawai WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: data_pegawai.php");
    exit;
}

/* ===== UPDATE DATA ===== */
if (isset($_POST['simpan'])) {

    $nama    = $_POST['nama'];
    $role    = $_POST['role'];
    $sekolah = ($role === 'Magang') ? $_POST['sekolah'] : '';

    $update = mysqli_query($conn, "
        UPDATE pegawai SET
            nama='$nama',
            role='$role',
            sekolah='$sekolah'
        WHERE id='$id'
    ");

    if ($update) {
        header("Location: data_pegawai.php?status=updated");
    } else {
        header("Location: data_pegawai.php?status=error");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pegawai</title>

    <link rel="stylesheet" href="css/input_pegawai.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<!-- ================= HEADER ================= -->
<header>
    <div class="navbar-left">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
        <h2>Portal Admin</h2>
    </div>
    <button class="logout" onclick="window.location.href='data_pegawai.php'">KEMBALI</button>
</header>

<main>

<!-- ================= SUB HEADER ================= -->
<div class="sub-header">
    <div class="nav-icon-group">
        <a href="data_pegawai.php">
            <img src="img/kembali.png" class="nav-icon" title="Kembali">
        </a>
        <a href="javascript:location.reload();">
            <img src="img/reset.png" class="nav-icon" title="Muat Ulang">
        </a>
    </div>

    <div class="title-group">
        <img src="img/pegawai.png" class="title-icon">
        <h3>Edit Data Pegawai</h3>
    </div>

    <div class="right-placeholder"></div>
</div>

<!-- ================= FORM ================= -->
<div class="form-container">
<form method="POST">

    <!-- Nama -->
    <div class="row">
        <label>Nama Pegawai</label>
        <input type="text" name="nama"
               value="<?= htmlspecialchars($data['nama']) ?>" required>
    </div>

    <!-- Role -->
    <div class="row">
        <label>Role / Jabatan</label>
        <div class="radio-group">
            <label>
                <input type="radio" name="role" value="Karyawan"
                <?= $data['role'] === 'Karyawan' ? 'checked' : '' ?>> Karyawan
            </label>
            <label>
                <input type="radio" name="role" value="Magang"
                <?= $data['role'] === 'Magang' ? 'checked' : '' ?>> Magang
            </label>
        </div>
    </div>

    <!-- Sekolah -->
    <div class="row" id="row-sekolah"
         style="<?= $data['role'] === 'Magang' ? '' : 'display:none;' ?>">
        <label>Sekolah (Jika Magang)</label>
        <input type="text" name="sekolah"
               value="<?= htmlspecialchars($data['sekolah']) ?>">
    </div>

    <!-- BUTTON -->
    <div class="btn-wrapper">
        <button type="submit" name="simpan" class="submit-btn">
            Simpan Perubahan
        </button>
    </div>

</form>
</div>

</main>

<!-- TOGGLE SEKOLAH -->
<script>
const radios = document.querySelectorAll('input[name="role"]');
const sekolahRow = document.getElementById('row-sekolah');

radios.forEach(radio => {
    radio.addEventListener('change', () => {
        sekolahRow.style.display =
            radio.value === 'Magang' ? 'block' : 'none';
    });
});
</script>

</body>
</html>
