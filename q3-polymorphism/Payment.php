<?php

declare(strict_types=1);

// Name: Sackey Nana Banyin Kwamena
// Student ID: 22468065
// Question: 3

enum Network: string // a fixed list of allowed values
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod // every payment class must have these methods
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/D', $phone)) { // 0 then 9 more digits
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0.");
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01; // 1%
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4); // last 4 only
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025; // 2.5%
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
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
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50; // flat fee
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount); // each object uses its own version

    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($amount + $fee, 2);
}