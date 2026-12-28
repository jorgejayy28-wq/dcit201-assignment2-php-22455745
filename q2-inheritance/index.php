<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 2
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-12-01');
$milk = new FoodItem('Fresh Milk', 25.50, 'FD-002', '2027-06-30');
$laptop = new ElectronicItem('Laptop', 4500.00, 'EL-001', 24);
$phone = new SmartPhone('Smartphone X', 3200.00, 'PH-001', 12, 256);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";
echo 'Jasmine Rice expired on 2026-12-28: ' . ($rice->isExpired('2026-12-28') ? 'yes' : 'no') . "\n";
echo 'Fresh Milk expired on 2026-12-28: ' . ($milk->isExpired('2026-12-28') ? 'yes' : 'no') . "\n";

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . "\n";
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'SmartPhone direct parent: ' . get_parent_class($phone) . "\n";
