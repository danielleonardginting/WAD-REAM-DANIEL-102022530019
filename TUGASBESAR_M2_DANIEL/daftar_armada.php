<?php
include 'koneksi.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$keyword = mysqli_real_escape_string($conn, $search);

$query = "SELECT * FROM armada WHERE unit LIKE '%$keyword%' ORDER BY id ASC";
$result = mysqli_query($conn, $query);

$armada = [];
while ($row = mysqli_fetch_assoc($result)) {
    $armada[] = $row;
}

$pesan = [
    'tambah' => ['sukses', 'Data armada berhasil ditambahkan.'],
    'update' => ['sukses', 'Data armada berhasil diperbarui.'],
    'hapus'  => ['sukses', 'Data armada berhasil dihapus.'],
    'gagal'  => ['error',  'Operasi gagal atau data tidak ditemukan.'],
][$_GET['pesan'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Armada - Rental Mobil</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .nav-back { display: inline-block; margin-bottom: 20px; color: #28a745; text-decoration: none; font-weight: bold; }
        .nav-back:hover { text-decoration: underline; }
        .badge-tersedia { background-color: #d4edda; color: #155724; padding: 6px 12px; border-radius: 4px; font-weight: bold; display: inline-block; }
        .badge-disewa   { background-color: #f8d7da; color: #721c24; padding: 6px 12px; border-radius: 4px; font-weight: bold; display: inline-block; }
        .img-mobil { max-width: 150px; height: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1100px;">
        <a href="index.php" class="nav-back">⬅ Kembali ke Form Pendataan</a>

        <h2>Daftar Armada Kendaraan</h2>

        <?php if ($pesan): ?>
            <div class="alert alert-<?= $pesan[0] ?>"><?= $pesan[1] ?></div>
        <?php endif; ?>

        <form action="daftar_armada.php" method="GET">
            <input type="text" name="search" placeholder="Cari nama unit kendaraan..." value="<?= htmlspecialchars($search) ?>">
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="4%">No</th>
                        <th width="16%">Gambar</th>
                        <th width="16%">Nama Mobil</th>
                        <th width="11%">Plat</th>
                        <th width="9%">Tipe</th>
                        <th width="11%">Transmisi</th>
                        <th width="11%">Harga / Hari</th>
                        <th width="10%">Status</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($armada) == 0): ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">Belum ada data armada.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($armada as $i => $mobil): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><img src="image/<?= htmlspecialchars($mobil['gambar']) ?>" alt="<?= htmlspecialchars($mobil['unit']) ?>" class="img-mobil"></td>
                            <td><?= htmlspecialchars($mobil['unit']) ?><br><small><?= htmlspecialchars($mobil['merk']) ?> • <?= htmlspecialchars($mobil['tahun']) ?></small></td>
                            <td><?= htmlspecialchars($mobil['plat']) ?></td>
                            <td><?= htmlspecialchars($mobil['tipe']) ?></td>
                            <td><?= htmlspecialchars($mobil['transmisi']) ?></td>
                            <td>Rp <?= number_format($mobil['harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge-<?= strtolower($mobil['status']) ?>"><?= htmlspecialchars($mobil['status']) ?></span>
                            </td>
                            <td>
                                <div class="aksi">
                                    <a href="edit.php?id=<?= $mobil['id'] ?>" class="btn-edit">Edit</a>
                                    <a href="hapus.php?id=<?= $mobil['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
