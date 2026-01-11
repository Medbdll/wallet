<?php
require_once __DIR__ . '/../vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Wallet\Controller\AuthController;
use Wallet\Controller\ExpenseController;
use Wallet\Model\Security;

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Security checks
$publicRoutes = ['login', 'register', 'logout'];
$isLoggedIn = Security::isLoggedIn();

// If user is logged in and tries to access login/register, redirect to dashboard
if ($isLoggedIn && in_array($action, ['login', 'register'])) {
    header('Location: index.php?action=dashboard');
    exit;
}

// If user is not logged in and tries to access protected routes, redirect to login
if (!$isLoggedIn && !in_array($action, $publicRoutes)) {
    header('Location: index.php?action=login');
    exit;
}

switch ($action) {

    case 'register':
        $controller = new AuthController();
        $controller->register();
        break;

    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'dashboard':
        $controller = new ExpenseController();
        $controller->dashboard();
        break;

    case 'add-expense':
        $controller = new ExpenseController();
        $controller->addExpense();
        break;

    case 'add-category':
        $controller = new ExpenseController();
        $controller->addCategory();
        break;

    case 'add-auto-expense':
        $controller = new ExpenseController();
        $controller->addAutoExpense();
        break;

    case 'manage-budget':
        $controller = new ExpenseController();
        $controller->manageBudget();
        break;

    case 'delete-expense':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $controller = new ExpenseController();
        $controller->deleteExpense($id);
        break;

    case 'delete-auto-expense':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $controller = new ExpenseController();
        $controller->deleteAutoExpense($id);
        break;

    case 'delete-category':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $controller = new ExpenseController();
        $controller->deleteCategory($id);
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    default:
        if ($isLoggedIn) {
            header('Location: index.php?action=dashboard');
        } else {
            header('Location: index.php?action=login');
        }
        break;
}
