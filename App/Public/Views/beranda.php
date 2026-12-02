
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog HP</title>

    <style>
    .product-container {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
    padding: 20px 40px;
    }

    .product-card {
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        padding: 15px;
        background: white;
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: contain;
    }

    .product-card h3 {
        font-size: 17px;
        margin-bottom: 5px;
    }

    .product-card h4 {
        color: #e63946;
        font-size: 18px;
    }

    .product-card .detail-link,
    .product-card button {
        display: block;
        text-align: center;
        text-decoration: none;
        box-sizing: border-box;
    }

    .product-card .detail-link {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        background: #222;
        color: white;
    }

    .product-card button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background: #222;
        color: white;
        cursor: pointer;
    }

    /* Tablet */
    @media (max-width: 992px) {
        .product-container {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    /* HP */
    @media (max-width: 600px) {
        .product-container {
            grid-template-columns: repeat(2, 1fr);
            padding: 15px;
            gap: 12px;
        }
    }

    .banner-container {
    padding: 20px 40px;
}

.banner-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #171923;
    color: white;
    min-height: 280px;
    border-radius: 15px;
    overflow: hidden;
    padding: 30px 40px;
    gap: 20px;
}

.banner-content {
    flex: 1;
}

.banner-label {
    color: #facc15;
    font-size: 13px;
    font-weight: bold;
}

.banner-content h2 {
    font-size: 30px;
    margin: 15px 0;
}

.banner-content p {
    color: #ddd;
    line-height: 1.6;
}

.banner-button {
    display: inline-block;
    background: white;
    color: #171923;
    padding: 12px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 10px;
}

.banner-image {
    flex: 1;
    height: 230px;
}

.banner-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

@media (max-width: 600px) {
    .banner-container {
        padding: 15px;
    }

    .banner-card {
        flex-direction: column;
        padding: 25px;
        text-align: center;
    }

    .banner-content h2 {
        font-size: 23px;
    }

    .banner-image {
        width: 100%;
        height: 180px;
    }
}
</style>

</head>
<body>

    <?php require_once 'App/Public/Layouts/public/navbar.php'; ?>
    <?php if (!empty($banners)): ?>
    <div class="banner-container">

        <?php foreach ($banners as $banner): ?>

            <div class="banner-card" style="margin-bottom: 20px;">

                <div class="banner-content">

                    <span class="banner-label">
                        <?= htmlspecialchars($banner['jenis']) ?>
                    </span>

                    <h2>
                        <?= htmlspecialchars($banner['judul']) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars($banner['deskripsi'] ?? '') ?>
                    </p>

                    <?php if (!empty($banner['link'])): ?>
                        <a href="<?= htmlspecialchars($banner['link']) ?>"
                           class="banner-button">
                            Lihat Produk
                        </a>
                    <?php endif; ?>

                </div>

                <div class="banner-image">
                    <img
                        src="App/Public/Uploads/Banner/<?= htmlspecialchars($banner['gambar']) ?>"
                        alt="<?= htmlspecialchars($banner['judul']) ?>"
                    >
                </div>

            </div>

        <?php endforeach; ?>

    </div>
    <?php endif; ?>


    <h1>Katalog HP</h1>

    <div class="product-container">

        <?php foreach ($products as $product): ?>

            <div class="product-card">

                <img
                    src="App/Public/Uploads/<?= htmlspecialchars($product['foto']) ?>"
                    alt="<?= htmlspecialchars($product['nama_produk']) ?>"
                >

                <h3><?= htmlspecialchars($product['nama_produk']) ?></h3>

                <p><?= htmlspecialchars($product['merek']) ?></p>

                <h4>
                    Rp <?= number_format($product['harga'], 0, ',', '.') ?>
                </h4>

                <p>
                    RAM: <?= htmlspecialchars($product['ram']) ?>
                    |
                    Storage: <?= htmlspecialchars($product['memori_internal']) ?>
                </p>

                <p>
                    Kondisi: <?= htmlspecialchars($product['kondisi']) ?>
                </p>

                <a class="detail-link"
                   href="index.php?action=detail-produk&id=<?= (int) $product['id'] ?>">
                    Detail Produk
                </a>

            </div>

        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <p>Belum ada produk.</p>
        <?php endif; ?>

    </div>

    <?php require_once 'App/Public/Layouts/public/footer.php'; ?>

</body>
</html>
