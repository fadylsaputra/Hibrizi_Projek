<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['nama_produk']) ?> Hibrizida Store</title>
    <?php require_once 'App/Public/Layouts/public/header.php'; ?>
    <style>
        .detail-wrap {
            display: flex; gap: 40px; padding: 30px 40px; align-items: flex-start;
        }
        .detail-photo {
            flex: 1; background: white; border: 1px solid #e5e5e5;
            border-radius: 12px; padding: 20px;
        }
        .detail-photo img { width: 100%; max-height: 420px; object-fit: contain; }
        .detail-info { flex: 1; }
        .detail-info h1 { margin-top: 0; }
        .detail-price { color: #e63946; font-size: 28px; font-weight: bold; margin: 10px 0 20px; }
        .spec-table { border-collapse: collapse; width: 100%; background: white; }
        .spec-table th, .spec-table td {
            text-align: left; padding: 10px 12px; border-bottom: 1px solid #eee;
        }
        .spec-table th { width: 40%; color: #666; font-weight: normal; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 13px; }
        .badge-ok { background: #dcfce7; color: #166534; }
        .badge-out { background: #fee2e2; color: #991b1b; }
        .back-link { display: inline-block; margin-top: 20px; color: #333; }
        @media (max-width: 768px) {
            .detail-wrap { flex-direction: column; padding: 20px 15px; gap: 20px; }
            .detail-photo, .detail-info { width: 100%; }
        }
    </style>
</head>
<body>

    <?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

    <div class="detail-wrap">

        <div class="detail-photo">
            <img
                src="App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                alt="<?= htmlspecialchars($product['nama_produk']) ?>"
            >
        </div>

        <div class="detail-info">

            <h1><?= htmlspecialchars($product['nama_produk']) ?></h1>

            <div class="detail-price">
                Rp <?= number_format($product['harga'], 0, ',', '.') ?>
            </div>

            <?php if ((int) $product['stok'] > 0): ?>
                <span class="badge badge-ok">Stok tersedia: <?= (int) $product['stok'] ?></span>
            <?php else: ?>
                <span class="badge badge-out">Stok habis</span>
            <?php endif; ?>

            <h3>Spesifikasi</h3>

            <table class="spec-table">
                <tr><th>Merek</th><td><?= htmlspecialchars($product['merek']) ?></td></tr>
                <tr><th>Kondisi</th><td><?= htmlspecialchars($product['kondisi']) ?></td></tr>
                <tr><th>Warna</th><td><?= htmlspecialchars($product['warna'] ?: '-') ?></td></tr>
                <tr><th>RAM</th><td><?= htmlspecialchars($product['ram']) ?></td></tr>
                <tr><th>Memori Internal</th><td><?= htmlspecialchars($product['memori_internal']) ?></td></tr>
            </table>

            <?php if (!empty($product['deskripsi'])): ?>
                <h3>Deskripsi</h3>
                <p><?= nl2br(htmlspecialchars($product['deskripsi'])) ?></p>
            <?php endif; ?>

            <a class="back-link" href="index.php?action=beranda">&larr; Kembali ke katalog</a>

        </div>

    </div>

    <?php require_once 'App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
