<?php
declare(strict_types=1);

// Name: George Tawiah | Student ID: 22455745 | Question 1
require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22455745', 'George Tawiah');

echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Add DCIT 201 (82): " . ($record->addScore('DCIT 201', 82.0) ? 'accepted' : 'rejected') . "\n";
echo "Add DCIT 202 (76): " . ($record->addScore('DCIT 202', 76.0) ? 'accepted' : 'rejected') . "\n";
echo "Add DCIT 203 (105): " . ($record->addScore('DCIT 203', 105.0) ? 'accepted' : 'rejected') . " (score above 100)\n";
echo "Add duplicate DCIT 201: " . ($record->addScore('DCIT 201', 90.0) ? 'accepted' : 'rejected') . "\n";
echo "Add bad code dcit201: " . ($record->addScore('dcit201', 70.0) ? 'accepted' : 'rejected') . "\n";
echo "Course count: {$record->getCourseCount()}\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";
echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
echo "DCIT 202 grade: {$record->getGrade('DCIT 202')}\n";
echo "Missing course grade: {$record->getGrade('DCIT 299')}\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: {$error->getMessage()}\n";
}

try {
    echo $record->scores;
} catch (Throwable $error) {
    echo "Private scores access blocked: " . get_class($error) . "\n";
}

try {
    $record->studentId = '12345678';
} catch (Throwable $error) {
    echo "Readonly student ID change blocked: " . get_class($error) . "\n";
}
