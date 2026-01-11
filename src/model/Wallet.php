<?php
namespace Wallet\Model;

use Config\Database;
use Exception;

class Wallet {
    private $db;
    public int $id;
    public int $user_id;
    public string $month;
    public float $monthly_budget;
    public string $created_at;

    public function __construct($id = 0, $user_id = 0, $month = '', $budget = 0.0, $created_at = '') {
        $this->db = Database::getInstance();
        $this->id = $id;
        $this->user_id = $user_id;
        $this->month = $month ?: date('Y-m');
        $this->monthly_budget = $budget;
        $this->created_at = $created_at;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getMonth(): string
    {
        return $this->month;
    }

    public function getBudget(): float
    {
        return $this->monthly_budget;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }

    public function setBudget(float $budget): void
    {
        $this->monthly_budget = $budget;
    }

    public function setMonth(string $month): void
    {
        $this->month = $month;
    }

    public function createOrUpdate(int $user_id, float $budget, string $month = ''): bool {
        $target_month = $month ?: date('Y-m');
        
        if ($budget <= 0) {
            return false;
        }

        $sql = "INSERT INTO wallets (user_id, monthly_budget, month, created_at) 
                VALUES (?, ?, ?, NOW()) 
                ON DUPLICATE KEY UPDATE monthly_budget = VALUES(monthly_budget), updated_at = NOW()";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $budget, $target_month]);
            return true;
        } catch (Exception $e) {
            error_log("Wallet creation/update error: " . $e->getMessage());
            return false;
        }
    }

    public function getByUserAndMonth(int $user_id, string $month = ''): ?Wallet {
        $target_month = $month ?: date('Y-m');
        
        $sql = "SELECT * FROM wallets WHERE user_id = ? AND month = ?";
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $target_month]);
            $row = $stmt->fetch();
            
            if ($row) {
                return new Wallet(
                    $row['id'],
                    $row['user_id'],
                    $row['month'],
                    $row['monthly_budget'],
                    $row['created_at']
                );
            }
            return null;
        } catch (Exception $e) {
            error_log("Wallet fetch error: " . $e->getMessage());
            return null;
        }
    }

    public function getCurrentMonthWallet(int $user_id): ?Wallet {
        return $this->getByUserAndMonth($user_id, date('Y-m'));
    }

    public function calculateRemainingBalance(int $user_id, string $month = ''): float {
        $target_month = $month ?: date('Y-m');
        
        $wallet = $this->getByUserAndMonth($user_id, $target_month);
        if (!$wallet) {
            return 0.0;
        }

        $expense = new Expense();
        $totalExpenses = $expense->getTotalByUserAndMonth($user_id, $target_month);
        
        return $wallet->getBudget() - $totalExpenses;
    }

    public function getBudgetUtilizationPercentage(int $user_id, string $month = ''): float {
        $target_month = $month ?: date('Y-m');
        
        $wallet = $this->getByUserAndMonth($user_id, $target_month);
        if (!$wallet || $wallet->getBudget() <= 0) {
            return 0.0;
        }

        $expense = new Expense();
        $totalExpenses = $expense->getTotalByUserAndMonth($user_id, $target_month);
        
        return ($totalExpenses / $wallet->getBudget()) * 100;
    }
}
