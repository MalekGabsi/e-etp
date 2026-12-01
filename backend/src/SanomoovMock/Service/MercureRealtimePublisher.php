<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).

namespace App\SanomoovMock\Service;

use App\Service\Etp\Contract\RealtimePublisher;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

final class MercureRealtimePublisher implements RealtimePublisher
{
    public function __construct(private readonly HubInterface $hub, private readonly LoggerInterface $logger) {}

    public function publish(array $topics, string $eventType, array $payload): void
    {
        try {
            $this->hub->publish(new Update($topics, json_encode(['type' => $eventType] + $payload, \JSON_THROW_ON_ERROR)));
        } catch (\Throwable $e) {
            // Le hub injoignable ne doit pas faire échouer l'action : les clients relisent aussi périodiquement.
            $this->logger->warning('[etp] publication Mercure impossible : ' . $e->getMessage());
        }
    }
}
