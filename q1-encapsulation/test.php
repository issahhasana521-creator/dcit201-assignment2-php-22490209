<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 1: Encapsulation - Test Program

require_once __DIR__ . '/StudentRecord.php';

echo "=== Q1: Encapsulation ===\n";

$record = new StudentRecord("12345678", "  Ama Mensah  ");
$record->setName("Ama Mensah");
echo "Student: {$record->getName()} ({$record->studentId})\n";

// Valid scores
var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("DCIT 203", 72.5));
var_dump($record->addScore("DCIT 205", 49.0));

// Invalid: above 100
var_dump($record->addScore("DCIT 207", 120.0));

// Invalid: duplicate
var_dump($record->addScore("DCIT 201", 90.0));

// Invalid: bad course code format
var_dump($record->addScore("dcit 201", 70.0));
var_dump($record->addScore("DCIT201", 70.0));

echo "Course count: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "DCIT 201 grade: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 203 grade: " . $record->getGrade("DCIT 203") . "\n";
echo "DCIT 205 grade: " . $record->getGrade("DCIT 205") . "\n";
echo "DCIT 999 grade: " . $record->getGrade("DCIT 999") . "\n";

// Empty name rejected
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Private $scores cannot be accessed from outside
try {
    echo $record->scores["DCIT 201"];
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Readonly $studentId cannot be changed
try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Invalid student ID
try {
    new StudentRecord("1234", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}