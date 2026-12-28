<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 4
require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/../output';

    if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
        throw new RuntimeException('Could not create output directory.');
    }

    $safeBasename = preg_replace('/[^A-Za-z0-9_-]/', '_', $basename);
    $path = $outputDirectory . '/' . $safeBasename . '.' . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save report.');
    }

    return $path;
}
