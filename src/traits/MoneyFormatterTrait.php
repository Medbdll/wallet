<?php
namespace Wallet\Traits;

trait MoneyFormatterTrait {
    public function formatMoney(float $amount): string {
        return number_format($amount, 2, ',', ' ') . ' MAD';
    }
}
