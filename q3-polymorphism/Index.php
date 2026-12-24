<?php
/* Name :   Priscilla Andoh
Student ID: 22443924
QUESTION 3: Polymorphism (Checkout Payment Methods) */

declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(
    PaymentMethod $method,
    float $amount
): string {

    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Payment Method: %s\nAmount: GHS %.2f\nFee: GHS %.2f\nTotal: GHS %.2f\n",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567890123456'),
    new CashPayment(),
    new BankTransfer('GCB Bank')
];

$amount = 200.00;

$totalFees = 0.0;

echo "===== CHECKOUT PAYMENT METHODS =====\n\n";

foreach ($payments as $payment) {

    echo checkout($payment, $amount);
    echo "-----------------------------\n";

    $totalFees += $payment->getFee($amount);
}

echo "TOTAL FEES: GHS " .
    number_format($totalFees, 2) . "\n\n";

echo "===== INVALID MOBILE MONEY TEST =====\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        '123456'
    );

    echo checkout($invalidPayment, $amount);

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";
}