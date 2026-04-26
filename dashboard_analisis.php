<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/bagian_atas.css"> 
    <link rel="stylesheet" href="css/dashboard_analisis.css">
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
            <button class="menu-btn active" onclick="location.href='dashboard_analisis.php'">Dashboard Analisis</button>
            <button class="menu-btn" onclick="location.href='data_absensi.php'">Riwayat Harian</button>
        </div>

        <iframe src="http://127.0.0.1:8000/" id="djangoFrame"></iframe>
    </main>

</body>

</html>