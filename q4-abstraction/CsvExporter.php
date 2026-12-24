<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 4: Abstraction (Report Exporters) */

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, $columns);

        rewind($handle);
        $result = stream_get_contents($handle);

        fclose($handle);

        return $result;
    }

    protected function formatRow(array $row): string
    {
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, array_values($row));

        rewind($handle);
        $result = stream_get_contents($handle);

        fclose($handle);

        return $result;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}