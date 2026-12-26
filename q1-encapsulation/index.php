<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 1

require_once 'StudentRecord.php';

$student = new StudentRecord("22468065", "Nana");
echo "Record created for ID: " . $student->studentId . "\n";

try {
    $bad = new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
    $student->setName("   Nana Banyin   ");
echo "Name: " . $student->getName() . "\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
    
