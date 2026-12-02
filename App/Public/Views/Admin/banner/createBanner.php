<?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

<h2>Tambah Banner</h2>

<form action="index.php?action=store-banner" method="POST" enctype="multipart/form-data">

    <label>Judul Banner</label><br>
    <input type="text" name="judul" required>

    <br><br>

    <label>Jenis Banner</label><br>
    <select name="jenis" required>
        <option value="">Pilih Jenis</option>
        <option value="Promosi Produk">Promosi Produk</option>
        <option value="Promo Toko">Promo Toko</option>
        <option value="Pengumuman Event">Pengumuman Event</option>
        <option value="Iklan Beranda">Iklan Beranda</option>
    </select>

    <br><br>

    <label>Deskripsi</label><br>
    <textarea name="deskripsi"></textarea>

    <br><br>

    <label>Gambar Banner</label><br>
    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" required>

    <br><br>

    <label>Link Tujuan</label><br>
    <input type="text" name="link">

    <br><br>

    <label>Status</label><br>
    <select name="status" required>
        <option value="Aktif">Aktif</option>
        <option value="Nonaktif">Nonaktif</option>
    </select>

    <br><br>

    <label>Urutan</label><br>
    <input type="number" name="urutan" value="0" min="0">

    <br><br>

    <label>Mulai Tampil</label><br>
    <input type="datetime-local" name="mulai_tampil">

    <br><br>

    <label>Selesai Tampil</label><br>
    <input type="datetime-local" name="selesai_tampil">

    <br><br>

    <button type="submit">Simpan Banner</button>

</form>
