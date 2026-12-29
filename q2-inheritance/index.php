<?php
declare(strict_types=1);

// Name: Hasana Issah
// Student ID: 22490209
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * ($percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}

// ---------- Testing ----------
echo "=== Q2: Inheritance ===\n";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-31");
$milk = new FoodItem("Milk 1L", 18.50, "FD-002", "2026-01-15");
$tv = new ElectronicItem("LED TV 32\"", 2500.00, "EL-001", 24);
$phone = new SmartPhone("Samsung Galaxy A15", 1800.00, "EL-002", 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-06-01";
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";
echo "SmartPhone grandparent class: " . get_parent_class(get_parent_class($phone)) . "\n";