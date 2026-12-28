<?php
declare(strict_types=1);

/*
 * Name: [Your Full Name]
 * Student ID: [Your Student ID]
 * Question: 1 - Encapsulation Testing
 */

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create a student record
$student = new StudentRecord("22479606", "Kevin Asare");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// 1. Adding valid course scores
echo "----- ADDING VALID SCORES -----\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 203", 76.0));
var_dump($student->addScore("MATH 223", 68.0));
var_dump($student->addScore("DCIT 205", 52.0));

echo "\n";

// 2. Testing invalid scores
echo "----- TESTING INVALID SCORES -----\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 206", 105.0));

// 3. Testing duplicate courses
echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90.0));

// 4. Testing badly formatted course codes
echo "Badly formatted course code: ";
var_dump($student->addScore("dcit201", 75.0));

echo "\n";

// 5. Displaying course information
echo "----- COURSE INFORMATION -----\n";

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";

echo "DCIT 203 Score: " . $student->getScore("DCIT 203") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";

echo "MATH 223 Grade: " . $student->getGrade("MATH 223") . "\n";
echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . "\n";

echo "Unregistered Course Grade: " . $student->getGrade("DCIT 207") . "\n";

echo "\n";

// 6. Average and course count
echo "----- ACADEMIC SUMMARY -----\n";

echo "Total Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n\n";

// 7. Testing empty name rejection
echo "----- TESTING EMPTY NAME -----\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}

echo "\n";

// 8. Testing private scores property
echo "----- TESTING PRIVATE PROPERTY -----\n";

try {
    $student->scores;
} catch (Error $e) {
    echo "Error caught: Cannot access private scores property.\n";
}

echo "\n";

// 9. Testing readonly student ID
echo "----- TESTING READONLY PROPERTY -----\n";

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Error caught: Cannot modify readonly student ID.\n";
}

echo "\n";

// 10. Testing invalid student ID
echo "----- TESTING INVALID STUDENT ID -----\n";

try {
    $invalidStudent = new StudentRecord("12345", "John Doe");
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TESTING =====\n";

