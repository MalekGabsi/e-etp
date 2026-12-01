<?php

namespace App\Service\Etp\Contract;

final class VideoRoomAccess
{
    public function __construct(
        public readonly string $domain,
        public readonly string $roomName,
        public readonly ?string $jwt,
        public readonly bool $moderator,
        public readonly \DateTimeImmutable $validUntil,
    ) {}

    public function toArray(): array
    {
        return [
            'domain' => $this->domain,
            'roomName' => $this->roomName,
            'jwt' => $this->jwt,
            'moderator' => $this->moderator,
            'validUntil' => $this->validUntil->format(\DATE_ATOM),
        ];
    }
}
