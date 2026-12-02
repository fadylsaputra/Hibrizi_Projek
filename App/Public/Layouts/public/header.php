<?php /* CSS bersama untuk grid produk (dipakai halaman kategori) */ ?>
<style>
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; margin: 0; background: #fafafa; color: #222; }
    h1.page-title { padding: 10px 40px 0; }
    .product-container {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        padding: 20px 40px;
    }
    .product-card {
        border: 1px solid #e5e5e5; border-radius: 12px; padding: 15px;
        background: white; transition: 0.3s;
    }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .product-card img { width: 100%; height: 180px; object-fit: contain; }
    .product-card h3 { font-size: 17px; margin-bottom: 5px; }
    .product-card h4 { color: #e63946; font-size: 18px; }
    .product-card .detail-link {
        display: block; text-align: center; text-decoration: none;
        padding: 10px; border-radius: 8px; background: #222; color: white;
    }
    @media (max-width: 992px) { .product-container { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 600px) {
        .product-container { grid-template-columns: repeat(2, 1fr); padding: 15px; gap: 12px; }
        h1.page-title { padding: 10px 15px 0; }
    }
</style>
