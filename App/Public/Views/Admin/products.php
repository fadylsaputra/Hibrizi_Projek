
<?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

<h2>Manajemen Produk</h2>

<p>Daftar semua produk yang tersedia di toko.</p>

<a href="index.php?action=create-product">+ Tambah Produk</a>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Merek</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($products)): ?>

            <?php $no = 1; ?>

            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <img
                            src="App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                            width="70"
                            alt="Foto produk"
                        >
                    </td>

                    <td><?= htmlspecialchars($product['nama_produk']) ?></td>

                    <td><?= htmlspecialchars($product['merek']) ?></td>

                    <td>
                        Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                    </td>

                    <td><?= htmlspecialchars($product['stok']) ?></td>

                    <td><?= htmlspecialchars($product['kondisi']) ?></td>

                    <td>
                        <a href="index.php?action=edit-product&id=<?= (int) $product['id'] ?>">
                            Edit
                        </a>

                        |

                        <form action="index.php?action=delete-product&id=<?= (int) $product['id'] ?>"
      method="POST" style="display:inline"
      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

    <button type="submit">Hapus</button>

</form>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">Belum ada produk.</td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>
