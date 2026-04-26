<?php
include "database/koneksi.php";

$view = isset($_GET['view']) ? $_GET['view'] : 'mingguan';

$where = "1=1";


// filter nama
if (!empty($_GET['employee_name'])) {
    $nama = mysqli_real_escape_string($conn, $_GET['employee_name']);
    $where .= " AND employee_name='$nama'";
}

// filter tanggal
if (!empty($_GET['start']) && !empty($_GET['end'])) {
    $start = $_GET['start'];
    $end   = $_GET['end'];
    $where .= " AND date BETWEEN '$start' AND '$end'";
}

$query = mysqli_query($conn, "
    SELECT employee_name, role, sekolah, date, status 
    FROM inputabsen
    WHERE $where
    ORDER BY employee_name, date
");

// ambil list karyawan
$listPegawai = mysqli_query($conn, "SELECT DISTINCT employee_name FROM inputabsen");

// =====================
// DATA REKAP MINGGUAN
// =====================
$rekapData = [];
$tanggalList = [];

if ($view == 'mingguan') {

    $qRekap = mysqli_query($conn, "
        SELECT employee_name, sekolah, date, status
        FROM inputabsen
        WHERE $where
        ORDER BY employee_name, date
    ");

    while ($r = mysqli_fetch_assoc($qRekap)) {
        $nama = $r['employee_name'];
        $tgl  = $r['date'];
        $sts = strtolower($r['status']);
        if ($sts == 'terlambat') {
            $sts = 'masuk';
        }

        $day = date('w', strtotime($tgl)); // 0 = Minggu
        if ($day != 0) {
            $tanggalList[$tgl] = true;
        }

        if (!isset($rekapData[$nama])) {
          $rekapData[$nama] = [
            'sekolah' => $r['sekolah'],
            'hari' => [],
            'M' => 0,
            'I' => 0,
            'SK' => 0, 
            'A' => 0,
          ];
        }

        $rekapData[$nama]['hari'][$tgl] = $sts;

        if ($sts == 'masuk') {
            $rekapData[$nama]['M']++;
        } elseif ($sts == 'izin') {
            $rekapData[$nama]['I']++;
        } elseif ($sts == 'sakit') {
            $rekapData[$nama]['SK']++;
     }
    }

    $tanggalList = array_keys($tanggalList);
    sort($tanggalList);

    $totalHariMingguan = count($tanggalList);

    foreach ($rekapData as $nama => $data) {
    $rekapData[$nama]['A']
          = $totalHariMingguan
          - ($data['M'] + $data['I'] + $data['SK']);

      if ($rekapData[$nama]['A'] < 0) {
          $rekapData[$nama]['A'] = 0;
      }
    }
}

// =====================
// DATA REKAP BULANAN
// =====================
$rekapBulanan = [];
$tanggalBulan = [];

if ($view == 'bulanan') {

    $bulan = !empty($_GET['month']) ? $_GET['month'] : date('Y-m');

    $qBulan = mysqli_query($conn, "
        SELECT employee_name, sekolah, date, status
        FROM inputabsen
        WHERE DATE_FORMAT(date,'%Y-%m') = '$bulan'
        ORDER BY employee_name, date
    ");

    while ($r = mysqli_fetch_assoc($qBulan)) {
        $nama = $r['employee_name'];
        $tgl  = $r['date'];
        $sts = strtolower($r['status']);

        if ($sts == 'terlambat') {
            $sts = 'masuk';
        }

        $tanggalBulan[$tgl] = true;

        if (!isset($rekapBulanan[$nama])) {
            $rekapBulanan[$nama] = [
                'sekolah' => $r['sekolah'],
                'hari' => [],
                'M' => 0,
                'I' => 0,
                'SK' => 0,
                'A' => 0,
            ];
        }

        $rekapBulanan[$nama]['hari'][$tgl] = $sts;

        if ($sts == 'masuk') {
            $rekapBulanan[$nama]['M']++;
        } elseif ($sts == 'izin') {
            $rekapBulanan[$nama]['I']++;
        } elseif ($sts == 'sakit') {
            $rekapBulanan[$nama]['SK']++;
        }
    }

    $tanggalBulan = array_keys($tanggalBulan);
    sort($tanggalBulan);
    $totalHariBulan = count($tanggalBulan);

    foreach ($rekapBulanan as $nama => $data) {
        $rekapBulanan[$nama]['A']
            = $totalHariBulan
            - ($data['M'] + $data['I'] + $data['SK']);

        if ($rekapBulanan[$nama]['A'] < 0) {
            $rekapBulanan[$nama]['A'] = 0;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
  <head>
      <meta charset="UTF-8">
      <title>Rekap Kehadiran</title>
      <link rel="stylesheet" href="css/rekap_kehadiran.css">
  </head>
<body>

  <header>
    <div class="navbar-left">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
        <h2>Portal Admin</h2>
    </div>
    <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
  </header>

<!-- ================= SUB HEADER ================= -->
  <div class="sub-header">
      <div class="nav-icon-group">
          <a href="data_absensi.php">
              <img src="img/kembali.png" class="nav-icon" title="Kembali">
          </a>
          <a href="javascript:location.reload();">
              <img src="img/reset.png" class="nav-icon" title="Muat Ulang">
          </a>
      </div>

      <div class="title-group">
          <img src="img/pegawai.png" class="title-icon">
          <h3>Rekap Absensi</h3>
      </div>

      <div class="right-placeholder"></div>
  </div>

  <section class="filter">
    <form method="GET">
      <input type="hidden" name="view" id="view" value="<?= $view ?>">

      <div>
        <label>Nama Karyawan :</label>
        <select name="employee_name">
          <option value="">Semua Karyawan</option>
          <?php while ($p = mysqli_fetch_assoc($listPegawai)): ?>
            <option value="<?= $p['employee_name'] ?>">
              <?= $p['employee_name'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="periode">
        <button type="button" class="btn-periode" onclick="setPeriode('week')">Minggu</button>
        <button type="button" class="btn-periode" onclick="setPeriode('month')">Bulan</button>

        <input type="month" name="month" id="month" style="display:none">

        <button type="button" class="btn-periode" onclick="setPeriode('custom')">Custom</button>

        <input type="date" name="start" id="start" style="display:none">
        <input type="date" name="end" id="end" style="display:none">
      </div>

      <div class="apply">
        <button class="apply">Terapkan</button>
      </div>

    </form>

    <button class="download" onclick="window.print()">Unduh</button>
  </section>

  <?php if ($view == 'mingguan'): ?>
    <section class="table-box">
      <table>
        <thead>
          <tr>
            <th>Sekolah</th>
            <th>Nama</th>

            <?php foreach ($tanggalList as $t): ?>
              <th><?= date('d/m', strtotime($t)) ?></th>
            <?php endforeach; ?>

            <th>M</th>
            <th>I</th>
            <th>SK</th>
            <th>A</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($rekapData as $nama => $d): ?>
          <tr>
            <td><?= $d['sekolah'] ?></td>
            <td><?= $nama ?></td>

            <?php foreach ($tanggalList as $t): ?>
              <?php
                $status = isset($d['hari'][$t]) ? $d['hari'][$t] : 'alpa';

                if ($status == 'terlambat') {
                    $status = 'masuk';
                }

                $class  = '';

                if ($status == 'masuk') {
                    $class = 'm';
                } elseif ($status == 'izin') {
                    $class = 'i';
                } elseif ($status == 'alpa') {
                    $class = 'a';
                } elseif ($status == 'sakit') {
                    $class = 's';
                }
                ?>
              <td class="<?= $class ?>">
                <?= $status ? strtoupper(substr($status, 0, 1)) : '-' ?>
              </td>
            <?php endforeach; ?>

            <td><?= $d['M'] ?></td>
            <td><?= $d['I'] ?></td>
            <td><?= $d['SK'] ?></td>
            <td><?= $d['A'] ?></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
      </table>
    </section>
  <?php endif; ?>

  <?php if ($view == 'bulanan'): ?>
  <section class="table-box">
    <table>
      <thead>
        <tr>
          <th>Sekolah</th>
          <th>Nama</th>

          <?php foreach ($tanggalBulan as $t): ?>
              <th><?= date('d', strtotime($t)) ?></th>
          <?php endforeach; ?>

          <th>M</th>
          <th>I</th>
          <th>SK</th>
          <th>A</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($rekapBulanan as $nama => $d): ?>
        <tr>
          <td><?= $d['sekolah'] ?></td>
          <td><?= $nama ?></td>

          <?php foreach ($tanggalBulan as $t): ?>
            <td style="text-align:center">
              <?= isset($d['hari'][$t]) ? strtoupper(substr($d['hari'][$t], 0, 1)) : 'A' ?>
            </td>
          <?php endforeach; ?>

          <td><?= $d['M'] ?></td>
          <td><?= $d['I'] ?></td>
          <td><?= $d['SK'] ?></td>
          <td><?= $d['A'] ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
  <?php endif; ?>

  <script src="js/rekap_kehadiran.js"></script>
</body>
</html>