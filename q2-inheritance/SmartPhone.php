<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 2: Inheritance (Campus Shop Products) */
declare(strict_types = 1);

require_once 'Product.php';
require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " - Storage: " . $this->storageGB . " GB";
    }
}

