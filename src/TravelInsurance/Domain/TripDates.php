<?php

declare(strict_types=1);

namespace App\TravelInsurance\Domain;

use App\TravelInsurance\Domain\Exception\InvalidTripDatesException;

/**
 * The start and end date of a trip, both inclusive.
 *
 * A trip may last a single day, in which case the two dates are equal.
 */
final readonly class TripDates
{
    private function __construct(
        private \DateTimeImmutable $start,
        private \DateTimeImmutable $end,
    ) {
    }

    public static function fromStrings(string $start, string $end): self
    {
        $startDate = self::parse($start, 'start date');
        $endDate = self::parse($end, 'end date');

        if ($startDate > $endDate) {
            throw new InvalidTripDatesException(sprintf(
                'Start date %s must not be after end date %s.',
                $start,
                $end,
            ));
        }

        return new self($startDate, $endDate);
    }

    public function getDays(): int
    {
        return $this->start->diff($this->end)->days + 1;
    }

    private static function parse(string $value, string $label): \DateTimeImmutable
    {
        if (1 !== preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            throw new InvalidTripDatesException(sprintf(
                'Invalid %s %s: expected the format Y-m-d.',
                $label,
                $value,
            ));
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = \DateTimeImmutable::getLastErrors();

        if (false === $date || (false !== $errors && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            throw new InvalidTripDatesException(sprintf(
                'Invalid %s %s: expected the format Y-m-d.',
                $label,
                $value,
            ));
        }

        return $date;
    }
}
