<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Admin</title>
    <link rel="stylesheet" href="css/input_admin.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="navbar-left">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin">
            <h2>Portal Admin</h2>
        </div>
        <button class="logout" onclick="window.location.href='awalan.php'">KELUAR</button>
    </header>

    <main>
        <div class="sub-header">
            <div class="nav-icon-group">
                <a href="portal_admin.php">
                    <img src="img/kembali.png" class="nav-icon" title="Kembali">
                </a>
                <a href="javascript:location.reload();">
                    <img src="img/reset.png" class="nav-icon" title="Muat Ulang Halaman">
                </a>
            </div>

            <div class="title-group">
                <img src="img/admin-.png" class="title-icon">
                <h3>Input Data Admin</h3>
            </div>

            <div class="empty"></div>
        </div>

        <!-- FORM -->
        <div class="form-container">
            <form action="save_admin.php" method="POST">

                <div class="row">
                    <label>Nama Admin</label>
                    <input type="text" name="nama_admin" required>
                </div>

                <div class="row">
                    <label>Username</label>
                    <input type="text" name="username" required> 
                </div>

                <div class="row">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="row">
                    <label>Keterangan</label>
                    <div class="radio-group">
                        <label><input type="radio" name="keterangan" value="Aktif"> Aktif </label>
                        <label><input type="radio" name="keterangan" value="Tidak Aktif"> Tidak Aktif</label>
                    </div>
                </div>

                <div class="btn-wrapper">
                    <button type="submit" class="submit-btn">Simpan</button>
                </div>

            </form>
        </div>  

        <script src="js/input_admin.js"></script>

        <!-- SWEETALERT NOTIFIKASI -->
        <?php if (isset($_GET['status'])): ?>
        <script>
        <?php if ($_GET['status'] === 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'Data admin berhasil disimpan',
            width: 340,
            showConfirmButton: false,
            timer: 1900,
            backdrop: false
        });
        <?php elseif ($_GET['status'] === 'error'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Data admin gagal disimpan',
            width: 340,
            showConfirmButton: true,
            backdrop: false
        });
        <?php endif; ?>
        </script>
        <?php endif; ?>

    </main>      
</body>
</html>
