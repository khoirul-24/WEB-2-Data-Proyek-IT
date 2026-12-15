<?php
// Pengaturan koneksi database lokal (Laragon / XAMPP)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_transaksi_228";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek jika koneksi gagal
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>