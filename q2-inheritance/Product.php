<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 2

class Product
{
    public function __construct(
        protected string $name,   // protected: child classes can use it
        protected float $price,
        private string $sku       // private: only Product can use it
    ) {
    }

    final public function getSku(): string   // final: cannot be overridden
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->getSku()}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * $percent / 100;
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku); // run Product's setup
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate; // Y-m-d text compares in date order
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", warranty {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageGb}GB storage";
    }
}