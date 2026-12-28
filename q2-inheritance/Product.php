<?php
declare(strict_types=1);

    // Name: Asare Kevin Sintim
    // Student ID: 22479606
    // Question: 2 - Inheritance


class Product
{
    // Properties
    protected string $name;
    protected float $price;
    private string $sku;

    // Constructor
    public function __construct(
        string $name,
        float $price,
        string $sku
    ) {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    // Get the product SKU
    final public function getSku(): string
    {
        return $this->sku;
    }

    // Get the product price
    final public function getPrice(): float
    {
        return $this->price;
    }

    // Get the product summary
    public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f",
            $this->name,
            $this->sku,
            $this->price
        );
    }

    // Apply a percentage discount
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= ($this->price * $percent / 100);
    }
}
