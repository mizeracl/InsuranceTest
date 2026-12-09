<?php

declare(strict_types=1);

namespace App\TravelInsurance\Infrastructure;

use App\TravelInsurance\Domain\Currency;
use App\TravelInsurance\Domain\ExchangeRate;
use App\TravelInsurance\Domain\Exception\ExchangeRateUnavailableException;
use App\TravelInsurance\Domain\Exception\UnsupportedCurrencyException;
use App\TravelInsurance\Domain\ExchangeRateProvider;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Fetches exchange rates from the Central Bank of Russia daily XML feed.
 */
final readonly class CbrExchangeRateProvider implements ExchangeRateProvider
{
    /**
     * @param list<string> $supportedCurrencies the currency codes this provider can price
     */
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $baseUrl,
        private array $supportedCurrencies,
    ) {
    }

    public function getRate(Currency $currency, \DateTimeImmutable $date): ExchangeRate
    {
        if (!in_array($currency->getCode(), $this->supportedCurrencies, true)) {
            throw new UnsupportedCurrencyException($currency->getCode());
        }

        try {
            $content = $this->httpClient->request('GET', $this->buildUrl($date))->getContent();
        } catch (\Throwable $exception) {
            throw new ExchangeRateUnavailableException($currency->getCode(), $exception);
        }

        return ExchangeRate::fromFloat($this->extractRate($content, $currency));
    }

    private function buildUrl(\DateTimeImmutable $date): string
    {
        return $this->baseUrl.'?date_req='.$date->format('d/m/Y');
    }

    private function extractRate(string $xml, Currency $currency): float
    {
        $document = simplexml_load_string($xml);

        if (false === $document) {
            throw new ExchangeRateUnavailableException($currency->getCode());
        }

        foreach ($document->Valute as $valute) {
            if ((string) $valute->CharCode !== $currency->getCode()) {
                continue;
            }

            return $this->parseValue((string) $valute->Value) / (int) $valute->Nominal;
        }

        throw new ExchangeRateUnavailableException($currency->getCode());
    }

    private function parseValue(string $value): float
    {
        return (float) str_replace(',', '.', trim($value));
    }
}
