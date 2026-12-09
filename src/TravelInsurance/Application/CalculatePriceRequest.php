<?php

declare(strict_types=1);

namespace App\TravelInsurance\Application;

use Symfony\Component\Validator\Constraints as Assert;

/**
 * Input of the price calculation endpoint.
 *
 * The format of the fields is validated here, at the HTTP boundary. Business
 * rules such as the allowed sums or the order of the dates live in the domain
 * layer.
 */
final readonly class CalculatePriceRequest
{
    public function __construct(
        #[Assert\NotBlank(message: 'Insurance sum is required.')]
        #[Assert\Positive(message: 'Insurance sum must be a positive integer.')]
        public int $insuranceSum,
        #[Assert\NotBlank(message: 'Start date is required.')]
        public string $startDate,
        #[Assert\NotBlank(message: 'End date is required.')]
        public string $endDate,
        #[Assert\NotBlank(message: 'Currency is required.')]
        #[Assert\Length(exactly: 3, exactMessage: 'Currency must be a 3-letter code.')]
        public string $currency,
    ) {
    }
}
