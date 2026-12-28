<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . $this->stamp($this->date)
            . PHP_EOL . "Total Records: " . $count;
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}