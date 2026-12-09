<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain\Exception;

use Symfony\Component\HttpFoundation\Response;

final class UnsupportedCurrencyException extends TravelInsuranceException
{
    public function __construct(string $code)
    {
        parent::__construct(sprintf('Currency %s is not supported.', $code));
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_UNPROCESSABLE_ENTITY;
    }
}
