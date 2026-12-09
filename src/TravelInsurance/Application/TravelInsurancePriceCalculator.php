<?php

declare(strict_types=1);

namespace App\TravelInsurance\Application;

use App\TravelInsurance\Domain\CoefficientResolver;
use App\TravelInsurance\Domain\Currency;
use App\TravelInsurance\Domain\ExchangeRateProvider;
use App\TravelInsurance\Domain\InsuranceSum;
use App\TravelInsurance\Domain\Price;
use App\TravelInsurance\Domain\TripDates;
use Psr\Clock\ClockInterface;

/**
 * Calculates the price of a travel insurance policy.
 *
 * The formula is isolated here so that it can evolve (extra coefficients and
 * the like) without affecting its callers.
 */
final readonly class TravelInsurancePriceCalculator
{
    public function __construct(
        private CoefficientResolver $coefficientResolver,
        private ExchangeRateProvider $exchangeRateProvider,
        private ClockInterface $clock,
    ) {
    }

    public function calculate(CalculatePriceRequest $request): Price
    {
        $insuranceSum = InsuranceSum::fromInt($request->insuranceSum);
        $tripDates = TripDates::fromStrings($request->startDate, $request->endDate);
        $currency = Currency::fromCode($request->currency);

        $dayCoefficient = $this->coefficientResolver->resolve($insuranceSum);
        $tripDays = $tripDates->getDays();
        $exchangeRate = $this->exchangeRateProvider->getRate($currency, $this->clock->now());

        $totalCostInCurrency = round($dayCoefficient->getValue() * $tripDays, 2);
        $totalCostInRubles = round($totalCostInCurrency * $exchangeRate->getValue(), 2);

        return new Price(
            totalCostInCurrency: $totalCostInCurrency,
            totalCostInRubles: $totalCostInRubles,
            tripDays: $tripDays,
            dayCoefficient: $dayCoefficient->getValue(),
            currencyRate: $exchangeRate->getValue(),
            insuranceSum: $insuranceSum->getValue(),
        );
    }
}
