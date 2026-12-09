<?php

declare(strict_types=1);

namespace App\Tests\Unit\TravelInsurance\Infrastructure;

use App\TravelInsurance\Domain\Exception\UnsupportedInsuranceSumException;
use App\TravelInsurance\Domain\InsuranceSum;
use App\TravelInsurance\Infrastructure\ConfigCoefficientResolver;
use PHPUnit\Framework\TestCase;

final class ConfigCoefficientResolverTest extends TestCase
{
    public function testResolvesKnownSum(): void
    {
        $resolver = new ConfigCoefficientResolver([30000 => 0.6, 50000 => 0.8]);

        self::assertSame(0.6, $resolver->resolve(InsuranceSum::fromInt(30000))->getValue());
        self::assertSame(0.8, $resolver->resolve(InsuranceSum::fromInt(50000))->getValue());
    }

    public function testRejectsUnknownSum(): void
    {
        $resolver = new ConfigCoefficientResolver([30000 => 0.6, 50000 => 0.8]);

        $this->expectException(UnsupportedInsuranceSumException::class);

        $resolver->resolve(InsuranceSum::fromInt(10000));
    }
}
