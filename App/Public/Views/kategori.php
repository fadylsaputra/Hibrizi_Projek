<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul) ?>  HibriziStore</title>
    <?php require_once 'App/Public/Layouts/public/header.php'; ?>
</head>
<body>

    <?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

    <h1 class="page-title">Katalog <?= htmlspecialchars($judul) ?></h1>

    <div class="product-container">

        <?php foreach ($products as $product): ?>

            <div class="product-card">

                <img
                    src="App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                    alt="<?= htmlspecialchars($product['nama_produk']) ?>"
                >

                <h3><?= htmlspecialchars($product['nama_produk']) ?></h3>
                <p><?= htmlspecialchars($product['merek']) ?></p>

                <h4>Rp <?= number_format($product['harga'], 0, ',', '.') ?></h4>

                <p>
                    RAM: <?= htmlspecialchars($product['ram']) ?>
                    |
                    Storage: <?= htmlspecialchars($product['memori_internal']) ?>
                </p>

                <p>Kondisi: <?= htmlspecialchars($product['kondisi']) ?></p>

                <a class="detail-link"
                   href="index.php?action=detail-produk&id=<?= (int) $product['id'] ?>">
                    Detail Produk
                </a>

            </div>

        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <p>Belum ada produk <?= htmlspecialchars($judul) ?>.</p>
        <?php endif; ?>

    </div>

    <?php require_once 'App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
