<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

use App\TravelInsurance\Domain\Exception\InvalidCurrencyException;

/**
 * A three-letter currency code, for example EUR or USD.
 */
final readonly class Currency
{
    private function __construct(private string $code)
    {
    }

    public static function fromCode(string $code): self
    {
        $normalized = strtoupper(trim($code));

        if (1 !== preg_match('/^[A-Z]{3}$/', $normalized)) {
            throw new InvalidCurrencyException($code);
        }

        return new self($normalized);
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function equals(self $other): bool
    {
        return $this->code === $other->code;
    }
}
