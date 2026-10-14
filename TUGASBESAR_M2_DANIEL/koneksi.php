<?php
$host = "127.0.0.1";
$username = "root";
$password = "";            // isi jika MySQL pakai password
$db = "rental_mobil";
$port = 3306;

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $username, $password, $db, $port);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
