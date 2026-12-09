<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

/**
 * The insured sum (the coverage amount) of a travel insurance policy.
 *
 * The value is a plain positive integer. Which sums are actually offered is a
 * business rule owned by CoefficientResolver, not by this value object, so
 * that the allowed set can change without touching the model.
 */
final readonly class InsuranceSum
{
    private function __construct(private int $value)
    {
    }

    public static function fromInt(int $value): self
    {
        return new self($value);
    }

    public function getValue(): int
    {
        return $this->value;
    }
}
