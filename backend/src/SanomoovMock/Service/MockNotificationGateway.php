<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).

namespace App\SanomoovMock\Service;

use App\Service\Etp\Contract\NotificationGateway;
use Psr\Log\LoggerInterface;

final class MockNotificationGateway implements NotificationGateway
{
    public function __construct(private readonly LoggerInterface $logger) {}

    public function notify(string $eventCode, array $receiverUserIds, array $data = []): void
    {
        $this->logger->info('[etp] notification simulée', ['code' => $eventCode, 'to' => $receiverUserIds, 'data' => $data]);
    }
}
