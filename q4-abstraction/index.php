<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 4
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Student ID' => '22450001', 'Score' => 86],
    ['Student' => 'Kojo Asare', 'Student ID' => '22450002', 'Score' => 74],
    ['Student' => 'Esi Boateng', 'Student ID' => '22450003', 'Score' => 91],
];

$csv = new CsvExporter('DCIT Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT Lab Scores', '2026-12-28');

echo "CSV EXPORT\n";
echo $csv->export($rows) . "\n\n";
echo "MARKDOWN EXPORT\n";
echo $markdown->export($rows) . "\n\n";

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab-scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $error) {
    echo 'Abstract class instantiation blocked: ' . $error->getMessage() . "\n";
}
