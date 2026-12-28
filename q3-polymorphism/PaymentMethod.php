<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 3
interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
