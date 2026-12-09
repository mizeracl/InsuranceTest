<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

use App\TravelInsurance\Domain\Exception\ExchangeRateUnavailableException;
use App\TravelInsurance\Domain\Exception\UnsupportedCurrencyException;

/**
 * Provides exchange rates for a currency on a given date.
 *
 * A separate abstraction lets the rate source change (central bank, cache,
 * another API) without changing the calculation.
 */
interface ExchangeRateProvider
{
    /**
     * @throws UnsupportedCurrencyException when the currency is not offered
     * @throws ExchangeRateUnavailableException when the rate cannot be obtained
     */
    public function getRate(Currency $currency, \DateTimeImmutable $date): ExchangeRate;
}
