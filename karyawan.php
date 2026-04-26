<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Absensi Karyawan</title>
    <link rel="stylesheet" href="css/karyawan.css">
</head>

<body>

    <header>
        <div class="header-left">
            <img src="karyawan.jpg" alt="user" class="avatar">
            <h3>Portal Karyawan</h3>
        </div>
        <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
    </header>

    <main>
        <h2>Input Absensi</h2>

        <div class="form-container">
            <form action="inputdbK.php" method="post">

                <label>ID</label>
                <input type="number" name="id" placeholder="Dibuat Otomatis" readonly
                    value="<?= isset($_POST['rowID']) ? $_POST['rowID'] : '' ?>">

                <label>Nama Karyawan</label>
                <input type="text" name="employee_name" placeholder="Masukkan nama karyawan" required>

                <label>Status Pegawai</label>
                <div>
                    <label><input type="radio" name="pegawai" value="Karyawan" checked> Karyawan</label>
                    <label><input type="radio" name="pegawai" value="Magang"> Magang</label>
                </div>

                <label>Waktu</label>
                <input type="time" name="time" required>

                <label>Tanggal</label>
                <input type="date" name="date" required>

                <label>Status</label>
                <div>
                    <label><input type="radio" name="status" value="Masuk" checked> Masuk</label>
                </div>

                <button type="submit" value="kirim" class="btn">Simpan</button>
            </form>
        </div>
    </main>

    <!-- Pop-up notifikasi sukses -->
    <div id="successModal" class="modal-overlay">
        <div class="modal-content">
            <div class="success-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <h3>Absensi Berhasil!</h3>
            <button class="btn-kembali" onclick="window.location.href='riwayatK.php'">Kembali</button>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success') === 'true') {
                document.getElementById('successModal').style.display = 'flex';
            }
        });
    </script>

</body>

</html>