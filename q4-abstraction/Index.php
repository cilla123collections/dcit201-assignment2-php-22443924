<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 4: Abstraction (Report Exporters) */

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $basename = trim($basename);

    if (
        $basename === '' ||
        basename($basename) !== $basename
    ) {
        throw new InvalidArgumentException(
            "Invalid file name."
        );
    }

    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0777, true) && !is_dir($folder)) {
            throw new RuntimeException(
                "Could not create output folder."
            );
        }
    }

    $content = $e->export($rows);

    // Create file path
    $filePath = $folder . '/' .
        $basename . '.' . $e->getFileExtension();

    $result = file_put_contents($filePath, $content);

    if ($result === false) {
        throw new RuntimeException(
            "Could not save report."
        );
    }

    return $filePath;
}

$rows = [
    [
        'StudentID' => '10001234',
        'Name' => 'Ama Mensah',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],

    [
        'StudentID' => '10005678',
        'Name' => 'Kojo Asante',
        'Course' => 'DCIT 203',
        'Score' => 72
    ],

    [
        'StudentID' => '10009876',
        'Name' => 'Abena Owusu',
        'Course' => 'DCIT 211',
        'Score' => 91
    ]
];

$csv = new CsvExporter(
    'Student Laboratory Scores',
    date('Y-m-d')
);

$markdown = new MarkdownExporter(
    'Student Laboratory Scores',
    date('Y-m-d')
);

echo "========== CSV REPORT ==========\n\n";

$csvResult = $csv->export($rows);

echo $csvResult . "\n";

echo "========== MARKDOWN REPORT ==========\n\n";

$markdownResult = $markdown->export($rows);

echo $markdownResult . "\n";

echo "========== SAVING REPORTS ==========\n\n";

try {

    $csvPath = saveReport(
        $csv,
        $rows,
        'student_scores'
    );
    echo "CSV saved successfully: " .
        $csvPath . "\n";

    $markdownPath = saveReport(
        $markdown,
        $rows,
        'student_scores'
    );

    echo "Markdown saved successfully: " .
        $markdownPath . "\n";
} catch (Throwable $e) {

    echo "Saving Error: " . $e->getMessage() . "\n";
}




