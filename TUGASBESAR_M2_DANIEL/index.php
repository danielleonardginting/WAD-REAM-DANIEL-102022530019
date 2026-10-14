<?php
include 'koneksi.php';

$v = ['unit' => '', 'plat' => '', 'merk' => '', 'tipe' => '', 'tahun' => '', 'transmisi' => '', 'harga' => '', 'status' => 'Tersedia', 'catatan' => ''];
$edit = false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Armada - Rental Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Pendataan Armada Kendaraan</h2>
        <p style="text-align: center; margin-bottom: 20px;">Modul A: Input Master Unit Kendaraan Rental</p>

        <div style="text-align: center; margin-bottom: 20px;">
            <a href="daftar_armada.php" style="color: #007bff; font-weight: bold; text-decoration: none;">Lihat Katalog Armada Kendaraan ➡</a>
        </div>

        <?php include '_form.php'; ?>
    </div>
</body>
</html>
