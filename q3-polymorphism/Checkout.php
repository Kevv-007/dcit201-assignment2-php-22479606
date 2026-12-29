<?php
declare(strict_types=1);

    //Name: Kevin Asare
    //Student ID: 22479606
    //Question: 3 - Polymorphism


require_once 'PaymentMethod.php';

class Checkout
{
    public function checkout(
        PaymentMethod $paymentMethod,
        float $amount
    ): void {
        echo $paymentMethod->processPayment($amount) . PHP_EOL;
    }
}
