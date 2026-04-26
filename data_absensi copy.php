<?php
include "database/koneksi.php";

$query = "SELECT * FROM inputabsen ORDER BY date DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die(mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/data_absensi.css">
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

    <!-- TOMBOL REKAP -->
        <div class="rekap-btn">
            <a href="rekap_dta_absensi.php" class="menu-btn">
                Rekap Absensi
            </a>
        </div>

    <!-- ===== TABLE RIWAYAT ABSEN ===== -->
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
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
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['employee_name']); ?></td>
                        <td><?= htmlspecialchars($row['role']); ?></td>
                        <td><?= htmlspecialchars($row['time']); ?></td>
                        <td><?= htmlspecialchars($row['date']); ?></td>
                        <td><?= htmlspecialchars($row['status']); ?></td>

                        <td>
                            <div class="foto-wrapper">
                                <?php if (!empty($row['image']) && file_exists("uploads/" . $row['image'])) : ?>
                                    <img src="uploads/<?= $row['image']; ?>" alt="Foto Absen">
                                <?php else : ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </div>
                        </td>

                        <td>
                            <a href="edt_dta_absen.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                            <a href="hps_dta_absen.php?id=<?= $row['id'] ?>"
                            class="btn-delete"
                            onclick="return confirm('Yakin hapus data?')">
                            Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>

    <script src="js/data_absen.js"></script>

</body>
</html>
