<?php
declare(strict_types=1);

    //Name: Kevin Asare
    //Student ID: 22479606
    //Question: 3 - Polymorphism


require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private string $phoneNumber;
    private string $network;

    public function __construct(string $phoneNumber, string $network)
    {
        $this->phoneNumber = $phoneNumber;
        $this->network = $network;
    }

    public function processPayment(float $amount): string
    {
        return sprintf(
            "Mobile Money payment of GHS %.2f processed through %s using %s.",
            $amount,
            $this->network,
            $this->phoneNumber
        );
    }
}
