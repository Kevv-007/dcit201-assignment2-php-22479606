<?php
declare(strict_types=1);

    // Name: Asare Kevin Sintim
    // Student ID: 22479606
    // Question: 2 - Inheritance

require_once 'Product.php';

class ElectronicItem extends Product
{
    // Additional property
    protected int $warrantyMonths;

    // Constructor
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    // Override the parent summary method
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}
