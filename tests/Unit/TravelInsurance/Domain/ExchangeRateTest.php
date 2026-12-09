<?php

declare(strict_types=1);

namespace App\Tests\Unit\TravelInsurance\Domain;

use App\TravelInsurance\Domain\ExchangeRate;
use PHPUnit\Framework\TestCase;

final class ExchangeRateTest extends TestCase
{
    public function testRoundsToFourDecimals(): void
    {
        self::assertSame(91.0482, ExchangeRate::fromFloat(91.04824)->getValue());
    }

    public function testKeepsWholeNumbersIntact(): void
    {
        self::assertSame(80.0, ExchangeRate::fromFloat(80.0)->getValue());
    }

    public function testRoundsHalfUpToFourDecimals(): void
    {
        self::assertSame(1.2346, ExchangeRate::fromFloat(1.23456)->getValue());
    }
}
