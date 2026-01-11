<?php
require_once __DIR__ . '/../vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use Wallet\Controller\AuthController;
use Wallet\Controller\ExpenseController;

$action = isset($_GET['action']) ? $_GET['action'] : 'login';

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

    case 'manage-budget':
        $controller = new ExpenseController();
        $controller->manageBudget();
        break;

    case 'delete-expense':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $controller = new ExpenseController();
        $controller->deleteExpense($id);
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
        header('Location: index.php?action=login');
        break;
}
