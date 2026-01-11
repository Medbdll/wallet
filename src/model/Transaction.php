<?php

namespace Wallet\Model;

use Wallet\Interfaces\CalculableInterface;
use Wallet\Traits\MoneyFormatterTrait;

abstract class Transaction implements CalculableInterface
{
    use MoneyFormatterTrait;

    protected int $id;
    protected int $user_id;
    protected int $category_id;
    protected string $title;
    protected float $amount;
    protected string $created_at;

    public function __construct($id, $user_id, $category_id, $title, $amount, $created_at) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->category_id = $category_id;
        $this->title = $title;
        $this->amount = $amount;
        $this->created_at = $created_at;
    }

    // Getters
    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getCategoryId(): int
    {
        return $this->category_id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }

    public function getFormattedAmount(): string
    {
        return $this->formatMoney($this->amount);
    }

    // Setters
    public function setTitle(string $title): void
    {
        $this->title = trim($title);
    }

    public function setAmount(float $amount): void
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException('Le montant ne peut pas être négatif');
        }
        $this->amount = $amount;
    }

    public function setCategoryId(int $category_id): void
    {
        $this->category_id = $category_id;
    }

    // Implémentation des méthodes de l'interface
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

    // Méthodes abstraites à implémenter par les classes filles
    abstract public function calculerTotal(): float;
    abstract public function calculerSolde(): float;

    // Validation
    public function isValid(): bool
    {
        return !empty($this->title) && 
               $this->amount >= 0 && 
               $this->category_id > 0 && 
               $this->user_id > 0;
    }
}