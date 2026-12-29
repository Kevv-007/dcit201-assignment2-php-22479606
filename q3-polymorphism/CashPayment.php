<?php
declare(strict_types=1);

    //Name: Kevin Asare Sintim
    //Student ID: 22479606
    //Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    private float $amountReceived;

    public function __construct(float $amountReceived)
    {
        $this->amountReceived = $amountReceived;
    }

    public function processPayment(float $amount): string
    {
        if ($this->amountReceived < $amount) {
            return sprintf(
                "Cash payment failed. Insufficient cash received. Amount due: GHS %.2f.",
                $amount - $this->amountReceived
            );
        }

        $change = $this->amountReceived - $amount;

        return sprintf(
            "Cash payment of GHS %.2f received. Change: GHS %.2f.",
            $amount,
            $change
        );
    }
}
