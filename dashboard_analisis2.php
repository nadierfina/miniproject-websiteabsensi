<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Analisis Absensi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- CSS -->
  <link rel="stylesheet" href="./css/dashboard_analisis.css">
</head>
<body>

<!-- NAVBAR -->
<header class="navbar">
  <div class="navbar-left">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
    <h2>Portal Admin</h2>
  </div>
  <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
</header>

<!-- TAB -->
<div class="tab-container">
  <button class="tab inactive" onclick="window.location.href='dashboard.php'">Dashboard</button>
  <button class="tab active">Data Absen</button>
</div>

<!-- MENU -->
<div class="menu-wrapper">
  <button class="menu-btn" onclick="location.href='portal_admin.php'">Input Data</button>
  <button class="menu-btn" onclick="location.href='data_pegawai.php'">Data Pegawai</button>
  <button class="menu-btn" onclick="location.href='data_admin.php'">Data Admin</button>
  <button class="menu-btn active">Dashboard Analisis</button>
  <button class="menu-btn" onclick="location.href='data_absensi.php'">Riwayat Harian</button>
</div>

<!-- DASHBOARD -->
<main class="dashboard-container">

  <h2 class="page-title">Analisis Absensi Bulanan</h2>

  <div class="chart-grid">

    <div class="chart-card">
      <h4>Perbandingan Kehadiran</h4>
      <canvas id="lineKehadiran"></canvas>
    </div>

    <div class="chart-card">
      <h4>Rekap Absensi Bulan Ini</h4>
      <canvas id="donutAbsensi"></canvas>
    </div>

    <div class="chart-card">
      <h4>Ketidakhadiran: Izin vs Sakit</h4>
      <canvas id="izinSakit"></canvas>
    </div>

    <div class="chart-card">
      <h4>Pola Keterlambatan</h4>
      <canvas id="terlambatChart"></canvas>
    </div>

    <div class="chart-card">
      <h4>Rekap Harian</h4>
      <canvas id="rekapHarian"></canvas>
    </div>

  </div>

  <h3 class="section-title">Analisis Per Hari</h3>

  <div class="day-grid">
    <div class="day-card">Senin<span>3</span></div>
    <div class="day-card">Selasa<span>3</span></div>
    <div class="day-card">Rabu<span>3</span></div>
    <div class="day-card">Kamis<span>3</span></div>
    <div class="day-card">Jumat<span>3</span></div>
    <div class="day-card">Sabtu<span>3</span></div>
  </div>

  <h3 class="section-title warning">⚠ Peringatan</h3>

  <div class="warning-grid">
    <div class="warning-card red">
      <h5>Sering Sakit</h5>
      <p>Budi Santoso</p>
      <p>Siti Rahma</p>
    </div>

    <div class="warning-card yellow">
      <h5>Sering Izin</h5>
      <p>Dewi Lestari</p>
      <p>Rizki Pratama</p>
    </div>

    <div class="warning-card orange">
      <h5>Sering Terlambat</h5>
      <p>Andi Setiawan</p>
      <p>Rudi Hernawan</p>
    </div>
  </div>

  <div class="kesimpulan">
    <h3>Kesimpulan</h3>
    <p>
      Tingkat kehadiran karyawan tergolong baik, namun masih terdapat
      beberapa karyawan dengan keterlambatan dan izin tinggi.
    </p>
  </div>

</main>

<script src="js/dashboard_analisis.js"></script>
</body>
</html>
