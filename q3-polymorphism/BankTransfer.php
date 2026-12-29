<?php
declare(strict_types=1);

    //Name: Kevin Asare
    //Student ID: 22479606
    //Question: 3 - Polymorphism

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private string $bankName;
    private string $referenceNumber;

    public function __construct(
        string $bankName,
        string $referenceNumber
    ) {
        $this->bankName = $bankName;
        $this->referenceNumber = $referenceNumber;
    }

    public function processPayment(float $amount): string
    {
        return sprintf(
            "Bank transfer of GHS %.2f initiated through %s. Reference: %s.",
            $amount,
            $this->bankName,
            $this->referenceNumber
        );
    }
}
