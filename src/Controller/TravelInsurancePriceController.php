<?php

declare(strict_types=1);

namespace App\Controller;

use App\TravelInsurance\Application\CalculatePriceRequest;
use App\TravelInsurance\Application\TravelInsurancePriceCalculator;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class TravelInsurancePriceController
{
    public function __construct(private TravelInsurancePriceCalculator $calculator)
    {
    }

    #[Route('/api/v1/travel-insurance/price', name: 'travel_insurance_price', methods: ['POST'])]
    #[OA\Tag(name: 'Travel Insurance')]
    #[OA\RequestBody(
        description: 'Coverage parameters',
        required: true,
        content: new OA\JsonContent(
            required: ['insuranceSum', 'startDate', 'endDate', 'currency'],
            properties: [
                new OA\Property(property: 'insuranceSum', type: 'integer', description: 'Coverage amount, currently 30000 or 50000', example: 30000),
                new OA\Property(property: 'startDate', type: 'string', format: 'date', description: 'Trip start date, Y-m-d', example: '2025-10-01'),
                new OA\Property(property: 'endDate', type: 'string', format: 'date', description: 'Trip end date, Y-m-d', example: '2025-10-03'),
                new OA\Property(property: 'currency', type: 'string', description: 'Three-letter currency code, currently EUR or USD', example: 'EUR'),
            ],
            type: 'object',
        ),
    )]
    #[OA\Response(
        response: 200,
        description: 'Calculated price',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'totalCostInCurrency', type: 'number', example: 1.8),
                new OA\Property(property: 'totalCostInRubles', type: 'number', example: 144.0),
                new OA\Property(property: 'tripDays', type: 'integer', example: 3),
                new OA\Property(property: 'dayCoefficient', type: 'number', example: 0.6),
                new OA\Property(property: 'currencyRate', type: 'number', example: 80.0),
                new OA\Property(property: 'insuranceSum', type: 'integer', example: 30000),
            ],
            type: 'object',
        ),
    )]
    #[OA\Response(
        response: 422,
        description: 'Invalid input',
        content: new OA\JsonContent(
            properties: [new OA\Property(property: 'error', type: 'string', example: 'Insurance sum 10000 is not supported.')],
            type: 'object',
        ),
    )]
    #[OA\Response(
        response: 502,
        description: 'Exchange rate unavailable',
        content: new OA\JsonContent(
            properties: [new OA\Property(property: 'error', type: 'string', example: 'Exchange rate for EUR is unavailable.')],
            type: 'object',
        ),
    )]
    public function calculate(#[MapRequestPayload] CalculatePriceRequest $request): JsonResponse
    {
        $response = new JsonResponse();
        $response->setEncodingOptions(JsonResponse::DEFAULT_ENCODING_OPTIONS | JSON_PRESERVE_ZERO_FRACTION);
        $response->setData($this->calculator->calculate($request)->toArray());

        return $response;
    }
}
