<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/login.css">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <div class="wrapper">

        <div class="card">

            <!-- LEFT SIDE (LOGO) -->
            <div class="left">
                <img src="img/B3.png" class="logo" alt="Logo B3">
            </div>

            <!-- RIGHT SIDE (FORM) -->
            <div class="right">
                <h2>Admin Login</h2>

                <form action="database/auth.php" method="POST" class="login-form">
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required>
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required autocomplete="off">
                    </div>

                    <button type="submit" class="btn-login">Login</button>
                </form>
            </div>

        </div>

    </div>

    <script src="js/login.js"></script>

    <!-- SWEETALERT LOGIN -->
    <?php if (isset($_GET['status'])): ?>
    <script>
    <?php
    $status = $_GET['status'];
    if ($status === 'empty') :
    ?>
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Username dan Password harus diisi',
            confirmButtonColor: '#3085d6'
        });
    <?php elseif ($status === 'notfound') : ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Username tidak ditemukan',
            confirmButtonColor: '#3085d6'
        });
    <?php elseif ($status === 'wrongpass') : ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: 'Password salah',
            confirmButtonColor: '#3085d6'
        });
    <?php elseif ($status === 'inactive') : ?>
        Swal.fire({
            icon: 'warning',
            title: 'Akun Tidak Aktif!',
            text: 'Hubungi administrator untuk mengaktifkan akun',
            confirmButtonColor: '#3085d6'
        });
    <?php elseif ($status === 'success') : ?>
        Swal.fire({
            icon: 'success',
            title: 'Login Berhasil!',
            text: 'Selamat datang!',
            showConfirmButton: false,
            timer: 1500,
            willClose: () => {
                window.location.href = 'dashboard.php';
            }
        });
    <?php endif; ?>
    </script>
    <?php endif; ?>

</body>

</html>
