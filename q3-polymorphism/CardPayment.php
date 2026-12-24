<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 3: Polymorphism (Checkout Payment Methods) */

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardNumber;
    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }
    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}