<?php

declare(strict_types=1);

namespace App\Tests\Unit\TravelInsurance\Domain;

use App\TravelInsurance\Domain\Currency;
use App\TravelInsurance\Domain\Exception\InvalidCurrencyException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CurrencyTest extends TestCase
{
    public function testNormalisesToUppercase(): void
    {
        self::assertSame('EUR', Currency::fromCode('eur')->getCode());
    }

    public function testTrimsSurroundingWhitespace(): void
    {
        self::assertSame('USD', Currency::fromCode('  usd ')->getCode());
    }

    #[DataProvider('invalidCodeProvider')]
    public function testRejectsInvalidCode(string $code): void
    {
        $this->expectException(InvalidCurrencyException::class);

        Currency::fromCode($code);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidCodeProvider(): iterable
    {
        yield 'too short' => ['EU'];
        yield 'too long' => ['EURO'];
        yield 'contains digits' => ['E1R'];
        yield 'empty' => [''];
    }
}
