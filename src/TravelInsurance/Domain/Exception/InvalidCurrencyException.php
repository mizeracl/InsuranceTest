<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain\Exception;

use Symfony\Component\HttpFoundation\Response;

final class InvalidCurrencyException extends TravelInsuranceException
{
    public function __construct(string $code)
    {
        parent::__construct(sprintf('Currency code %s is invalid: expected a 3-letter code.', $code));
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_UNPROCESSABLE_ENTITY;
    }
}
