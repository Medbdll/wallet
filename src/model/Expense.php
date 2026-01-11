<?php
namespace Wallet\Model;

use Wallet\Model\Category;
use Wallet\Model\Transaction;
use Config\Database;
use Exception;

class Expense extends Transaction
{
    protected int $wallet_id;
    protected string $date;
    protected bool $is_auto;
    private $db;
    public $category_name;

    public function __construct($id = 0, $user_id = 0, $category_id = 0, $title = '', $amount = 0.0, $wallet_id = 1, $date = '', $is_auto = false, $created_at = '') {
        parent::__construct($id, $user_id, $category_id, $title, $amount, $created_at);
        $this->db = Database::getInstance();
        $this->wallet_id = $wallet_id;
        $this->date = $date ?: date('Y-m-d');
        $this->is_auto = $is_auto;
    }

    public function getWalletId(): int
    {
        return $this->wallet_id;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function isAuto(): bool
    {
        return $this->is_auto;
    }

    public function setWalletId(int $wallet_id): void
    {
        $this->wallet_id = $wallet_id;
    }

    public function setDate(string $date): void
    {
        $this->date = $date;
    }

    public function setIsAuto(bool $is_auto): void
    {
        $this->is_auto = $is_auto;
    }

    public function create(int $user_id, int $category_id, string $title, float $amount, string $date = '', int $wallet_id = 1): bool {
        if (empty($title) || $amount <= 0 || $category_id <= 0 || $user_id <= 0) {
            error_log("Expense creation failed: validation failed - title: $title, amount: $amount, category_id: $category_id, user_id: $user_id");
            return false;
        }

        $expense_date = $date ?: date('Y-m-d');
        
        $sql = "INSERT INTO expenses (user_id, category_id, title, amount, wallet_id, date, is_auto, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        try {
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([$user_id, $category_id, $title, $amount, $wallet_id, $expense_date, $this->is_auto]);
            error_log("Expense creation: " . ($result ? "SUCCESS" : "FAILED") . " - user_id: $user_id, title: $title, amount: $amount, date: $expense_date");
            return $result;
        } catch (Exception $e) {
            error_log("Expense creation error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllByUser(int $user_id, int $limit = 50): array {
        $sql = "SELECT e.*, c.name as category_name 
                FROM expenses e 
                LEFT JOIN categories c ON e.category_id = c.id 
                WHERE e.user_id = ? AND e.deleted_at IS NULL 
                ORDER BY e.created_at DESC 
                LIMIT ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $limit]);
            $expenses = [];
            while ($row = $stmt->fetch()) {
                $expense = new Expense(
                    $row['id'],
                    $row['user_id'],
                    $row['category_id'],
                    $row['title'],
                    $row['amount'],
                    $row['wallet_id'],
                    $row['date'],
                    $row['is_auto'],
                    $row['created_at']
                );
                $expense->category_name = $row['category_name'];
                $expenses[] = $expense;
            }
            return $expenses;
        } catch (Exception $e) {
            error_log("Expense fetch error: " . $e->getMessage());
            return [];
        }
    }

    public function getTotalByUser(int $user_id): float {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ? AND deleted_at IS NULL";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();
            return (float) $result['total'];
        } catch (Exception $e) {
            error_log("Expense total error: " . $e->getMessage());
            return 0.0;
        }
    }

    public function getTotalByCategory(int $user_id, int $category_id): float {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE user_id = ? AND category_id = ? AND deleted_at IS NULL";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $category_id]);
            $result = $stmt->fetch();
            return (float) $result['total'];
        } catch (Exception $e) {
            error_log("Expense category total error: " . $e->getMessage());
            return 0.0;
        }
    }

    public function getById(int $id): ?Expense {
        $sql = "SELECT e.*, c.name as category_name 
                FROM expenses e 
                LEFT JOIN categories c ON e.category_id = c.id 
                WHERE e.id = ? AND e.deleted_at IS NULL";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $expense = new Expense(
                    $row['id'],
                    $row['user_id'],
                    $row['category_id'],
                    $row['title'],
                    $row['amount'],
                    $row['wallet_id'],
                    $row['date'],
                    $row['is_auto'],
                    $row['created_at']
                );
                $expense->category_name = $row['category_name'];
                return $expense;
            }
            return null;
        } catch (Exception $e) {
            error_log("Expense fetch error: " . $e->getMessage());
            return null;
        }
    }

    public function update(int $id, int $category_id, string $title, float $amount, string $date = ''): bool {
        if (empty($title) || $amount <= 0 || $category_id <= 0) {
            return false;
        }

        $expense_date = $date ?: date('Y-m-d');
        
        $sql = "UPDATE expenses SET category_id = ?, title = ?, amount = ?, date = ? WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$category_id, $title, $amount, $expense_date, $id]);
            return true;
        } catch (Exception $e) {
            error_log("Expense update error: " . $e->getMessage());
            return false;
        }
    }

    public function getTotalByUserAndMonth(int $user_id, string $month = ''): float {
        $sql = "SELECT SUM(amount) as total FROM expenses WHERE user_id = ? AND deleted_at IS NULL";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();
            return (float) ($result['total'] ?? 0);
        } catch (Exception $e) {
            error_log("Expense total error: " . $e->getMessage());
            return 0.0;
        }
    }

    public function getAllByUserAndMonth(int $user_id, string $month = '', int $limit = 50): array {
        $target_month = $month ?: date('Y-m');
        $sql = "SELECT e.*, c.name as category_name 
                FROM expenses e 
                LEFT JOIN categories c ON e.category_id = c.id 
                WHERE e.user_id = ? AND e.deleted_at IS NULL 
                ORDER BY e.created_at DESC 
                LIMIT ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $limit]);
            $expenses = [];
            while ($row = $stmt->fetch()) {
                $expense = new Expense(
                    $row['id'],
                    $row['user_id'],
                    $row['category_id'],
                    $row['title'],
                    $row['amount'],
                    $row['wallet_id'],
                    $row['date'],
                    $row['is_auto'],
                    $row['created_at']
                );
                $expense->category_name = $row['category_name'];
                $expenses[] = $expense;
            }
            error_log("Found " . count($expenses) . " expenses for user $user_id");
            return $expenses;
        } catch (Exception $e) {
            error_log("Expense monthly fetch error: " . $e->getMessage());
            return [];
        }
    }

    public function softDelete(int $id): bool {
        $sql = "UPDATE expenses SET deleted_at = NOW() WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            return true;
        } catch (Exception $e) {
            error_log("Expense delete error: " . $e->getMessage());
            return false;
        }
    }

    public function calculerTotal(): float
    {
        return $this->amount;
    }

    public function calculerSolde(): float
    {
        return -$this->amount;
    }

    public function calculerPourcentage(float $budget): float
    {
        if ($budget <= 0) {
            return 0;
        }
        return ($this->amount / $budget) * 100;
    }

    public function depasseBudget(float $budget): bool
    {
        return $this->amount > $budget;
    }
    
    public function isValid(): bool
    {
        return parent::isValid() && 
               $this->wallet_id > 0 && 
               !empty($this->date) && 
               strtotime($this->date) !== false;
    }
}
