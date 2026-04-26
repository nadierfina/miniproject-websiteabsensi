<?php
include "database/koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM pegawai ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Portal Admin - Data Pegawai</title>

<link rel="stylesheet" href="css/bagian_atas.css">
<link rel="stylesheet" href="css/dta_pegawai.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<!-- SWEETALERT -->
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
            <button class="menu-btn active" onclick="location.href='data_pegawai.php'">Data Pegawai</button>
            <button class="menu-btn" onclick="location.href='data_admin.php'">Data Admin</button>
            <button class="menu-btn" onclick="location.href='dashboard_analisis.php'">Dashboard Analisis</button>
            <button class="menu-btn" onclick="location.href='data_absensi.php'">Riwayat Harian</button>
        </div>

        <!-- TAMBAH -->
        <div class="add-pegawai">
            <a href="input_pegawai.php">
                <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" width="20">
                Tambah Pegawai
            </a>
        </div>

        <!-- TABLE -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pegawai</th>
                        <th>Role</th>
                        <th>Sekolah (Jika Magang)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php $no = 1; while ($d = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= htmlspecialchars($d['role']) ?></td>
                        <td><?= !empty($d['sekolah']) ? strtoupper($d['sekolah']) : '-' ?></td>
                        <td class="action-buttons">
                            <a href="edt_dta_pegawai.php?id=<?= $d['id'] ?>" class="btn-edit">Edit</a>
                            <button class="btn-delete" onclick="hapusPegawai(<?= $d['id'] ?>)">Hapus</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>

    <!-- SWEETALERT KONFIRMASI HAPUS -->
    <script>
    function hapusPegawai(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data pegawai akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hps_dta_pgwai.php?id=' + id;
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
        text: 'Data pegawai berhasil dihapus',
        width: 340,
        showConfirmButton: false,
        timer: 1800,
        backdrop: false
    });

    setTimeout(() => {
        window.history.replaceState(null, null, 'data_pegawai.php');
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
        text: 'Data pegawai berhasil diperbarui',
        width: 340,
        showConfirmButton: false,
        timer: 1800,
        backdrop: false
    });
    <?php elseif ($_GET['status'] === 'error'): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Data pegawai gagal diperbarui',
        width: 340,
        showConfirmButton: true,
        backdrop: false
    });
    <?php endif; ?>
    </script>
    <?php endif; ?>

</body>
</html>
