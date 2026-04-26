<?php
include "database/koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data_admin.php';</script>";
    exit;
}

// ===== PROSES UPDATE =====
if (isset($_POST['update'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $username   = mysqli_real_escape_string($conn, $_POST['username']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET
                    nama_admin='$nama',
                    username='$username',
                    password='$password',
                    keterangan='$keterangan'
                WHERE id=$id";
    } else {
        $sql = "UPDATE users SET
                    nama_admin='$nama',
                    username='$username',
                    keterangan='$keterangan'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        // Redirect ke halaman utama dengan status untuk SweetAlert
        header("Location: data_admin.php?status=updated");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: ".mysqli_error($conn)."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <link rel="stylesheet" href="css/input_admin.css">
</head>

<body>

    <!-- HEADER -->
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

            <form method="POST">
                <div class="row">
                    <label>Nama Admin</label>
                    <input type="text" name="nama" value="<?= $data['nama_admin'] ?>" required>
                </div>

                <div class="row">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= $data['username'] ?>" required>
                </div>

                <div class="row">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
                </div>

                <div class="row">
                    <label>Status</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="keterangan" value="Aktif" 
                                <?= ($data['keterangan'] == 'Aktif') ? 'checked' : '' ?>> Aktif
                        </label>

                        <label>
                            <input type="radio" name="keterangan" value="Tidak Aktif"
                                <?= ($data['keterangan'] == 'Tidak Aktif') ? 'checked' : '' ?>> Tidak Aktif
                        </label>
                    </div>
                </div>

                <div class="btn-wrapper">
                    <button name="update" class="submit-btn">Simpan</button>
                </div>
            </form>
        </div>
    </main>

</body>

</html>