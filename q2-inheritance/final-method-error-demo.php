<?php
declare(strict_types=1);

/*
 * Name: Kingsley Edudzi Gbeve
 * Student ID: 22454428
 * Question: 2 - Inheritance (negative test for final method)
 */

class Product
{
    final public function getSku(): string
    {
        return 'FD-001';
    }
}

class FoodItem extends Product
{
    // This override is deliberately invalid because Product::getSku() is final.
    public function getSku(): string
    {
        return 'FD-002';
    }
}
