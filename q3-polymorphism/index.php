<?php
declare(strict_types=1);

/*
 * Name: Kingsley Edudzi Gbeve
 * Student ID: 22454428
 * Question: 3 - Polymorphism
 */

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return sprintf('Mobile Money (%s, %s***%s)', $this->network->value, substr($this->phone, 0, 3), substr($this->phone, -2));
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    private string $lastFourDigits;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D+/', '', $cardNumber) ?? '';

        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must contain at least four digits.');
        }

        $this->lastFourDigits = substr($digits, -4);
    }

    public function getName(): string
    {
        return 'Card ending ' . $this->lastFourDigits;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    if (!is_finite($amount) || $amount < 0) {
        throw new InvalidArgumentException('Checkout amount cannot be negative.');
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "=== QUESTION 3: CHECKOUT PAYMENT METHODS ===" . PHP_EOL;
$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 4242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo 'Total of all fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid mobile money test: ' . $exception->getMessage() . PHP_EOL;
}
