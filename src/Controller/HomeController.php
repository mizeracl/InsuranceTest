<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

final readonly class HomeController
{
    /**
     * @param list<string>   $currencies
     * @param array<int, float> $coefficients
     */
    public function __construct(
        private Environment $twig,
        #[Autowire('%app.travel_insurance.currencies%')]
        private array $currencies,
        #[Autowire('%app.travel_insurance.coefficients%')]
        private array $coefficients,
    ) {
    }

    #[Route('/', name: 'home', methods: ['GET'])]
    public function index(): Response
    {
        return new Response($this->twig->render('form.html.twig', [
            'currencies' => $this->currencies,
            'coefficients' => $this->coefficients,
        ]));
    }
}
