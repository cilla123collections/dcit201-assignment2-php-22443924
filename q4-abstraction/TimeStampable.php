<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 1: Encapsulation(Student Academic Record */

declare(strict_types=1);
trait TimeStampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}