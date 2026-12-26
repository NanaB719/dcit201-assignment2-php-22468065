<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 1

require_once 'StudentRecord.php';

$student = new StudentRecord("22468065", "Nana");
echo "Record created for ID: " . $student->studentId . "\n";

try {
    new StudentRecord("123", "Kofi");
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

echo "\nAdding scores:\n";
var_dump($student->addScore("DCIT 201", 85));  // valid
var_dump($student->addScore("MATH 223", 72));  // valid
var_dump($student->addScore("DCIT 203", 105)); // above 100
var_dump($student->addScore("DCIT 201", 90));  // duplicate
var_dump($student->addScore("dcit201", 60));   // bad format

echo "Score for DCIT 201: " . $student->getScore("DCIT 201") . "\n";
echo "Courses: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
foreach (["DCIT 201", "MATH 223", "STAT 111"] as $code) {
    echo "Grade for $code: " . $student->getGrade($code) . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Blocked: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Blocked: " . $e->getMessage() . "\n";
}
    
