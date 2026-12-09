<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain\Exception;

/**
 * Base class for every error raised by the travel insurance domain.
 *
 * Subclasses carry an HTTP status code so that the HTTP layer can turn a
 * domain error into a response without knowing each concrete exception.
 */
abstract class TravelInsuranceException extends \RuntimeException
{
    abstract public function getStatusCode(): int;
}
