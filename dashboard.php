<?php
$conn = mysqli_connect("localhost", "root", "", "absennoprojek_db");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = mysqli_query(
    $conn,
    "SELECT LOWER(status) AS status, COUNT(*) AS total 
     FROM inputabsen 
     GROUP BY LOWER(status)"
);

$data = [];
while ($row = mysqli_fetch_assoc($sql)) {
    $data[$row['status']] = $row['total'];
}

$masuk     = $data['masuk'] ?? 0;
$sakit     = $data['sakit'] ?? 0;
$izin      = $data['izin'] ?? 0;
$terlambat = $data['terlambat'] ?? 0;
$total     = array_sum($data);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama</title>
    <link rel="stylesheet" href="css/bagian_atas.css"> 
    <link rel="stylesheet" href="css/dashboard_awalan.css">
    <script src="js/dashboard.js" defer></script>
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
        <div class="tab-container">
            <button class="tab active" onclick="window.location.href='dashboard.php'">Dashboard</button>
            <button class="tab inactive" onclick="window.location.href='portal_admin.php'">Data Absen</button>
        </div>

        <div class="dashboard-container">
        <h2 class="title">Dashboard Utama</h2>

            <div class="cards-modern">
                <div class="stat-card gradient-purple">
                    <div class="stat-title">Total Kehadiran</div>
                    <div class="stat-number"><?= $total ?></div>
                    <div class="stat-desc">👥 Total semua data</div>
                </div>

                <div class="stat-card gradient-blue">
                    <div class="stat-title">Masuk</div>
                    <div class="stat-number"><?= $masuk ?></div>
                    <div class="stat-desc">📊 <?= round(($masuk / max($total,1)) * 100,1) ?>% dari total</div>
                </div>

                <div class="stat-card gradient-orange">
                    <div class="stat-title">Terlambat</div>
                    <div class="stat-number"><?= $terlambat ?></div>
                    <div class="stat-desc">⏰ Perlu perhatian</div>
                </div>

                <div class="stat-card gradient-green">
                    <div class="stat-title">Izin</div>
                    <div class="stat-number"><?= $izin ?></div>
                    <div class="stat-desc">✅ Disetujui</div>
                </div>

                <div class="stat-card gradient-violet">
                    <div class="stat-title">Sakit</div>
                    <div class="stat-number"><?= $sakit ?></div>
                    <div class="stat-desc">💊 Ada surat</div>
                </div>
            </div>

            <div class="quick-actions-box">
                <h3>Aksi Cepat</h3>
                <a href="data_absensi.php" class="action-item">
                    <h4>Kelola Absensi</h4>
                    <p>Lihat dan Kelola Data Absensi</p>
                </a>
            </div>
        </div>
    </main>
</body>

</html>
