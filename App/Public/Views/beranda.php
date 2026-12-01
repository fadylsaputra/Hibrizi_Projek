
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
        width: 100%;
        height: 280px;
        overflow: hidden;
        border-radius: 15px;
        position: relative;
    }

    .banner-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
</style>

</head>
<body>

    <?php require_once 'App/Public/Layouts/public/navbar.php'; ?>
    <div class="banner-container">

    <?php foreach ($banners as $banner): ?>

            <div class="banner-card">
                    
                <img
                    src="App/Public/Uploads/banner/<?= htmlspecialchars($banner['gambar']) ?>"
                    alt="<?= htmlspecialchars($banner['judul']) ?>"
                >

                <h2><?= htmlspecialchars($banner['judul']) ?></h2>

                <p><?= htmlspecialchars($banner['deskripsi'] ?? '') ?></p>

            </div>

        <?php endforeach; ?>

    </div>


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

                <button type="button">Detail Produk</button>

            </div>

        <?php endforeach; ?>

    </div>

</body>
</html>
