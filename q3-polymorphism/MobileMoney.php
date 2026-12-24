<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 3: Polymorphism (Checkout Payment Methods) */

declare(strict_types = 1);
require_once 'Network.php';
require_once 'PaymentMethod.php';
class MobileMoney implements PaymentMethod
{

    private Network $network;
    private string $phone;

    public function __construct(
        Network $network,
        string  $phone
    )
    {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be exactly 10 digits and start with 0."
            );
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value})";
    }
    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }

}