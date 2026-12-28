<?php
declare(strict_types=1);

    // Name: Asare Kevin Sintim
    // Student ID: 22479606
    // Question: 2 - Inheritance

require_once 'Product.php';

class FoodItem extends Product
{
    // Additional property
    private string $expiryDate;

    // Constructor
    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (
            $date === false ||
            $date->format('Y-m-d') !== $expiryDate
        ) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    // Check whether the food item has expired
    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    // Override the parent summary method
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}
