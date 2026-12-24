<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 3: Polymorphism (Checkout Payment Methods) */

declare(strict_types=1);
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
