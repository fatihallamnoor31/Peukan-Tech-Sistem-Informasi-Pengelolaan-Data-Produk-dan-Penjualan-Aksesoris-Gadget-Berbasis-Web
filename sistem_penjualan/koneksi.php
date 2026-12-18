<?php
session_start();

// Defaults work for XAMPP/Laragon. On a PHP host, set DB_HOST, DB_USER,
// DB_PASS and DB_NAME as environment variables, or edit the defaults below.
$host = getenv('DB_HOST') ?: "localhost";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";
$db   = getenv('DB_NAME') ?: "db_penjualan";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>
