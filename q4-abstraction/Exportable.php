<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 4: Abstraction (Report Exporters) */

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}