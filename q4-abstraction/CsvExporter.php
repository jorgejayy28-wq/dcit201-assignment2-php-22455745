<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 4
require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(fn($value) => $this->csvValue((string)$value), $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(fn($value) => $this->csvValue((string)$value), array_values($row)));
    }

    private function csvValue(string $value): string
    {
        if (str_contains($value, ',') || str_contains($value, '"') || str_contains($value, "\n")) {
            return '"' . str_replace('"', '""', $value) . '"';
        }
        return $value;
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
