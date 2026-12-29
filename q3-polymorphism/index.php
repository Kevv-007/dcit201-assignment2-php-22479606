<?php
declare(strict_types=1);

    //Name: Kevin Asare
    //Student ID: 22479606
    //Question: 3 - Polymorphism

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

// Create the checkout object
$checkout = new Checkout();

echo "===== CAMPUS SHOP CHECKOUT SYSTEM =====\n\n";

// 1. Mobile Money Payment
echo "----- MOBILE MONEY PAYMENT -----\n";

$mobileMoney = new MobileMoney(
    "0241234567",
    "MTN Mobile Money"
);

$checkout->checkout($mobileMoney, 250.00);

echo "\n";

// 2. Card Payment
echo "----- CARD PAYMENT -----\n";

$cardPayment = new CardPayment(
    "Kevin Asare",
    "4567"
);

$checkout->checkout($cardPayment, 500.00);

echo "\n";

// 3. Cash Payment - Sufficient Amount
echo "----- CASH PAYMENT -----\n";

$cashPayment = new CashPayment(300.00);

$checkout->checkout($cashPayment, 250.00);

echo "\n";

// 4. Cash Payment - Insufficient Amount
echo "----- INSUFFICIENT CASH PAYMENT -----\n";

$insufficientCash = new CashPayment(100.00);

$checkout->checkout($insufficientCash, 250.00);

echo "\n";

// 5. Bank Transfer
echo "----- BANK TRANSFER PAYMENT -----\n";

$bankTransfer = new BankTransfer(
    "Ghana Commercial Bank",
    "GCB-20261228-001"
);

$checkout->checkout($bankTransfer, 750.00);

echo "\n";

// 6. Demonstrate polymorphism using an array
echo "----- POLYMORPHISM DEMONSTRATION -----\n";

$paymentMethods = [
    new MobileMoney("0551234567", "Telecel Cash"),
    new CardPayment("John Mensah", "7890"),
    new CashPayment(600.00),
    new BankTransfer("Ecobank", "ECO-001")
];

$amount = 400.00;

foreach ($paymentMethods as $paymentMethod) {
    $checkout->checkout($paymentMethod, $amount);
}

echo "\n===== END OF TESTING =====\n";
