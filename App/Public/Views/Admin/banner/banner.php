
<h2>Manajemen Banner</h2>

<a href="index.php?action=create-banner">
    + Tambah Banner
</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Urutan</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($banners as $index => $banner): ?>
            <tr>
                <td><?= $index + 1 ?></td>

                <td>
                    <img
                        src="App/Public/Uploads/Banner/<?= htmlspecialchars($banner['gambar']) ?>"
                        width="100"
                    >
                </td>

                <td>
                    <?= htmlspecialchars($banner['judul']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($banner['jenis']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($banner['status']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($banner['urutan']) ?>
                </td>

                <td>
                    <a href="index.php?action=edit-banner&id=<?= $banner['id'] ?>">
                        Edit
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
