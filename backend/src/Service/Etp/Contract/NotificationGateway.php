<?php

namespace App\Service\Etp\Contract;

/** Envoi de notifications multicanales (contrat § 4.3). */
interface NotificationGateway
{
    /** @param int[] $receiverUserIds */
    public function notify(string $eventCode, array $receiverUserIds, array $data = []): void;
}
