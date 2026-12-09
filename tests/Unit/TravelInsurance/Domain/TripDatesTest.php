<?php

declare(strict_types=1);

namespace App\Tests\Unit\TravelInsurance\Domain;

use App\TravelInsurance\Domain\Exception\InvalidTripDatesException;
use App\TravelInsurance\Domain\TripDates;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TripDatesTest extends TestCase
{
    public function testDaysAreInclusive(): void
    {
        $trip = TripDates::fromStrings('2025-10-01', '2025-10-03');

        self::assertSame(3, $trip->getDays());
    }

    public function testSingleDayTripIsAllowed(): void
    {
        $trip = TripDates::fromStrings('2025-10-01', '2025-10-01');

        self::assertSame(1, $trip->getDays());
    }

    public function testStartAfterEndIsRejected(): void
    {
        $this->expectException(InvalidTripDatesException::class);

        TripDates::fromStrings('2025-10-05', '2025-10-03');
    }

    #[DataProvider('invalidDateProvider')]
    public function testInvalidFormatIsRejected(string $start, string $end): void
    {
        $this->expectException(InvalidTripDatesException::class);

        TripDates::fromStrings($start, $end);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function invalidDateProvider(): iterable
    {
        yield 'month out of range' => ['2025-13-45', '2025-10-03'];
        yield 'day out of range' => ['2025-02-30', '2025-10-03'];
        yield 'not a date' => ['not-a-date', '2025-10-03'];
        yield 'missing leading zeros' => ['2025-10-1', '2025-10-03'];
    }
}
