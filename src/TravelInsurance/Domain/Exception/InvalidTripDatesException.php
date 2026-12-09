<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain\Exception;

use Symfony\Component\HttpFoundation\Response;

final class InvalidTripDatesException extends TravelInsuranceException
{
    public function getStatusCode(): int
    {
        return Response::HTTP_UNPROCESSABLE_ENTITY;
    }
}
