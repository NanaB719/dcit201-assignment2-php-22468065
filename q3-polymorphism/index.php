<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 3

require_once 'Payment.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}
echo "Total fees: GHS " . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
