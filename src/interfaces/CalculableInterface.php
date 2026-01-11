<?php
namespace Wallet\Interfaces;

interface CalculableInterface
{
    public function calculerTotal(): float;

    public function calculerSolde(): float;

}
