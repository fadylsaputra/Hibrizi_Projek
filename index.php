<?php 
session_start();

require_once 'App/Controller/ViewController.php';
require_once 'App/Controller/AuthController.php';

$viewController = new ViewController();
$authController = new AuthController();

$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {

    case 'beranda':
        
       $viewController->beranda();
        break;

    case 'login':
        if ($method === 'GET') {
            $viewController->login();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
        break;

    case 'logout':

        if ($method === 'GET') {

            // Menghapus data pengguna dari session
            unset($_SESSION['user']);

            // Mengarahkan pengguna ke halaman login
            header('Location: index.php?action=login');
            exit;

        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }

    break;
    case 'authenticate':
        if ($method === 'POST') {

            $result = $authController->login();


            // Jika login berhasil, simpan data user ke session
            if ($result['success']) {
            $_SESSION['user'] = $result['user'];
        }

            header('Content-Type: application/json');

            echo json_encode($result);

        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
    break;

    

    case 'register':

        
        if ($method === 'GET') {
            $viewController->register();
        } else {
            http_response_code(405);
            echo "Method Not Allowed";
        }
    break;

    case 'store-register':

        if ($method === 'POST') {

            // 1. Mengambil token dari form dan session
            $submittedToken = $_POST['register_token'] ?? '';
            $sessionToken = $_SESSION['register_token'] ?? '';

        // 2. Memeriksa kecocokan token
        if (
            !is_string($submittedToken) ||
            !is_string($sessionToken) ||
            $submittedToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            $_SESSION['register_message'] = 'Permintaan tidak valid. Silakan coba lagi.';
            $_SESSION['register_success'] = false;

            header('Location: index.php?action=register');
            exit;
        }

            // 3. Menghapus token agar tidak digunakan kembali
            unset($_SESSION['register_token']);

            // 4. Proses registrasi
            $result = $authController->register();

            // 5. Menyimpan data lama jika registrasi gagal
            if ($result['success']) {
                unset($_SESSION['old_register']);
            } else {
                $_SESSION['old_register'] = [
                    'nama' => $_POST['nama'] ?? '',
                    'email' => $_POST['email'] ?? ''
                ];
            }

        // 6. Menyimpan pesan hasil registrasi
        $_SESSION['register_message'] = $result['message'];
        $_SESSION['register_success'] = $result['success'];

        // 7. Kembali ke halaman register
        header('Location: index.php?action=register');
        exit;

    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }

    break;

    default:
        http_response_code(404);
        echo "Endpoint tidak ditemukan.";
        break;
}