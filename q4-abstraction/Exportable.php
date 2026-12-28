<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 4
interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
