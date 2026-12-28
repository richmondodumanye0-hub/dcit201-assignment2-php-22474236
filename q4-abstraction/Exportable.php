<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}