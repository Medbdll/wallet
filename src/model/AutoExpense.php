<?php
namespace Wallet\Model;
use Wallet\Model\Transaction;

class AutoExpense extends Transaction{
    public bool $active;

    public function __construct($id, $user_id, $category_id, $title, $amount, $active, $created_at) {
        parent::__construct($id, $user_id, $category_id, $title, $amount, $created_at);
        $this->active = $active;
    }
    public function isActive(): bool {
        return $this->active;
    }
    public function setActive(bool $active): void {
        $this->active = $active;
    }
    
    public function calculerTotal(): float {
        return $this->amount;
    }
    
    public function calculerSolde(): float {
        return -$this->amount;
    }
    
}
