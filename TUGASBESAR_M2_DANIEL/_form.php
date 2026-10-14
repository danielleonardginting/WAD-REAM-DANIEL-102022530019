<?php
// Partial form: dipakai index.php (Create) dan edit.php (Update)
// Variabel: $v (data), $edit (bool)
$merkList  = ['Toyota', 'Honda', 'Mitsubishi', 'Daihatsu'];
$tipeList  = ['MPV', 'SUV', 'Hatchback', 'Sedan'];
$transList = ['Manual (MT)', 'Otomatis (AT)'];
?>
<form action="fungsi.php" method="POST" enctype="multipart/form-data">
    <?php if ($edit): ?>
        <input type="hidden" name="id" value="<?= $v['id'] ?>">
        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($v['gambar']) ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="unit">Nama Unit Kendaraan:</label>
        <input type="text" id="unit" name="unit" value="<?= htmlspecialchars($v['unit']) ?>" placeholder="Contoh: Avanza Veloz 1.5" required>
    </div>

    <div class="form-group">
        <label for="gambar">Gambar Mobil<?= $edit ? " (kosongkan jika tidak diganti)" : "" ?>:</label>
        <input type="file" id="gambar" name="gambar" accept="image/png, image/jpeg" <?= $edit ? "" : "required" ?>>
        <?php if ($edit): ?>
            <img src="image/<?= htmlspecialchars($v['gambar']) ?>" alt="Gambar saat ini" class="preview-img">
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="plat">Nomor Plat Kendaraan:</label>
        <input type="text" id="plat" name="plat" value="<?= htmlspecialchars($v['plat']) ?>" placeholder="Contoh: B 1234 XYZ" required>
    </div>

    <div class="form-group">
        <label for="merk">Merk Kendaraan:</label>
        <select id="merk" name="merk" required>
            <option value="">-- Pilih Merk --</option>
            <?php foreach ($merkList as $m): ?>
                <option value="<?= $m ?>" <?= $v['merk'] == $m ? "selected" : "" ?>><?= $m ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="tipe">Tipe Kendaraan:</label>
        <select id="tipe" name="tipe" required>
            <option value="">-- Pilih Tipe --</option>
            <?php foreach ($tipeList as $t): ?>
                <option value="<?= $t ?>" <?= $v['tipe'] == $t ? "selected" : "" ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="tahun">Tahun Pembuatan:</label>
        <input type="number" id="tahun" name="tahun" value="<?= htmlspecialchars($v['tahun']) ?>" placeholder="Contoh: 2023" min="1990" required>
    </div>

    <div class="form-group">
        <label for="transmisi">Tipe Transmisi:</label>
        <select id="transmisi" name="transmisi" required>
            <option value="">-- Pilih Transmisi --</option>
            <?php foreach ($transList as $t): ?>
                <option value="<?= $t ?>" <?= $v['transmisi'] == $t ? "selected" : "" ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="harga">Harga Sewa / Hari (Rp):</label>
        <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($v['harga']) ?>" placeholder="Contoh: 350000" min="0" required>
    </div>

    <div class="form-group">
        <label for="status">Status:</label>
        <select id="status" name="status" required>
            <option value="Tersedia" <?= $v['status'] == 'Tersedia' ? "selected" : "" ?>>Tersedia</option>
            <option value="Disewa"   <?= $v['status'] == 'Disewa'   ? "selected" : "" ?>>Disewa</option>
        </select>
    </div>

    <div class="form-group">
        <label for="catatan">Catatan / Spesifikasi Tambahan:</label>
        <textarea id="catatan" name="catatan" placeholder="Tuliskan warna, kondisi, atau deskripsi lainnya..." required><?= htmlspecialchars($v['catatan']) ?></textarea>
    </div>

    <div class="button-container">
        <?php if ($edit): ?>
            <button type="submit" name="update">Update Data Armada</button>
            <a href="daftar_armada.php" class="btn-batal">Batal</a>
        <?php else: ?>
            <button type="submit" name="create">Simpan Data Armada</button>
        <?php endif; ?>
    </div>
</form>
