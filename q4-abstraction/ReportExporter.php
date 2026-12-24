<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 1: Encapsulation(Student Academic Record */

declare(strict_types=1);
require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(
        string $title,
        string $date
    ) {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(
        array $columns
    ): string;

    abstract protected function formatRow(
        array $row
    ): string;

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count .
            "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            throw new InvalidArgumentException(
                "Cannot export an empty report."
            );
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }

}