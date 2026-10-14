<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM armada WHERE armada.id = $id";

$result = mysqli_query($conn, $query);
$v = mysqli_fetch_assoc($result);

if (!$v) {
    header("Location: daftar_armada.php?pesan=gagal");
    exit;
}

$edit = true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Armada - Rental Mobil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Data Armada</h2>
        <?php include '_form.php'; ?>
    </div>
</body>
</html>
