<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/** Erreurs des routes /api/etp au format Sanomoov : { "message": … } + bon code HTTP. */
#[AsEventListener]
final class EtpExceptionListener
{
    public function __invoke(ExceptionEvent $event): void
    {
        if (!str_starts_with($event->getRequest()->getPathInfo(), '/api/etp')) {
            return;
        }
        $e = $event->getThrowable();
        [$code, $message] = match (true) {
            $e instanceof AccessDeniedException => [403, 'Accès refusé.'],
            $e instanceof HttpExceptionInterface => [$e->getStatusCode(), $e->getStatusCode() === 404 ? 'Ressource introuvable.' : $e->getMessage()],
            $e instanceof \InvalidArgumentException => [400, $e->getMessage()],
            $e instanceof \DomainException => [409, $e->getMessage()],
            default => null,
        } ?? [500, 'Erreur interne.'];
        if ($code === 403 && $e instanceof HttpExceptionInterface) {
            $message = 'Accès refusé.';
        }
        $event->setResponse(new JsonResponse(['message' => $message], $code));
    }
}
