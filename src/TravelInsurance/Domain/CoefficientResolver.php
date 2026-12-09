<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

use App\TravelInsurance\Domain\Exception\UnsupportedInsuranceSumException;

/**
 * Resolves the day coefficient for a given insured sum.
 *
 * The mapping between sums and coefficients is a business rule that may
 * change, so callers depend on this abstraction rather than on the mapping.
 */
interface CoefficientResolver
{
    /**
     * @throws UnsupportedInsuranceSumException when the sum is not offered
     */
    public function resolve(InsuranceSum $sum): DayCoefficient;
}
