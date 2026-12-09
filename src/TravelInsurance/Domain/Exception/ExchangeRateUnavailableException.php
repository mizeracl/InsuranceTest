<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain\Exception;

use Symfony\Component\HttpFoundation\Response;

final class ExchangeRateUnavailableException extends TravelInsuranceException
{
    public function __construct(string $code, ?\Throwable $previous = null)
    {
        parent::__construct(sprintf('Exchange rate for %s is unavailable.', $code), 0, $previous);
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_BAD_GATEWAY;
    }
}
