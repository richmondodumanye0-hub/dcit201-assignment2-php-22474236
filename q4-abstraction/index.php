<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 4: Abstraction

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
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $path = $outputDirectory . '/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ["Student" => "John Mensah", "Course" => "DCIT 201", "Score" => 85],
    ["Student" => "Mary Asante", "Course" => "DCIT 202", "Score" => 72],
    ["Student" => "Peter Owusu", "Course" => "MATH 121", "Score" => 90]
];

$csv = new CsvExporter("Student Results", "2026-12-28");
$markdown = new MarkdownExporter("Student Results", "2026-12-28");

echo "--- CSV REPORT ---" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL . PHP_EOL;

echo "--- MARKDOWN REPORT ---" . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL . PHP_EOL;

echo "--- SAVING REPORTS ---" . PHP_EOL;
echo "CSV saved to: " . saveReport($csv, $rows, "student-results") . PHP_EOL;
echo "Markdown saved to: " . saveReport($markdown, $rows, "student-results") . PHP_EOL;

echo PHP_EOL . "--- ABSTRACT CLASS TEST ---" . PHP_EOL;

try {
    $report = new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Cannot instantiate abstract class: " . $e->getMessage() . PHP_EOL;
}