<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 4: Abstraction (Report Exporters) */

declare(strict_types=1);
trait TimeStampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}