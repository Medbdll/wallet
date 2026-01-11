<?php
namespace Wallet\Controller;

use Wallet\Model\Security;
use Wallet\Model\Expense;
use Wallet\Model\Category;
use Wallet\Model\Wallet;
use Wallet\Model\AutoExpense;

class ExpenseController {

    public function dashboard() {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $user_id = Security::getCurrentUserId();
        $expense = new Expense();
        $category = new Category();
        $wallet = new Wallet();

        // Create default categories if user doesn't have any
        if (!$category->hasCategories($user_id)) {
            $category->createDefaultCategories($user_id);
        }

        $categories = $category->getAllByUser($user_id);
        $expenses = $expense->getAllByUserAndMonth($user_id);
        $totalExpenses = $expense->getTotalByUserAndMonth($user_id);
        
        // Get current month wallet
        $currentWallet = $wallet->getCurrentMonthWallet($user_id);
        $monthlyBudget = $currentWallet ? $currentWallet->getBudget() : 0;
        $remainingBalance = $monthlyBudget - $totalExpenses;
        $budgetUtilization = $monthlyBudget > 0 ? ($totalExpenses / $monthlyBudget) * 100 : 0;

        $categoryTotals = [];
        foreach ($categories as $cat) {
            $categoryTotals[$cat->getId()] = [
                'name' => $cat->getName(),
                'total' => $expense->getTotalByCategory($user_id, $cat->getId())
            ];
        }

        // Pass variables to view
        require __DIR__ . '/../view/wallet/dashboard.php';
    }

    public function addExpense() {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $csrf_token = Security::generateCSRFToken();
        $user_id = Security::getCurrentUserId();
        
        $category = new Category();
        $categories = $category->getAllByUser($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['expense_error'] = 'Token de sécurité invalide';
                header('Location: index.php?action=add-expense');
                exit;
            }
            
            $title = Security::clean($_POST['title']);
            $amount = (float) $_POST['amount'];
            $category_id = (int) $_POST['category_id'];
            $date = Security::clean($_POST['date'] ?? date('Y-m-d'));

            if (empty($title) || $amount <= 0 || $category_id <= 0) {
                $_SESSION['expense_error'] = 'Veuillez remplir tous les champs correctement';
                header('Location: index.php?action=add-expense');
                exit;
            }

            $expense = new Expense();
            if ($expense->create($user_id, $category_id, $title, $amount, $date)) {
                $_SESSION['expense_success'] = 'Dépense ajoutée avec succès!';
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $_SESSION['expense_error'] = 'Erreur lors de l\'ajout de la dépense';
                header('Location: index.php?action=add-expense');
                exit;
            }
        }

        require __DIR__ . '/../view/wallet/add_expense.php';
    }

    public function addCategory() {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $csrf_token = Security::generateCSRFToken();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['category_error'] = 'Token de sécurité invalide';
                header('Location: index.php?action=add-category');
                exit;
            }
            
            $name = Security::clean($_POST['name']);
            $user_id = Security::getCurrentUserId();

            if (empty($name)) {
                $_SESSION['category_error'] = 'Le nom de la catégorie est requis';
                header('Location: index.php?action=add-category');
                exit;
            }

            $category = new Category();
            if ($category->create($name, $user_id)) {
                $_SESSION['category_success'] = 'Catégorie ajoutée avec succès!';
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $_SESSION['category_error'] = 'Erreur lors de l\'ajout de la catégorie';
                header('Location: index.php?action=add-category');
                exit;
            }
        }

        require __DIR__ . '/../view/wallet/add_category.php';
    }

    public function deleteExpense($id) {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $user_id = Security::getCurrentUserId();
        $expense = new Expense();
        
        if ($expense->softDelete($id)) {
            $_SESSION['expense_success'] = 'Dépense supprimée avec succès!';
        } else {
            $_SESSION['expense_error'] = 'Erreur lors de la suppression de la dépense';
        }

        header('Location: index.php?action=dashboard');
        exit;
    }

    public function manageBudget() {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $csrf_token = Security::generateCSRFToken();
        $user_id = Security::getCurrentUserId();
        $wallet = new Wallet();
        $currentWallet = $wallet->getCurrentMonthWallet($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['budget_error'] = 'Token de sécurité invalide';
                header('Location: index.php?action=manage-budget');
                exit;
            }
            
            $monthly_budget = (float) $_POST['monthly_budget'];

            if ($monthly_budget <= 0) {
                $_SESSION['budget_error'] = 'Le budget doit être supérieur à 0';
                header('Location: index.php?action=manage-budget');
                exit;
            }

            if ($wallet->createOrUpdate($user_id, $monthly_budget)) {
                $_SESSION['budget_success'] = 'Budget mensuel mis à jour avec succès!';
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $_SESSION['budget_error'] = 'Erreur lors de la mise à jour du budget';
                header('Location: index.php?action=manage-budget');
                exit;
            }
        }

        require __DIR__ . '/../view/wallet/manage_budget.php';
    }

    public function deleteCategory($id) {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $user_id = Security::getCurrentUserId();
        $category = new Category();
        
        if ($category->softDelete($id)) {
            $_SESSION['category_success'] = 'Catégorie supprimée avec succès!';
        } else {
            $_SESSION['category_error'] = 'Erreur lors de la suppression de la catégorie';
        }

        header('Location: index.php?action=dashboard');
        exit;
    }

    public function addAutoExpense() {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $csrf_token = Security::generateCSRFToken();
        $user_id = Security::getCurrentUserId();
        
        $category = new Category();
        $categories = $category->getAllByUser($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Security::verifyCSRFToken($_POST['csrf_token'] ?? '')) {
                $_SESSION['auto_expense_error'] = 'Token de sécurité invalide';
                header('Location: index.php?action=add-auto-expense');
                exit;
            }
            
            $title = Security::clean($_POST['title']);
            $amount = (float) $_POST['amount'];
            $category_id = (int) $_POST['category_id'];
            $day_of_month = (int) $_POST['day_of_month'];

            if (empty($title) || $amount <= 0 || $category_id <= 0 || $day_of_month < 1 || $day_of_month > 31) {
                $_SESSION['auto_expense_error'] = 'Veuillez remplir tous les champs correctement';
                header('Location: index.php?action=add-auto-expense');
                exit;
            }

            $autoExpense = new AutoExpense();
            if ($autoExpense->create($user_id, $category_id, $title, $amount, $day_of_month)) {
                $_SESSION['auto_expense_success'] = 'Dépense automatique ajoutée avec succès!';
                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $_SESSION['auto_expense_error'] = 'Erreur lors de l\'ajout de la dépense automatique';
                header('Location: index.php?action=add-auto-expense');
                exit;
            }
        }

        require __DIR__ . '/../view/wallet/add_auto_expense.php';
    }

    public function deleteAutoExpense($id) {
        if (!Security::isLoggedIn()) {
            header('Location: index.php?action=login');
            exit;
        }

        $user_id = Security::getCurrentUserId();
        $autoExpense = new AutoExpense();
        
        if ($autoExpense->softDelete($id)) {
            $_SESSION['auto_expense_success'] = 'Dépense automatique supprimée avec succès!';
        } else {
            $_SESSION['auto_expense_error'] = 'Erreur lors de la suppression de la dépense automatique';
        }

        header('Location: index.php?action=dashboard');
        exit;
    }
}
