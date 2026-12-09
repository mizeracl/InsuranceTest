<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain\Exception;

use Symfony\Component\HttpFoundation\Response;

final class UnsupportedInsuranceSumException extends TravelInsuranceException
{
    public function __construct(int $sum)
    {
        parent::__construct(sprintf('Insurance sum %d is not supported.', $sum));
    }

    public function getStatusCode(): int
    {
        return Response::HTTP_UNPROCESSABLE_ENTITY;
    }
}
