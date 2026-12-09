<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

/**
 * The cost of a single day of coverage for a given insured sum.
 */
final readonly class DayCoefficient
{
    private function __construct(private float $value)
    {
    }

    public static function fromFloat(float $value): self
    {
        return new self($value);
    }

    public function getValue(): float
    {
        return $this->value;
    }
}
