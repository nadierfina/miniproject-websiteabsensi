<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin</title>

    <!-- CSS -->
    <link rel="stylesheet" href="css/bagian_atas.css">
    <link rel="stylesheet" href="css/portal_admin.css">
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
            <button class="menu-btn active" onclick="location.href='portal_admin.php'">Input Data</button>
            <button class="menu-btn" onclick="location.href='data_pegawai.php'">Data Pegawai</button>
            <button class="menu-btn" onclick="location.href='data_admin.php'">Data Admin</button>
            <button class="menu-btn" onclick="location.href='dashboard_analisis.php'">Dashboard Analisis</button>
            <button class="menu-btn" onclick="location.href='data_absensi.php'">Riwayat Harian</button>
        </div>

        <!-- CARD WRAPPER -->
        <div class="container">

            <!-- CARD 1 -->
            <div class="card blue" onclick="location.href='input_absen.php'">
                <img src="img/note.png" class="title-icon">
                <span>Input Data Kehadiran</span>
            </div>

            <!-- CARD 2 -->
            <div class="card lightblue" onclick="location.href='input_pegawai.php'">
                <img src="img/pegawai.png" class="title-icon">
                <span>Input Data Pegawai</span>
            </div>

            <!-- CARD 3 -->
            <div class="card darkblue full" onclick="location.href='input_admin.php'">
                <img src="img/admin-.png" class="title-icon">
                <span>Input Data Admin</span>
            </div>

        </div>

        <!-- JS -->
        <script src="script.js"></script>
    </main>
</body>
</html>
