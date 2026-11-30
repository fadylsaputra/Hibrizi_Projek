<?php
require_once 'App/Config/DatabaseConfig.php';
require_once 'App/Models/ProductModel.php';



class ViewController {

    public function beranda() {
        require_once 'App/Public/Views/beranda.php';
    }

    public function login() {
        require_once 'App/Public/Views/login.php';
    }
    public function register() {
    require_once 'App/Public/Views/register.php';
}
}