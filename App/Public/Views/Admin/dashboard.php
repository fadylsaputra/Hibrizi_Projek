<?php require_once 'App/Public/Layouts/public/navbar.php'; ?>

<style>
    .dash { padding: 25px 40px; font-family: Arial, sans-serif; }
    .dash-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin: 20px 0 30px;
    }
    .dash-card {
        border: 1px solid #e5e5e5; border-radius: 12px; padding: 20px; background: white;
    }
    .dash-card span { color: #777; font-size: 14px; }
    .dash-card strong { display: block; font-size: 30px; margin-top: 8px; }
    .dash-card.warn strong { color: #dc2626; }
    .dash-links { display: flex; gap: 12px; flex-wrap: wrap; }
    .dash-links a {
        padding: 12px 18px; background: #222; color: white;
        border-radius: 8px; text-decoration: none;
    }
    @media (max-width: 992px) { .dash-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) { .dash { padding: 15px; } }
</style>

<div class="dash">

    <h2>Dashboard Admin</h2>
    <p>Ringkasan toko Hibrizi.</p>

    <div class="dash-grid">

        <div class="dash-card">
            <span>Total Produk</span>
            <strong><?= (int) $productStats['total'] ?></strong>
        </div>

        <div class="dash-card">
            <span>Total Stok</span>
            <strong><?= (int) $productStats['total_stok'] ?></strong>
        </div>

        <div class="dash-card warn">
            <span>Stok Menipis (&le; 2)</span>
            <strong><?= (int) $productStats['stok_menipis'] ?></strong>
        </div>

        <div class="dash-card">
            <span>Banner Aktif</span>
            <strong><?= (int) $bannerStats['aktif'] ?> / <?= (int) $bannerStats['total'] ?></strong>
        </div>

    </div>

    <div class="dash-links">
        <a href="index.php?action=products-admin">Kelola Produk</a>
        <a href="index.php?action=banners">Kelola Banner</a>
        <a href="index.php?action=create-product">+ Tambah Produk</a>
        <a href="index.php?action=create-banner">+ Tambah Banner</a>
    </div>

</div>
