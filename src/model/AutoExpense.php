<?php
namespace Wallet\Model;
use Wallet\Model\Transaction;
use Config\Database;
use Exception;

class AutoExpense extends Transaction{
    protected int $day_of_month;
    protected bool $is_active;
    private $db;
    public $category_name;

    public function __construct($id = 0, $user_id = 0, $category_id = 0, $title = '', $amount = 0.0, $day_of_month = 1, $is_active = true, $created_at = '') {
        parent::__construct($id, $user_id, $category_id, $title, $amount, $created_at);
        $this->db = Database::getInstance();
        $this->day_of_month = $day_of_month;
        $this->is_active = $is_active;
    }

    public function getDayOfMonth(): int {
        return $this->day_of_month;
    }

    public function setDayOfMonth(int $day_of_month): void {
        $this->day_of_month = $day_of_month;
    }

    public function isActive(): bool {
        return $this->is_active;
    }

    public function setActive(bool $is_active): void {
        $this->is_active = $is_active;
    }
    
    public function calculerTotal(): float {
        return $this->amount;
    }
    
    public function calculerSolde(): float {
        return -$this->amount;
    }

    public function create(int $user_id, int $category_id, string $title, float $amount, int $day_of_month): bool {
        if (empty($title) || $amount <= 0 || $category_id <= 0 || $user_id <= 0 || $day_of_month < 1 || $day_of_month > 31) {
            return false;
        }

        $sql = "INSERT INTO auto_expenses (user_id, category_id, title, amount, day_of_month, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$user_id, $category_id, $title, $amount, $day_of_month, 1]);
        } catch (Exception $e) {
            error_log("Auto expense creation error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllByUser(int $user_id): array {
        $sql = "SELECT ae.*, c.name as category_name 
                FROM auto_expenses ae 
                LEFT JOIN categories c ON ae.category_id = c.id 
                WHERE ae.user_id = ? AND ae.deleted_at IS NULL 
                ORDER BY ae.day_of_month ASC";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id]);
            $autoExpenses = [];
            while ($row = $stmt->fetch()) {
                $autoExpense = new AutoExpense(
                    $row['id'],
                    $row['user_id'],
                    $row['category_id'],
                    $row['title'],
                    $row['amount'],
                    $row['day_of_month'],
                    $row['is_active'],
                    $row['created_at']
                );
                $autoExpense->category_name = $row['category_name'];
                $autoExpenses[] = $autoExpense;
            }
            return $autoExpenses;
        } catch (Exception $e) {
            error_log("Auto expenses fetch error: " . $e->getMessage());
            return [];
        }
    }

    public function softDelete(int $id): bool {
        $sql = "UPDATE auto_expenses SET deleted_at = NOW() WHERE id = ?";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log("Auto expense delete error: " . $e->getMessage());
            return false;
        }
    }

    public function generateMonthlyExpenses(): array {
        $sql = "SELECT ae.*, c.name as category_name 
                FROM auto_expenses ae 
                LEFT JOIN categories c ON ae.category_id = c.id 
                WHERE ae.is_active = 1 AND ae.deleted_at IS NULL 
                AND ae.day_of_month = DAY(CURDATE())";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $expenses = [];
            while ($row = $stmt->fetch()) {
                $expenses[] = [
                    'user_id' => $row['user_id'],
                    'category_id' => $row['category_id'],
                    'title' => $row['title'],
                    'amount' => $row['amount'],
                    'category_name' => $row['category_name']
                ];
            }
            return $expenses;
        } catch (Exception $e) {
            error_log("Auto expense generation error: " . $e->getMessage());
            return [];
        }
    }
}
