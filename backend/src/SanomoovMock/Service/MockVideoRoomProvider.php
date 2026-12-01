<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).

namespace App\SanomoovMock\Service;

use App\Entity\Appointment;
use App\Entity\Profile;
use App\Service\Etp\Contract\VideoRoomAccess;
use App\Service\Etp\Contract\VideoRoomProvider;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/** Salle Jitsi sans jeton (instance publique en dev). Sanomoov fournira la vraie implémentation. */
final class MockVideoRoomProvider implements VideoRoomProvider
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        #[Autowire('%env(JITSI_DOMAIN)%')] private readonly string $domain,
        #[Autowire('%kernel.secret%')] private readonly string $secret,
    ) {}

    public function getAccess(int $appointmentId, Profile $profile): VideoRoomAccess
    {
        $a = $this->em->find(Appointment::class, $appointmentId);
        $room = 'sanomoov-etp-' . $appointmentId . '-' . substr(hash_hmac('sha256', (string) $appointmentId, $this->secret), 0, 10);
        return new VideoRoomAccess(
            $this->domain,
            $room,
            null,
            $a?->getProfile()?->getId() === $profile->getId(),
            new \DateTimeImmutable('+4 hours', new \DateTimeZone('UTC')),
        );
    }
}
