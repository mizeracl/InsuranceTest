<?php

declare(strict_types=1);

namespace App\Tests\Unit\TravelInsurance\Infrastructure;

use App\TravelInsurance\Domain\Currency;
use App\TravelInsurance\Domain\Exception\ExchangeRateUnavailableException;
use App\TravelInsurance\Domain\Exception\UnsupportedCurrencyException;
use App\TravelInsurance\Infrastructure\CbrExchangeRateProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class CbrExchangeRateProviderTest extends TestCase
{
    private const BASE_URL = 'https://example.test/xml';

    public function testReturnsRateForSupportedCurrency(): void
    {
        $provider = $this->providerWithResponse($this->xml([
            $this->valute('EUR', 1, '91,0482'),
            $this->valute('USD', 1, '82,5000'),
        ]));

        $rate = $provider->getRate(Currency::fromCode('EUR'), new \DateTimeImmutable('2026-12-09'));

        self::assertSame(91.0482, $rate->getValue());
    }

    public function testDividesByNominal(): void
    {
        $provider = $this->providerWithResponse($this->xml([
            $this->valute('JPY', 100, '9123,45'),
        ]));

        $rate = $provider->getRate(Currency::fromCode('JPY'), new \DateTimeImmutable('2026-12-09'));

        self::assertSame(91.2345, $rate->getValue());
    }

    public function testRejectsUnsupportedCurrencyWithoutRequestingTheFeed(): void
    {
        $httpClient = new MockHttpClient();
        $provider = new CbrExchangeRateProvider($httpClient, self::BASE_URL, ['EUR', 'USD']);

        $this->expectException(UnsupportedCurrencyException::class);

        $provider->getRate(Currency::fromCode('GBP'), new \DateTimeImmutable('2026-12-09'));

        self::assertSame(0, $httpClient->getRequestsCount());
    }

    public function testThrowsWhenTheFeedIsUnavailable(): void
    {
        $provider = $this->providerWithResponse(new MockResponse('server error', ['http_code' => 500]));

        $this->expectException(ExchangeRateUnavailableException::class);

        $provider->getRate(Currency::fromCode('EUR'), new \DateTimeImmutable('2026-12-09'));
    }

    public function testThrowsWhenTheCurrencyIsMissingFromTheFeed(): void
    {
        $provider = $this->providerWithResponse($this->xml([
            $this->valute('USD', 1, '82,5000'),
        ]));

        $this->expectException(ExchangeRateUnavailableException::class);

        $provider->getRate(Currency::fromCode('EUR'), new \DateTimeImmutable('2026-12-09'));
    }

    private function providerWithResponse(MockResponse $response): CbrExchangeRateProvider
    {
        $httpClient = new MockHttpClient([$response]);

        return new CbrExchangeRateProvider($httpClient, self::BASE_URL, ['EUR', 'USD', 'JPY']);
    }

    /**
     * @param list<string> $valutes
     */
    private function xml(array $valutes): MockResponse
    {
        return new MockResponse(
            '<?xml version="1.0" encoding="windows-1251"?>'
            .'<ValCurs Date="09.12.2026" name="Foreign Currency Market">'
            .implode('', $valutes)
            .'</ValCurs>',
        );
    }

    private function valute(string $code, int $nominal, string $value): string
    {
        return sprintf(
            '<Valute ID="%1$s"><NumCode>1</NumCode><CharCode>%1$s</CharCode><Nominal>%2$d</Nominal><Value>%3$s</Value></Valute>',
            $code,
            $nominal,
            $value,
        );
    }
}
