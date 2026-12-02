<?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

<?php
// Mengubah DATETIME MySQL menjadi format input datetime-local
$toLocal = function ($value) {
    return $value ? date('Y-m-d\TH:i', strtotime($value)) : '';
};
?>

<h2>Edit Banner</h2>

<form action="index.php?action=update-banner&id=<?= (int) $banner['id'] ?>"
      method="POST" enctype="multipart/form-data">

    <label>Judul Banner</label><br>
    <input type="text" name="judul" value="<?= htmlspecialchars($banner['judul']) ?>" required>

    <br><br>

    <label>Jenis Banner</label><br>
    <select name="jenis" required>
        <?php foreach (['Promosi Produk', 'Promo Toko', 'Pengumuman Event', 'Iklan Beranda'] as $jenis): ?>
            <option value="<?= $jenis ?>" <?= $banner['jenis'] === $jenis ? 'selected' : '' ?>>
                <?= $jenis ?>
            </option>
        <?php endforeach; ?>
    </select>

    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"><?= htmlspecialchars($banner['deskripsi'] ?? '') ?></textarea>

    <br><br>

    <label>Gambar Saat Ini</label><br>
    <img src="App/Public/Uploads/Banner/<?= htmlspecialchars($banner['gambar']) ?>"
         width="200" alt="Gambar banner">

    <br><br>

    <label>Ganti Gambar (Opsional)</label><br>
    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">

    <br><br>

    <label>Link Tujuan</label><br>
    <input type="text" name="link" value="<?= htmlspecialchars($banner['link'] ?? '') ?>">

    <br><br>

    <label>Status</label><br>
    <select name="status" required>
        <option value="Aktif" <?= $banner['status'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="Nonaktif" <?= $banner['status'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
    </select>

    <br><br>

    <label>Urutan</label><br>
    <input type="number" name="urutan" min="0" value="<?= (int) $banner['urutan'] ?>">

    <br><br>

    <label>Mulai Tampil</label><br>
    <input type="datetime-local" name="mulai_tampil"
           value="<?= htmlspecialchars($toLocal($banner['mulai_tampil'])) ?>">

    <br><br>

    <label>Selesai Tampil</label><br>
    <input type="datetime-local" name="selesai_tampil"
           value="<?= htmlspecialchars($toLocal($banner['selesai_tampil'])) ?>">

    <br><br>

    <button type="submit">Simpan Perubahan</button>

    <a href="index.php?action=banners">Batal</a>

</form>
