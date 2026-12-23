<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 2: Inheritance (Campus Shop Products) */
declare(strict_types = 1);

require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";


echo "CAMPUS SHOP PRODUCTS\n";

$today = date('Y-m-d');


echo "\nFood Items\n";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-01-01"
);

$food2 = new FoodItem(
    "Milk 1 Litre",
    25.00,
    "FD-002",
    "2099-12-31"
);

echo $food1->getSummary() . "\n\n";
echo $food2->getSummary() . "\n\n";


echo "Expiry Checks\n";

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Milk expired: ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n";


echo "\nElectronic Item\n";

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    12
);

echo $laptop->getSummary() . "\n";


echo "\nSmartphone\n";

$phone = new SmartPhone(
    "Samsung Galaxy S25",
    6500.00,
    "PH-001",
    24,
    256
);

echo $phone->getSummary() . "\n";



echo "\nSmartphone Discount\n";

echo "Original Price: GHS "
    . number_format($phone->getPrice(), 2);

$phone->applyDiscount(10);

echo "\nPrice After 10% Discount: GHS "
    . number_format($phone->getPrice(), 2);

echo "\n\nUpdated Summary:\n";

echo $phone->getSummary() . "\n";


echo "\nInheritance Tests\n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "\nIs SmartPhone an ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "\nDirect Parent Class: ";

echo get_parent_class($phone);

echo "\n\nGrandparent Class: ";

echo get_parent_class(get_parent_class($phone));

echo "\n\nIs SmartPhone a subclass of Product? ";

var_dump(is_subclass_of($phone, Product::class));


