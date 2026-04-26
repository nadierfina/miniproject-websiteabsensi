<?php
include "database/koneksi.php";

$result = mysqli_query(
    $conn,
    "SELECT id, employee_name, role, time, date, status, image 
     FROM inputabsen 
     ORDER BY id DESC"
);

if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

$totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM inputabsen");
$totalRow = mysqli_fetch_assoc($totalResult);
$totalData = $totalRow['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin</title>
    <link rel="stylesheet" href="css/bagian_atas.css">
    <link rel="stylesheet" href="css/data_absensi.css">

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
            <button class="menu-btn" onclick="location.href='data_admin.php'">Data Admin</button>
            <button class="menu-btn" onclick="location.href='dashboard_analisis.php'">Dashboard Analisis</button>
            <button class="menu-btn active" onclick="location.href='data_absensi.php'">Riwayat Harian</button>
        </div>

        <!-- ===== REKAP ABSENSI ===== -->
        <div class="rekap-btn">
            <a href="rekap_dta_absensi.php" class="btn-rekap">
                Rekap Kehadiran
            </a>
        </div>
        
        <div class="rekap-btn" style="margin-top:10px; display:flex; gap:10px;">
            <form action="import_absensi_excel.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="file_excel" accept=".xls,.xlsx" required>
                <button type="submit" class="btn-rekap">
                    Import Excel
                </button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Status Pegawai</th>
                        <th>Waktu</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                        $no = $totalData;
                        while ($row = mysqli_fetch_assoc($result)) : 
                    ?>
                    <tr>
                        <td><?= $no--; ?></td>
                        <td><?= htmlspecialchars($row['employee_name']); ?></td>
                        <td><?= htmlspecialchars($row['role']); ?></td>
                        <td><?= htmlspecialchars($row['time']); ?></td>
                        <td><?= htmlspecialchars($row['date']); ?></td>
                        <td><?= htmlspecialchars($row['status']); ?></td>

                        <td>
                            <div class="foto-wrapper">
                                <?php if (!empty($row['image']) && file_exists("uploads/".$row['image'])) : ?>
                                    <img src="uploads/<?= $row['image']; ?>" alt="Foto">
                                <?php else : ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td class="aksi-col">
                            <a href="edt_dta_absen.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="javascript:void(0);" class="btn-delete"
                            onclick="hapusAbsensi(<?= $row['id']; ?>)">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- SWEETALERT KONFIRMASI HAPUS -->
    <script>
    function hapusAbsensi(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data absen akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'hps_dta_absen.php?id=' + id + '&status=deleted';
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
        text: 'Data absen berhasil dihapus',
        width: 340,
        showConfirmButton: false,
        timer: 1800,
        backdrop: false
    });

    setTimeout(() => {
        window.history.replaceState(null, null, 'data_absensi.php');
    }, 1900);
    </script>
    <?php endif; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'imported'): ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Import Selesai',
        html: `
            <b>Berhasil:</b> <?= $_GET['ok'] ?> data<br>
            <b>Duplikat:</b> <?= $_GET['dup'] ?> data<br>
            <b>Nama tidak terdaftar:</b> <?= $_GET['miss'] ?? 0 ?> data
        `
    });
    </script>
    <?php endif; ?>


</body>
</html>
