<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 1: Encapsulation

require_once 'StudentRecord.php';

$student = new StudentRecord("12345678", "John Mensah");

echo "Student Name: " . $student->getName() . PHP_EOL;
echo "Student ID: " . $student->studentId . PHP_EOL;

echo PHP_EOL . "--- Adding Scores ---" . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 202", 72));
var_dump($student->addScore("MATH 121", 90));

echo PHP_EOL . "--- Invalid Scores ---" . PHP_EOL;

echo "Score above 100: ";
var_dump($student->addScore("DCIT 203", 110));

echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 80));

echo "Invalid course code: ";
var_dump($student->addScore("dcit 204", 65));

echo PHP_EOL . "--- Student Results ---" . PHP_EOL;

echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . PHP_EOL;
echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . PHP_EOL;

echo PHP_EOL . "--- Testing Restrictions ---" . PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores protected." . PHP_EOL;
}

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Student ID cannot be changed." . PHP_EOL;
}