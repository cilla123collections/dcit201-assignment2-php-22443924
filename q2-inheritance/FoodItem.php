<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 2: Inheritance (Campus Shop Products) */
declare(strict_types = 1);

require_once 'Product.php';
class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $expiryDate
        );

        $errors = DateTimeImmutable::getLastErrors();

        if (
            $date === false ||
            ($errors !== false &&
                ($errors['warning_count'] > 0 ||
                    $errors['error_count'] > 0)) ||
            $date->format('Y-m-d') !== $expiryDate
        ) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }


        parent::__construct($name, $price, $sku);

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " - Expiry Date: " . $this->expiryDate;
    }

}
