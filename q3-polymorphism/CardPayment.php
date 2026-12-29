<?php
declare(strict_types=1);

    //Name: Kevin Asare
    //Student ID: 22479606
    //Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $cardHolder;
    private string $lastFourDigits;

    public function __construct(
        string $cardHolder,
        string $lastFourDigits
    ) {
        $this->cardHolder = $cardHolder;
        $this->lastFourDigits = $lastFourDigits;
    }

    public function processPayment(float $amount): string
    {
        return sprintf(
            "Card payment of GHS %.2f processed for %s using card ending in %s.",
            $amount,
            $this->cardHolder,
            $this->lastFourDigits
        );
    }
}
