<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 3: Polymorphism (Checkout Payment Methods) */

declare(strict_types=1);

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private string $bankName;
    public function __construct(string $bankName)
    {
        $this->bankName = $bankName;
    }
    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }
    public function getFee(float $amount): float
    {
        return 3.50;
    }
}