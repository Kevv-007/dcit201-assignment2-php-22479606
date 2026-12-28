<?php
declare(strict_types=1);

    // Name: Asare Kevin Sintim
    // Student ID: 22479606
    // Question: 2 - Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    // Additional property
    private int $storageGB;

    // Constructor
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    // Override the parent summary method
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
