<?php

declare(strict_types=1);

namespace App\TravelInsurance\Http;

use App\TravelInsurance\Domain\Exception\TravelInsuranceException;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;

/**
 * Turns errors into JSON responses with a single consistent shape.
 *
 * Domain exceptions carry their own status code. HTTP exceptions raised by the
 * framework, such as request validation failures or malformed JSON, are
 * normalised into the same shape. Propagation is stopped so that the default
 * HTML error page does not override the JSON response.
 */
final class TravelInsuranceExceptionListener
{
    #[AsEventListener(event: 'kernel.exception')]
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if ($exception instanceof TravelInsuranceException) {
            $event->setResponse($this->error($exception->getMessage(), $exception->getStatusCode()));
            $event->stopPropagation();

            return;
        }

        if ($exception instanceof HttpExceptionInterface) {
            $event->setResponse($this->error($this->message($exception), $exception->getStatusCode()));
            $event->stopPropagation();
        }
    }

    private function message(HttpExceptionInterface $exception): string
    {
        if ($exception->getPrevious() instanceof ValidationFailedException) {
            return $this->formatViolations($exception->getPrevious()->getViolations());
        }

        if ('' !== $exception->getMessage()) {
            return $exception->getMessage();
        }

        return Response::$statusTexts[$exception->getStatusCode()] ?? 'Error';
    }

    private function error(string $message, int $status): JsonResponse
    {
        return new JsonResponse(['error' => $message], $status);
    }

    /**
     * @param iterable<\Symfony\Component\Validator\ConstraintViolationInterface> $violations
     */
    private function formatViolations(iterable $violations): string
    {
        $messages = [];

        foreach ($violations as $violation) {
            $messages[] = sprintf('%s: %s', $violation->getPropertyPath(), $violation->getMessage());
        }

        return implode(' ', $messages);
    }
}
