<?php
include "database/koneksi.php";

// Validasi ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: data_absensi.php");
    exit;
}

// Ambil nama file gambar
$stmt = $conn->prepare("SELECT image FROM inputabsen WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

// Hapus file gambar jika ada
if (!empty($data['image'])) {
    $filePath = __DIR__ . "/uploads/" . $data['image'];
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

// Hapus data absensi
$stmt = $conn->prepare("DELETE FROM inputabsen WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Redirect dengan status
header("Location: data_absensi.php?status=deleted");
exit;
