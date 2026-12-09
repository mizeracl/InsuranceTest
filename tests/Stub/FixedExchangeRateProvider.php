<?php

declare(strict_types=1);

namespace App\Tests\Stub;

use App\TravelInsurance\Domain\Currency;
use App\TravelInsurance\Domain\Exception\UnsupportedCurrencyException;
use App\TravelInsurance\Domain\ExchangeRate;
use App\TravelInsurance\Domain\ExchangeRateProvider;

/**
 * Returns fixed exchange rates in the test environment, so that tests never
 * depend on the central bank feed.
 */
final readonly class FixedExchangeRateProvider implements ExchangeRateProvider
{
    public function getRate(Currency $currency, \DateTimeImmutable $date): ExchangeRate
    {
        return match ($currency->getCode()) {
            'EUR' => ExchangeRate::fromFloat(80.0),
            'USD' => ExchangeRate::fromFloat(75.0),
            default => throw new UnsupportedCurrencyException($currency->getCode()),
        };
    }
}
