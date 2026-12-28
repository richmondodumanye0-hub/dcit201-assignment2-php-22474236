<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "--- Food Items ---" . PHP_EOL;

$food1 = new FoodItem("Fresh Milk", 25.00, "FD-001", "2026-12-20");
$food2 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-06-15");

echo $food1->getSummary() . PHP_EOL;
echo "Expired: " . ($food1->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;

echo $food2->getSummary() . PHP_EOL;
echo "Expired: " . ($food2->isExpired("2026-12-28") ? "Yes" : "No") . PHP_EOL;

echo PHP_EOL . "--- Electronic Items ---" . PHP_EOL;

$laptop = new ElectronicItem("HP Laptop", 4500.00, "EL-001", 24);

echo $laptop->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Smartphone ---" . PHP_EOL;

$phone = new SmartPhone("Samsung Galaxy", 3000.00, "SP-001", 12, 256);

echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Applying Discount ---" . PHP_EOL;

$phone->applyDiscount(10);

echo "Phone after 10% discount:" . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . "--- Inheritance Tests ---" . PHP_EOL;

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone parent class: " . get_parent_class($phone) . PHP_EOL;

echo PHP_EOL . "--- Product Details ---" . PHP_EOL;

echo "Phone SKU: " . $phone->getSku() . PHP_EOL;
echo "Phone Price: GHS " . number_format($phone->getPrice(), 2) . PHP_EOL;