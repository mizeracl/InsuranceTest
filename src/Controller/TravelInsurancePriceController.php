<?php

declare(strict_types=1);

namespace App\Controller;

use App\TravelInsurance\Application\CalculatePriceRequest;
use App\TravelInsurance\Application\TravelInsurancePriceCalculator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final readonly class TravelInsurancePriceController
{
    public function __construct(private TravelInsurancePriceCalculator $calculator)
    {
    }

    #[Route('/api/v1/travel-insurance/price', name: 'travel_insurance_price', methods: ['POST'])]
    public function calculate(#[MapRequestPayload] CalculatePriceRequest $request): JsonResponse
    {
        $response = new JsonResponse();
        $response->setEncodingOptions(JsonResponse::DEFAULT_ENCODING_OPTIONS | JSON_PRESERVE_ZERO_FRACTION);
        $response->setData($this->calculator->calculate($request)->toArray());

        return $response;
    }
}
