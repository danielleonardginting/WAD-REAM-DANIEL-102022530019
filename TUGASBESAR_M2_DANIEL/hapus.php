<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // ambil nama file gambar sebelum data dihapus
    $result = mysqli_query($conn, "SELECT gambar FROM armada WHERE id=$id");
    $row = mysqli_fetch_assoc($result);

    $delete_query = "DELETE FROM armada WHERE id=$id";
    mysqli_query($conn, $delete_query);

    if (mysqli_affected_rows($conn) > 0) {
        if ($row && file_exists('image/' . $row['gambar'])) {
            unlink('image/' . $row['gambar']);
        }
        header("Location: daftar_armada.php?pesan=hapus");
    } else {
        header("Location: daftar_armada.php?pesan=gagal");
        exit;
    }
}

mysqli_close($conn);
?>
