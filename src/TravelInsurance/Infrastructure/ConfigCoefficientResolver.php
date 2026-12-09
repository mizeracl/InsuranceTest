<?php

declare(strict_types=1);

namespace App\TravelInsurance\Infrastructure;

use App\TravelInsurance\Domain\CoefficientResolver;
use App\TravelInsurance\Domain\DayCoefficient;
use App\TravelInsurance\Domain\Exception\UnsupportedInsuranceSumException;
use App\TravelInsurance\Domain\InsuranceSum;

/**
 * Resolves the day coefficient from a map configured in services.yaml.
 *
 * Changing the offered sums or their coefficients is a configuration change,
 * not a code change.
 */
final readonly class ConfigCoefficientResolver implements CoefficientResolver
{
    /**
     * @param array<int, float> $coefficients maps an insured sum to its day coefficient
     */
    public function __construct(private array $coefficients)
    {
    }

    public function resolve(InsuranceSum $sum): DayCoefficient
    {
        $value = $sum->getValue();

        if (!array_key_exists($value, $this->coefficients)) {
            throw new UnsupportedInsuranceSumException($value);
        }

        return DayCoefficient::fromFloat((float) $this->coefficients[$value]);
    }
}
