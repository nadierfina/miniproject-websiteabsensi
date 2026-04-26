<?php
include "database/koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portal Admin - Data Admin</title>

    <link rel="stylesheet" href="css/bagian_atas.css">
    <link rel="stylesheet" href="css/data_admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- NAVBAR -->
    <header>
        <div class="navbar-left">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
            <h2>Portal Admin</h2>
        </div>
        <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
    </header>

    <!-- TAB NAVIGASI (Dashboard | Data Absen) -->
    <main>
        <div class="tab-container">
            <button class="tab inactive" onclick="window.location.href='dashboard.php'">Dashboard</button>
            <button class="tab active" onclick="window.location.href='portal_admin.php'">Data Absen</button>
        </div>

        <!-- BUTTON MENU -->
        <div class="menu-wrapper">
            <button class="menu-btn" onclick="location.href='portal_admin.php'">Input Data</button>
            <button class="menu-btn" onclick="location.href='data_pegawai.php'">Data Pegawai</button>
            <button class="menu-btn active" onclick="location.href='data_admin.php'">Data Admin</button>
            <button class="menu-btn" onclick="location.href='dashboard_analisis.php'">Dashboard Analisis</button>
            <button class="menu-btn" onclick="location.href='data_absensi.php'">Riwayat Harian</button>
        </div>

        <!-- ===== TAMBAH ADMIN ===== -->
        <div class="add-admin">
            <a href="input_admin.php">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" width="20" alt="Tambah">
                Tambah Admin
            </a>
        </div>

        <!-- ===== TABLE DATA ADMIN ===== -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Admin</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td><?= (int) $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['nama_admin']); ?></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td>********</td>
                        <td><?= htmlspecialchars($row['keterangan']); ?></td>
                        <td>
                            <a class="btn-edit" href="edt_dta_admn.php?id=<?= $row['id']; ?>">Edit</a>
                            <button class="btn-delete" onclick="hapusAdmin(<?= $row['id']; ?>)">Hapus</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>    

    <!-- SWEETALERT KONFIRMASI HAPUS -->
    <script>
    function hapusAdmin(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data admin akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hps_dta_admin.php?id=' + id + '&status=deleted';
            }
        });
    }
    </script>

    <!-- SWEETALERT SUKSES SETELAH HAPUS -->
    <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data admin berhasil dihapus',
        width: 340,
        showConfirmButton: false,
        timer: 1800,
        backdrop: false
    });

    setTimeout(() => {
        window.history.replaceState(null, null, 'data_admin.php');
    }, 1900);
    </script>
    <?php endif; ?>

    <!-- SWEETALERT SUKSES SETELAH EDIT -->
    <?php if (isset($_GET['status'])): ?>
    <script>
    <?php if ($_GET['status'] === 'updated'): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data admin berhasil diperbarui',
        width: 340,
        showConfirmButton: false,
        timer: 1800,
        backdrop: false
    });
    <?php elseif ($_GET['status'] === 'error'): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Data admin gagal diperbarui',
        width: 340,
        showConfirmButton: true,
        backdrop: false
    });
    <?php endif; ?>
    </script>
    <?php endif; ?>

</body>
</html>
