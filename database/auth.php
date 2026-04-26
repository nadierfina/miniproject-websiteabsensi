<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../login.php");
    exit;
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if ($username === "" || $password === "") {
    header("Location: ../login.php?status=empty");
    exit;
}

// Ambil admin berdasarkan username
$sql = "SELECT * FROM users WHERE username=? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: ../login.php?status=notfound");
    exit;
}

$row = $result->fetch_assoc();
$validPassword = false;

// Cek password
if (password_verify($password, $row['password'])) {
    $validPassword = true;
} elseif ($row['password'] === md5($password)) {
    // Upgrade password lama MD5 ke hash
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $upd = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $upd->bind_param("si", $newHash, $row['id']);
    $upd->execute();
    $validPassword = true;
}

if (!$validPassword) {
    header("Location: ../login.php?status=wrongpass");
    exit;
}

// Cek status admin
if ($row['keterangan'] !== 'Aktif') {
    header("Location: ../login.php?status=inactive");
    exit;
}

// Login sukses
session_regenerate_id(true);
$_SESSION['login'] = true;
$_SESSION['id']    = $row['id'];
$_SESSION['user']  = $row['username'];
$_SESSION['nama']  = $row['nama_admin'];

header("Location: ../login.php?status=success");
exit;
