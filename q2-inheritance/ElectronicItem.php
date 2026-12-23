<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 2: Inheritance (Campus Shop Products) */
declare(strict_types = 1);

require_once 'Product.php';


class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " - Warranty: " . $this->warrantyMonths
            . " months";
    }
}

