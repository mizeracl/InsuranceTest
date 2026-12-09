<?php

declare(strict_types=1);

namespace App\Tests\Unit\TravelInsurance\Application;

use App\TravelInsurance\Application\CalculatePriceRequest;
use App\TravelInsurance\Application\TravelInsurancePriceCalculator;
use App\TravelInsurance\Domain\CoefficientResolver;
use App\TravelInsurance\Domain\Currency;
use App\TravelInsurance\Domain\DayCoefficient;
use App\TravelInsurance\Domain\ExchangeRate;
use App\TravelInsurance\Domain\ExchangeRateProvider;
use App\TravelInsurance\Domain\Exception\ExchangeRateUnavailableException;
use App\TravelInsurance\Domain\Exception\UnsupportedInsuranceSumException;
use App\TravelInsurance\Domain\InsuranceSum;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

final class TravelInsurancePriceCalculatorTest extends TestCase
{
    public function testCalculatesThePriceFromTheAssignmentExample(): void
    {
        $calculator = new TravelInsurancePriceCalculator(
            $this->coefficientResolver(0.6),
            $this->exchangeRateProvider(80.0),
            new MockClock('2026-12-09'),
        );

        $price = $calculator->calculate($this->request(30000, '2025-10-01', '2025-10-03', 'EUR'));

        self::assertSame(1.8, $price->getTotalCostInCurrency());
        self::assertSame(144.0, $price->getTotalCostInRubles());
        self::assertSame(3, $price->getTripDays());
        self::assertSame(0.6, $price->getDayCoefficient());
        self::assertSame(80.0, $price->getCurrencyRate());
        self::assertSame(30000, $price->getInsuranceSum());
    }

    public function testSingleDayTripCostsOneCoefficient(): void
    {
        $calculator = new TravelInsurancePriceCalculator(
            $this->coefficientResolver(0.8),
            $this->exchangeRateProvider(75.0),
            new MockClock('2026-12-09'),
        );

        $price = $calculator->calculate($this->request(50000, '2025-10-01', '2025-10-01', 'USD'));

        self::assertSame(0.8, $price->getTotalCostInCurrency());
        self::assertSame(60.0, $price->getTotalCostInRubles());
        self::assertSame(1, $price->getTripDays());
    }

    public function testRoundsMoneyToTwoDecimals(): void
    {
        $calculator = new TravelInsurancePriceCalculator(
            $this->coefficientResolver(0.6),
            $this->exchangeRateProvider(80.1234),
            new MockClock('2026-12-09'),
        );

        $price = $calculator->calculate($this->request(30000, '2025-10-01', '2025-10-03', 'EUR'));

        self::assertSame(1.8, $price->getTotalCostInCurrency());
        self::assertSame(144.22, $price->getTotalCostInRubles());
    }

    public function testPropagatesUnsupportedInsuranceSum(): void
    {
        $resolver = $this->createStub(CoefficientResolver::class);
        $resolver->method('resolve')->willThrowException(new UnsupportedInsuranceSumException(10000));

        $calculator = new TravelInsurancePriceCalculator(
            $resolver,
            $this->exchangeRateProvider(80.0),
            new MockClock('2026-12-09'),
        );

        $this->expectException(UnsupportedInsuranceSumException::class);

        $calculator->calculate($this->request(10000, '2025-10-01', '2025-10-03', 'EUR'));
    }

    public function testPropagatesExchangeRateFailure(): void
    {
        $provider = $this->createStub(ExchangeRateProvider::class);
        $provider->method('getRate')->willThrowException(new ExchangeRateUnavailableException('EUR'));

        $calculator = new TravelInsurancePriceCalculator(
            $this->coefficientResolver(0.6),
            $provider,
            new MockClock('2026-12-09'),
        );

        $this->expectException(ExchangeRateUnavailableException::class);

        $calculator->calculate($this->request(30000, '2025-10-01', '2025-10-03', 'EUR'));
    }

    private function coefficientResolver(float $coefficient): CoefficientResolver
    {
        return new class ($coefficient) implements CoefficientResolver {
            public function __construct(private readonly float $coefficient)
            {
            }

            public function resolve(InsuranceSum $sum): DayCoefficient
            {
                return DayCoefficient::fromFloat($this->coefficient);
            }
        };
    }

    private function exchangeRateProvider(float $rate): ExchangeRateProvider
    {
        return new class ($rate) implements ExchangeRateProvider {
            public function __construct(private readonly float $rate)
            {
            }

            public function getRate(Currency $currency, \DateTimeImmutable $date): ExchangeRate
            {
                return ExchangeRate::fromFloat($this->rate);
            }
        };
    }

    private function request(int $sum, string $start, string $end, string $currency): CalculatePriceRequest
    {
        return new CalculatePriceRequest($sum, $start, $end, $currency);
    }
}
