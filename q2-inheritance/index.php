<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 2

require_once 'Product.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-12-01");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Galaxy Phone", 2500, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

$today = "2026-12-26";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ($food->isExpired($today) ? " is expired" : " is not expired") . "\n";
}

$phone->applyDiscount(10);
echo "After 10% off: " . $phone->getSummary() . "\n";

var_dump($phone instanceof Product);
echo get_parent_class($phone) . "\n";
echo get_parent_class(get_parent_class($phone)) . "\n";