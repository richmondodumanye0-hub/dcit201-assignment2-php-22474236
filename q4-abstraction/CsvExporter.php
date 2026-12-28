<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            array_values($row)
        ));
    }

    protected function formatFooter(int $count): string
    {
        return $this->stamp($this->date)
            . PHP_EOL . "Total Records: " . $count;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}