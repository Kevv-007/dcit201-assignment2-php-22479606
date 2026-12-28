<?php
declare(strict_types=1);

    // Name: Asare Kevin Sintim
    // Student ID: 22479606
    // Question: 2 - Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCT SYSTEM =====\n\n";

// 1. Create two food items
echo "----- FOOD ITEMS -----\n";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-06-15"
);

$food2 = new FoodItem(
    "Milo 500g",
    65.00,
    "FD-002",
    "2027-12-31"
);

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n\n";

// 2. Check expiry status
echo "----- EXPIRY STATUS -----\n";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Milo expired: ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n";

echo "\n";

// 3. Create an electronic item
echo "----- ELECTRONIC ITEM -----\n";

$electronic = new ElectronicItem(
    "Samsung Television",
    3500.00,
    "EL-001",
    24
);

echo $electronic->getSummary() . "\n\n";

// 4. Create a smartphone
echo "----- SMARTPHONE -----\n";

$phone = new SmartPhone(
    "Samsung Galaxy S25",
    8500.00,
    "EL-002",
    24,
    256
);

echo $phone->getSummary() . "\n\n";

// 5. Apply discount to smartphone
echo "----- APPLYING DISCOUNT -----\n";

echo "Original Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price After 10% Discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "Updated Summary:\n";
echo $phone->getSummary() . "\n\n";

// 6. Test inherited methods
echo "----- INHERITED METHODS -----\n";

echo "Phone SKU: " . $phone->getSku() . "\n";
echo "Food Item SKU: " . $food1->getSku() . "\n\n";

// 7. Demonstrate instanceof
echo "----- INHERITANCE VERIFICATION -----\n";

echo "Is SmartPhone an instance of Product? ";

var_dump($phone instanceof Product);

echo "Is SmartPhone an instance of ElectronicItem? ";

var_dump($phone instanceof ElectronicItem);

echo "\n";

// 8. Demonstrate get_parent_class()
echo "Parent class of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "Parent class of ElectronicItem: "
    . get_parent_class(ElectronicItem::class) . "\n";

echo "\n===== END OF TESTING =====\n";
