<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Data</title>
    <link rel="stylesheet" href="css/riwayat.css">
    <style>
        body {
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .success-box {
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: pop 0.4s ease;
        }

        .success-box h2 {
            color: #27ae60;
            margin-bottom: 15px;
        }

        .success-box p {
            color: #333;
        }

        @keyframes pop {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>
    <?php
    $conn = mysqli_connect("localhost", "root", "", "miniprojek");
    if (!$conn) {
        die("Koneksi gagal.");
    }

    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id = intval($_GET['id']);
        mysqli_query($conn, "DELETE FROM inputabsen WHERE id=$id");
        mysqli_query($conn, "SET @num := 0");
        mysqli_query($conn, "UPDATE inputabsen SET id = @num := (@num + 1)");
        mysqli_query($conn, "ALTER TABLE inputabsen AUTO_INCREMENT = 1");

        echo "
        <div class='success-box'>
            <h2>✅ Data Berhasil Dihapus</h2>
            <p>Anda akan diarahkan kembali ke halaman riwayat...</p>
        </div>
        <script>
            setTimeout(() => { window.location.href='riwayat.php'; }, 2000);
        </script>";
    } else {
        echo "
        <div class='success-box' style='border-left:5px solid red;'>
            <h2>❌ Gagal Menghapus Data</h2>
            <p>ID tidak valid atau tidak ditemukan.</p>
            <script>setTimeout(()=>{window.location.href='riwayat.php';},2000);</script>
        </div>";
    }
    mysqli_close($conn);
    ?>
</body>

</html>