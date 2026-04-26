<?php

$conn = mysqli_connect("localhost", "root", "", "miniprojek");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
