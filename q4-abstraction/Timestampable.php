<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 4
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
