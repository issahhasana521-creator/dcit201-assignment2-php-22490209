<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 2: Inheritance - Test Program

require_once __DIR__ . '/Product.php';

echo "=== Q2: Inheritance ===\n";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-31");
$milk = new FoodItem("Milk 1L", 18.50, "FD-002", "2026-01-15");
$tv = new ElectronicItem("LED TV 32\"", 2500.00, "EL-001", 24);
$phone = new SmartPhone("Samsung Galaxy A15", 1800.00, "EL-002", 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-06-01";
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";
echo "SmartPhone grandparent class: " . get_parent_class(get_parent_class($phone)) . "\n";