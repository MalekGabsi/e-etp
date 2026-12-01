<?php

namespace App\Service\Etp\Contract;

/** Publication d'événements temps réel (contrat § 4.3). */
interface RealtimePublisher
{
    /** @param string[] $topics */
    public function publish(array $topics, string $eventType, array $payload): void;
}
