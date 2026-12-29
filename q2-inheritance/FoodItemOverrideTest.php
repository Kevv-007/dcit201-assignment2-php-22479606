<?php
declare(strict_types=1);

     //Name: Kevin Asare
     //Student ID: 22479606
     //Question: 2 - Testing the final keyword

require_once 'Product.php';

// Attempt to override the final getSku() method
class FoodItem extends Product
{
    public function getSku(): string
    {
        return "TEST-SKU";
    }
}
