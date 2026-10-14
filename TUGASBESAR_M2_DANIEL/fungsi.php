<?php
include 'koneksi.php';

// ================= CREATE =================
if (isset($_POST['create'])) {
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $plat = mysqli_real_escape_string($conn, strtoupper($_POST['plat']));
    $merk = $_POST['merk'];
    $tipe = $_POST['tipe'];
    $tahun = $_POST['tahun'];
    $transmisi = $_POST['transmisi'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    // cek apakah nomor plat sudah terdaftar
    $cek = mysqli_query($conn, "SELECT id FROM armada WHERE plat = '$plat'");
    if (mysqli_num_rows($cek) > 0) {
        echo "
        <script>
            alert('Nomor plat sudah terdaftar');
            window.location='index.php';
        </script>";
        exit;
    }

    // upload gambar ke folder image/
    $gambar = uniqid('mobil_') . '.' . strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
    move_uploaded_file($_FILES['gambar']['tmp_name'], 'image/' . $gambar);

    $query = "INSERT INTO armada (unit, gambar, plat, merk, tipe, tahun, transmisi, harga, status, catatan)
              VALUES ('$unit', '$gambar', '$plat', '$merk', '$tipe', '$tahun', '$transmisi', '$harga', '$status', '$catatan')";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: daftar_armada.php?pesan=tambah");
    } else {
        unlink('image/' . $gambar);
        echo "
        <script>
            alert('Gagal menambahkan data armada');
            window.location='index.php';
        </script>";
        exit;
    }
}

// ================= UPDATE =================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $unit = mysqli_real_escape_string($conn, $_POST['unit']);
    $plat = mysqli_real_escape_string($conn, strtoupper($_POST['plat']));
    $merk = $_POST['merk'];
    $tipe = $_POST['tipe'];
    $tahun = $_POST['tahun'];
    $transmisi = $_POST['transmisi'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $gambar = $_POST['gambar_lama'];

    // cek apakah nomor plat sudah dipakai mobil lain
    $cek = mysqli_query($conn, "SELECT id FROM armada WHERE plat = '$plat' AND id != $id");
    if (mysqli_num_rows($cek) > 0) {
        echo "
        <script>
            alert('Nomor plat sudah terdaftar');
            window.location='edit.php?id=$id';
        </script>";
        exit;
    }

    // jika upload gambar baru, gambar lama diganti
    if ($_FILES['gambar']['error'] == 0) {
        $gambar = uniqid('mobil_') . '.' . strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'image/' . $gambar);
    }

    $query = "UPDATE armada SET unit='$unit',
                                gambar='$gambar',
                                plat='$plat',
                                merk='$merk',
                                tipe='$tipe',
                                tahun='$tahun',
                                transmisi='$transmisi',
                                harga='$harga',
                                status='$status',
                                catatan='$catatan'
              WHERE id=$id";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        if ($gambar != $_POST['gambar_lama']) {
            unlink('image/' . $_POST['gambar_lama']);
        }
        header("Location: daftar_armada.php?pesan=update");
        exit;
    } else {
        echo "
        <script>
            alert('Gagal memperbarui data armada');
            window.location='daftar_armada.php';
        </script>";
    }
}
?>
