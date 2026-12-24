Name :      Priscilla Andoh
Student ID: 22443924
Github repository link: https://github.com/cilla123collections/dcit201-assignment2-php-22443924.git

QUESTION 1: ENCAPSULATION (STUDENT ACADEMIC RECORD)
This project implements a StudentRecord class in PHP to demonstrate the concept of encapsulation in object-Oriented Programming.
The class stores student information and course scores while protecting sensitive data from direct external access.

HOW TO RUN: Use the command line php index.php

A COPY OF THE OUTPUT
STUDENT ACADEMIC RECORDs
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

ANSWERS TO README QUESTIONS IN Q1-ENCAPSULATION
Difference between Private and Readonly
Private is an access modifier that restricts access to a property or method from outside it's class whilst Readonly is a property modifier
that allows a property to be read but prevents it from being modified after initialization.

Why studentId is Public Readonly
The studentId property is public so that other parts of the program can access the student's ID.
It is readonly because the student's ID must not change once the student record has been created.

Why scores is Private
The scores property is private to protect the student's academic information. Other parts of the program cannot directly access or modify the
scores.
Instead, scores are managed through methods such as addScore(), getScore(), getAverage(), and getGrade().




QUESTION 2: INHERITANCE (CAMPUS SHOP PRODUCTS)
This project demonstrates inheritance in PHP using a campus shop product management system. The system contains different product categories,
including food items, electronic items and smartphones. A parent class called Product contains common properties and methods that are
inherited by its subclasses.

HOW TO RUN
Use the command line php index.php

A COPY OF THE OUTPUT
CAMPUS SHOP PRODUCTS

Food Items
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2025-01-01

Milk 1 Litre (FD-002) - GHS 25.00 - Expiry Date: 2099-12-31

Expiry Checks
Jasmine Rice expired: Yes
Milk expired: No

Electronic Item
HP Laptop (EL-001) - GHS 4,500.00 - Warranty: 12 months

Smartphone
Samsung Galaxy S25 (PH-001) - GHS 6,500.00 - Warranty: 24 months - Storage: 256 GB

Smartphone Discount
Original Price: GHS 6,500.00
Price After 10% Discount: GHS 5,850.00

Updated Summary:
Samsung Galaxy S25 (PH-001) - GHS 5,850.00 - Warranty: 24 months - Storage: 256 GB

Inheritance Tests
Is SmartPhone a Product? bool(true)

Is SmartPhone an ElectronicItem? bool(true)

Direct Parent Class: ElectronicItem

Grandparent Class: Product

Is SmartPhone a subclass of Product? bool(true)


ANSWERS TO README QUESTIONS IN Q2-INHERITANCE

Why SmartPhone can use $this->name but cannot use $this->sku
SmartPhone can use $this->name because the name property is declared protected in the Product class. Protected properties can be accessed by
the parent class and its subclasses. However, SmartPhone cannot directly use $this->sku because the SKU property is declared private. Private
properties can only be accessed directly within the class where they were declared.

Demonstrating the overriding of getsku() in FoodItem and pasting the error.
I temporarily add the method:
public function getSku(): string
{
return "NEW-SKU";
}
inside the FoodItem class in Product.php
After the running the program, this was the error I received : PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\andoh\OneDrive\Desktop\dcit201-assignment2-php-22443924\q2-inheritance\FoodItem.php on line 54
Stack trace:
#0 {main}

Why does this happen 
This is because the parent class declared getSku() as final. PHP does not allow a child class to replace a final method.




QUESTION 3: POLYMORPHISM(CHECKOUT PAYMENT METHOD)
This project demonstrates polymorphism in PHP, using an online checkout payment system. All payment classes implement a common interface
called PaymentMethod.

HOW TO RUN THE CODE: Use the command line php index.php

A COPY OF THE OUTPUT
===== CHECKOUT PAYMENT METHODS =====

Payment Method: Mobile Money (MTN)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
-----------------------------
Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
-----------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
-----------------------------
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
-----------------------------
TOTAL FEES: GHS 10.50

===== INVALID MOBILE MONEY TEST =====
Error: Phone number must be exactly 10 digits and start with 0.


ANSWERS TO README QUESTIONS IN Q3-POLYMORPHISM
The checkout() function accepts a paymentMethod object and a payment amount.
In this project checkout() calls getFee() on different paynent objects. Each object executes its own implementation of getFee().

Supporting a New Payment Method: To introduce a new payment type, such as a gift voucher, I would create a GiftVoucher class that implements
Paymentmethod. I would then add a GiftVoucher object to the payments array in Index.php. I would not need to modify the checkout() function
because it already accepts object that implements PaymentMethod.





QUESTION 4: ABSTRACTION (REPORT EXPORTERS)
This project demonstrates abstraction in PHP using a student laboratory score reporting systems.

HOW TO RUN THE CODE: Use command line php index.php

A COPY OF THE OUTPUT
========== CSV REPORT ==========

StudentID,Name,Course,Score
10001234,"Ama Mensah","DCIT 201",85
10005678,"Kojo Asante","DCIT 203",72
10009876,"Abena Owusu","DCIT 211",91
Total Records: 3
Generated on 2026-12-24
========== MARKDOWN REPORT ==========

# Student Laboratory Scores

| StudentID | Name | Course | Score |
| --- | --- | --- | --- |
| 10001234 | Ama Mensah | DCIT 201 | 85 |
| 10005678 | Kojo Asante | DCIT 203 | 72 |
| 10009876 | Abena Owusu | DCIT 211 | 91 |

*Total Records:* 3

Generated on 2026-12-24

========== SAVING REPORTS ==========

CSV saved successfully: C:\Users\andoh\OneDrive\Desktop\dcit201-assignment2-php-22443924\q4-abstraction/output/student_scores.csv
Markdown saved successfully: C:\Users\andoh\OneDrive\Desktop\dcit201-assignment2-php-22443924\q4-abstraction/output/student_scores.md

Testing the error why ReportExporter cannot be instantiated
Code : try {

    $test = new ReportExporter(
        'Test Report',
        date('Y-m-d')
    );

} catch (Error $e) {

    echo "Error caught: " . $e->getMessage() . "\n";
}

Error generated :Error caught: Cannot instantiate abstract class ReportExporter

This shows that ReportExporter is declared abstract. Abstract classes camnnot be instantiated directly. They are designed to be extended by
child classes.

ANSWERS TO THE README QUESTIONS IN Q4
Why export() is final and formatHeader() and formatRow() are abstract.
the export() method is declared final to prevent child classes from overriding the common exporting process. However, formatHeader() and
formatRow() are abstract because each classs must provide it's own formatting implementation. This allows Csv AND Markdown to format their
reports differently while following the same exporting process.

Compare the roles between Interface, Abstract class and Trait.
Interface defines methods that implementing classes must provide.
In this project, Exportable defines the export()
and getFileExtension() methods.

An abstract class provides a common foundation for related classes.
ReportExporter implements the Exportable interface
and provides shared properties and methods.

A trait provides reusable methods that can be included in different classes.
Timestampable provides the stamp() method,
which is used to generate the report timestamp.



AI-use statement: I used Claude( an anthropic assistant by Anthropic) to help explain OOP concepts and error messages. 












