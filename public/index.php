<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Wallet\Controller\AuthController;

session_start();

// Simple routing
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$authController = new AuthController();

switch($uri) {
    case '/wallet/login':
        $authController->showLogin();
        break;
    case '/wallet/login/process':
        $authController->login();
        break;
    case '/wallet/register':
        $authController->showRegister();
        break;
    case '/wallet/register/process':
        $authController->register();
        break;
    case '/wallet/logout':
        $authController->logout();
        break;
    default:
        header('Location: /wallet/login');
        break;
}