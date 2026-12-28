<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 4
require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return $heading . "\n\n" . $header . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace('|', '\\|', (string)$value),
            array_values($row)
        );
        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
