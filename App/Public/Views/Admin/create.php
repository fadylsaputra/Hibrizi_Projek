
<?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

<h2>Tambah Produk Baru</h2>

<form action="index.php?action=store-product"
      method="POST"
      enctype="multipart/form-data">

    <label>Nama Produk</label><br>
    <input type="text" name="nama_produk" required>
    <br><br>

    <label>Merek</label><br>
    <input type="text" name="merek" required>
    <br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" min="0" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" min="1" value="1" required>
    <br><br>

    <label>Kondisi</label><br>
    <select name="kondisi" required>
        <option value="Baru">Baru</option>
        <option value="Bekas">Bekas</option>
    </select>
    <br><br>

    <label>Warna</label><br>
    <input type="text" name="warna">
    <br><br>

    <label>RAM</label><br>
    <select name="ram" required>
        <option value="2GB">2GB</option>
        <option value="3GB">3GB</option>
        <option value="4GB">4GB</option>
        <option value="6GB">6GB</option>
        <option value="8GB">8GB</option>
        <option value="12GB">12GB</option>
        <option value="16GB">16GB</option>
        <option value="18GB">18GB</option>
        <option value="24GB">24GB</option>
    </select>
    <br><br>

    <label>Memori Internal</label><br>
    <select name="memori_internal" required>
        <option value="16GB">16GB</option>
        <option value="32GB">32GB</option>
        <option value="64GB">64GB</option>
        <option value="128GB">128GB</option>
        <option value="256GB">256GB</option>
        <option value="512GB">512GB</option>
        <option value="1TB">1TB</option>
        <option value="2TB">2TB</option>
    </select>
    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"></textarea>
    <br><br>

    <label>Foto Produk</label><br>
    <input type="file" name="foto" accept="image/*" required>
    <br><br>

    <button type="submit">Simpan Produk</button>

    <a href="index.php?action=products-admin">Batal</a>

</form>
