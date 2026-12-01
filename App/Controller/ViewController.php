<?php
require_once 'App/Config/DatabaseConfig.php';
require_once 'App/Models/ProductModel.php';
require_once 'App/Models/BannerModel.php';



class ViewController {

    public function beranda() {

        $database = new Database();
        $db = $database->getConnection();

        // Produk
        $productModel = new Product($db);
        $products = $productModel->getAllProducts();

        // Banner
        $bannerModel = new Banner($db);
        $banners = $bannerModel->getActiveBanners();

    require_once 'App/Public/Views/beranda.php';
    }

    public function login() {
        require_once 'App/Public/Views/login.php';
    }
    public function register() {
    require_once 'App/Public/Views/register.php';
}
}