<?php
declare(strict_types=1);

     //Name: Kevin Asare
     //Student ID: 22479606
     //Question: 3 - Polymorphism


interface PaymentMethod
{
    public function processPayment(float $amount): string;
}
