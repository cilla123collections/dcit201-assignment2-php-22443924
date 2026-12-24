<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 4: Abstraction (Report Exporters) */

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "| " .
            implode(" | ", array_fill(0, count($columns), '---')) .
            " |\n";

        return $output;
    }
    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace(
                '|',
                '\|',
                (string) $value
            ),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |\n";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
    protected function formatFooter(int $count): string
    {
        return "\n*Total Records:* " . $count .
            "\n\n" . $this->stamp($this->date) . "\n";
    }
}