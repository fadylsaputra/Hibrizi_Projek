
<?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

<h2>Edit Produk</h2>

<form action="index.php?action=update-product&id=<?= (int) $product['id'] ?>"
      method="POST"
      enctype="multipart/form-data">

    <label>Nama Produk</label><br>

<!--value berfungsi untuk menampilkan nama produk yang akan diedit-->
    <input type="text" name="nama_produk"
           value="<?= htmlspecialchars($product['nama_produk']) ?>" required>
    <br><br>

    <label>Merek</label><br>
    <input type="text" name="merek"
           value="<?= htmlspecialchars($product['merek']) ?>" required>
    <br><br>

    <label>Harga</label><br>
    <input type="number" name="harga"
           value="<?= htmlspecialchars($product['harga']) ?>" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok"
           value="<?= htmlspecialchars($product['stok']) ?>" required>
    <br><br>

    <label>Kondisi</label><br>
    <select name="kondisi" required>
        <option value="Baru" <?= $product['kondisi'] === 'Baru' ? 'selected' : '' ?>>Baru</option>
        <option value="Bekas" <?= $product['kondisi'] === 'Bekas' ? 'selected' : '' ?>>Bekas</option>
    </select>
    <br><br>

    <label>Warna</label><br>
    <input type="text" name="warna"
           value="<?= htmlspecialchars($product['warna'] ?? '') ?>">
    <br><br>

    <label>RAM</label><br>
    <select name="ram" required>
        <?php foreach (['2GB','3GB','4GB','6GB','8GB','12GB','16GB','18GB','24GB'] as $ram): ?>
            <option value="<?= $ram ?>" <?= $product['ram'] === $ram ? 'selected' : '' ?>>
                <?= $ram ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Memori Internal</label><br>
    <select name="memori_internal" required>
        <?php foreach (['16GB','32GB','64GB','128GB','256GB','512GB','1TB','2TB'] as $memori): ?>
            <option value="<?= $memori ?>" <?= $product['memori_internal'] === $memori ? 'selected' : '' ?>>
                <?= $memori ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"><?= htmlspecialchars($product['deskripsi'] ?? '') ?></textarea>
    <br><br>

    <label>Foto Saat Ini</label><br>
    
    <!--berfungsi untuk menampilkan foto produk saat ini-->
    <img src="App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
         width="120" alt="Foto produk">
    <br><br>

    <label>Ganti Foto (Opsional)</label><br>
    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
    <br><br>

    <button type="submit">Simpan Perubahan</button>

    <a href="index.php?action=products-admin">Batal</a>

</form>
