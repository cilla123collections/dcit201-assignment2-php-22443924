Name :      Priscilla Andoh
Student ID: 22443924
Github repository link: https://github.com/cilla123collections/dcit201-assignment2-php-22443924.git

QUESTION 1: ENCAPSULATION (STUDENT ACADEMIC RECORD)
This project implements a StudentRecord class in PHP to demonstrate the concept of encapsulation in object-Oriented Programming.
The class stores student information and course scores while protecting sensitive data from direct external access.

HOW TO RUN: Use the command line php index.php

A COPY OF THE OUTPUT
STUDENT ACADEMIC RECORD
========================

STUDENT INFORMATION
-------------------
Student ID: 12345678
Student Name: Priscilla Andoh

ADDING COURSE SCORES
--------------------
DCIT 201: bool(true)
DCIT 203: bool(true)
DCIT 211: bool(true)
DCIT 207: bool(true)

TESTING INVALID SCORES
----------------------
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)
Grade for missing course: N/A

COURSE RESULTS
--------------
DCIT 201 - Score: 85 - Grade: A
DCIT 203 - Score: 77 - Grade: B+
DCIT 211 - Score: 68 - Grade: C+
DCIT 207 - Score: 42 - Grade: F

ACADEMIC SUMMARY
----------------
Total Courses: 4
Average Score: 68

TESTING ENCAPSULATION
---------------------
Empty name rejected: Student name cannot be empty.

Scores cannot be accessed from outside the class.

Student ID cannot be changed because it is readonly.

ANSWERS TO README QUESTIONS
Difference between Private and Readonly
Private is an access modifier that restricts access to a property or method from outside it's class whilst Readonly is a property modifier that allows a property to be read but prevents it from being modified after initialization.

Why studentId is Public Readonly
The studentId property is public so that other parts of the program can access the student's ID.
It is readonly because the student's ID must not change once the student record has been created.

Why scores is Private
The scores property is private to protect the student's academic information. Other parts of the program cannot directly access or modify the scores.
Instead, scores are managed through methods such as addScore(), getScore(), getAverage(), and getGrade().




