<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

/**
 * The result of a travel insurance price calculation.
 *
 * Monetary amounts are rounded to two decimal places.
 */
final readonly class Price
{
    public function __construct(
        private float $totalCostInCurrency,
        private float $totalCostInRubles,
        private int $tripDays,
        private float $dayCoefficient,
        private float $currencyRate,
        private int $insuranceSum,
    ) {
    }

    public function getTotalCostInCurrency(): float
    {
        return $this->totalCostInCurrency;
    }

    public function getTotalCostInRubles(): float
    {
        return $this->totalCostInRubles;
    }

    public function getTripDays(): int
    {
        return $this->tripDays;
    }

    public function getDayCoefficient(): float
    {
        return $this->dayCoefficient;
    }

    public function getCurrencyRate(): float
    {
        return $this->currencyRate;
    }

    public function getInsuranceSum(): int
    {
        return $this->insuranceSum;
    }

    /**
     * @return array<string, int|float>
     */
    public function toArray(): array
    {
        return [
            'totalCostInCurrency' => $this->totalCostInCurrency,
            'totalCostInRubles' => $this->totalCostInRubles,
            'tripDays' => $this->tripDays,
            'dayCoefficient' => $this->dayCoefficient,
            'currencyRate' => $this->currencyRate,
            'insuranceSum' => $this->insuranceSum,
        ];
    }
}
