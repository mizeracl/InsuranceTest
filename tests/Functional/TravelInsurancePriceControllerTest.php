<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class TravelInsurancePriceControllerTest extends WebTestCase
{
    public function testCalculatesPrice(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/v1/travel-insurance/price', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'insuranceSum' => 30000,
            'startDate' => '2025-10-01',
            'endDate' => '2025-10-03',
            'currency' => 'EUR',
        ], JSON_THROW_ON_ERROR));

        self::assertResponseStatusCodeSame(200);

        $data = json_decode($client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame(1.8, $data['totalCostInCurrency']);
        self::assertSame(144.0, $data['totalCostInRubles']);
        self::assertSame(3, $data['tripDays']);
        self::assertSame(0.6, $data['dayCoefficient']);
        self::assertSame(80.0, $data['currencyRate']);
        self::assertSame(30000, $data['insuranceSum']);
    }

    public function testRejectsUnsupportedInsuranceSum(): void
    {
        $this->assertErrorResponse(422, [
            'insuranceSum' => 10000,
            'startDate' => '2025-10-01',
            'endDate' => '2025-10-03',
            'currency' => 'EUR',
        ], 'not supported');
    }

    public function testRejectsStartDateAfterEndDate(): void
    {
        $this->assertErrorResponse(422, [
            'insuranceSum' => 30000,
            'startDate' => '2025-10-05',
            'endDate' => '2025-10-03',
            'currency' => 'EUR',
        ], 'must not be after');
    }

    public function testRejectsUnsupportedCurrency(): void
    {
        $this->assertErrorResponse(422, [
            'insuranceSum' => 30000,
            'startDate' => '2025-10-01',
            'endDate' => '2025-10-03',
            'currency' => 'GBP',
        ], 'not supported');
    }

    public function testRejectsMissingField(): void
    {
        $this->assertErrorResponse(422, [
            'insuranceSum' => 30000,
            'startDate' => '2025-10-01',
            'endDate' => '2025-10-03',
        ], 'currency');
    }

    public function testRejectsMalformedJson(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/v1/travel-insurance/price', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], 'not-json');

        self::assertResponseStatusCodeSame(400);
        self::assertJson($client->getResponse()->getContent());
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function assertErrorResponse(int $status, array $payload, string $messageSubstring): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/v1/travel-insurance/price', [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode($payload, JSON_THROW_ON_ERROR));

        self::assertResponseStatusCodeSame($status);

        $data = json_decode($client->getResponse()->getContent(), true, flags: JSON_THROW_ON_ERROR);

        self::assertArrayHasKey('error', $data);
        self::assertStringContainsString($messageSubstring, $data['error']);
    }
}
