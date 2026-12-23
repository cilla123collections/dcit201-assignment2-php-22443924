<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 2: Inheritance (Campus Shop Products) */
declare(strict_types = 1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }


    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS "
            . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= ($this->price * $percent / 100);
    }



}