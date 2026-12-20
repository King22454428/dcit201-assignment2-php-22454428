<?php
declare(strict_types=1);

/*
 * Name: Kingsley Edudzi Gbeve
 * Student ID: 22454428
 * Question: 2 - Inheritance
 */

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if (trim($name) === '' || trim($sku) === '' || !is_finite($price) || $price < 0) {
            throw new InvalidArgumentException('Product name and SKU are required, and price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        $summary = sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
        $extra = $this->getAdditionalSummary();

        return $extra === '' ? $summary : $summary . ' | ' . $extra;
    }

    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $this->price -= $this->price * ($percent / 100);
    }

    protected function getAdditionalSummary(): string
    {
        return '';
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
        $this->validateDate($expiryDate);
    }

    public function isExpired(string $today): bool
    {
        $this->validateDate($today);
        return $this->expiryDate < $today;
    }

    protected function getAdditionalSummary(): string
    {
        return 'Expiry date: ' . $this->expiryDate;
    }

    private function validateDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException('Date must use the Y-m-d format.');
        }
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

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
    }

    protected function getAdditionalSummary(): string
    {
        return 'Warranty: ' . $this->warrantyMonths . ' months';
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

        if ($storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than zero.');
        }
    }

    protected function getAdditionalSummary(): string
    {
        return parent::getAdditionalSummary() . ' | Storage: ' . $this->storageGb . ' GB';
    }
}

echo "=== QUESTION 2: CAMPUS SHOP PRODUCTS ===" . PHP_EOL;
$today = '2026-12-20';

$expiredFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-10-15');
$freshFood = new FoodItem('Milo Refill 1kg', 95.00, 'FD-002', '2027-08-30');
$electronic = new ElectronicItem('Wireless Headphones', 450.00, 'EL-010', 12);
$phone = new SmartPhone('Samsung Galaxy A55', 5200.00, 'SP-055', 24, 256);

foreach ([$expiredFood, $freshFood, $electronic, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo 'Jasmine Rice expired? ' . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Milo Refill expired? ' . ($freshFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10.0);
echo 'Smartphone after 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'SmartPhone is a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'SmartPhone direct parent: ' . get_parent_class($phone) . PHP_EOL;
echo 'SmartPhone SKU via public getter: ' . $phone->getSku() . PHP_EOL;
