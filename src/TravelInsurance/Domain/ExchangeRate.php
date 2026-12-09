<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

/**
 * The exchange rate of a currency, stored rounded to four decimal places.
 */
final readonly class ExchangeRate
{
    private function __construct(private float $value)
    {
    }

    public static function fromFloat(float $value): self
    {
        return new self(round($value, 4));
    }

    public function getValue(): float
    {
        return $this->value;
    }
}
