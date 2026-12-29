<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 3: Polymorphism - Test Program

require_once __DIR__ . '/PaymentMethod.php';

echo "=== Q3: Polymorphism ===\n";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("Total of all fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}