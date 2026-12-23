<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 1: Encapsulation(Student Academic Record */

declare(strict_types = 1);

require_once 'StudentRecord.php';

header('Content-Type: text/plain; charset=utf-8');

echo "STUDENT ACADEMIC RECORD\n";
echo "========================\n\n";

// Create a student record
$student = new StudentRecord("12345678", "Priscilla Andoh");

echo "STUDENT INFORMATION\n";
echo "-------------------\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Test adding valid scores
echo "ADDING COURSE SCORES\n";
echo "--------------------\n";

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "DCIT 203: ";
var_dump($student->addScore("DCIT 203", 77));

echo "DCIT 211: ";
var_dump($student->addScore("DCIT 211", 68));

echo "DCIT 207: ";
var_dump($student->addScore("DCIT 207", 42));

// Test invalid scores
echo "\nTESTING INVALID SCORES\n";
echo "----------------------\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 205", 105));

// Test duplicate course
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));

// Test badly formatted course code
echo "Bad course code: ";
var_dump($student->addScore("dcit 201", 80));

// Test course that has not been added
echo "Grade for missing course: ";
echo $student->getGrade("DCIT 202") . "\n";

// Display course information
echo "\nCOURSE RESULTS\n";
echo "--------------\n";

$courses = ["DCIT 201", "DCIT 203", "DCIT 211", "DCIT 207"];

foreach ($courses as $course) {
    echo $course . " - Score: " . $student->getScore($course);
    echo " - Grade: " . $student->getGrade($course) . "\n";
}

echo "\nACADEMIC SUMMARY\n";
echo "----------------\n";

echo "Total Courses: " . $student->getCourseCount() . "\n";

echo "Average Score: " . $student->getAverage() . "\n";

echo "\nTESTING ENCAPSULATION\n";
echo "---------------------\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo "\nScores cannot be accessed from outside the class.\n";
}


try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "\nStudent ID cannot be changed because it is readonly.\n";
}
