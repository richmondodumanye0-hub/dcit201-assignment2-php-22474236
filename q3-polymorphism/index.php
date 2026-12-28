<?php
declare(strict_types=1);

// Name: Richmond Odumanye
// Student ID: 22474236
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . PHP_EOL
        . "Amount: GHS " . number_format($amount, 2) . PHP_EOL
        . "Fee: GHS " . number_format($fee, 2) . PHP_EOL
        . "Total: GHS " . number_format($total, 2) . PHP_EOL;
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

echo "--- Payment Checkout ---" . PHP_EOL;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo "Total Fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "--- Invalid Mobile Money Test ---" . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid phone rejected: " . $e->getMessage() . PHP_EOL;
}