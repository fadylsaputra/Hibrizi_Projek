<?php 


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

    case 'authenticate':
    if ($method === 'POST') {

        $result = $authController->login();

        header('Content-Type: application/json');

        echo json_encode($result);

    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }
    break;

    default:
        http_response_code(404);
        echo "Endpoint tidak ditemukan.";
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

        $result = $authController->register();

        header('Content-Type: application/json');

        echo json_encode($result);

    } else {
        http_response_code(405);
        echo "Method Not Allowed";
    }
    break;
}