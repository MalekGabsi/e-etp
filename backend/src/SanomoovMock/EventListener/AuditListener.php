<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).
// Remplit les colonnes d'audit (TimestampableTrait, UserTraceableTrait) des tables etp_*.

namespace App\SanomoovMock\EventListener;

use App\Service\Etp\Contract\CurrentProfileProvider;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;

#[AsDoctrineListener(event: Events::prePersist)]
#[AsDoctrineListener(event: Events::preUpdate)]
final class AuditListener
{
    public function __construct(private readonly CurrentProfileProvider $profiles) {}

    public function prePersist(PrePersistEventArgs $args): void
    {
        $e = $args->getObject();
        $now = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
        if (method_exists($e, 'setCreatedAt')) {
            $e->setCreatedAt($now);
            $e->setUpdatedAt($now);
        }
        if (method_exists($e, 'setCreatedByProfile') && $e->getCreatedByProfile() === null) {
            $p = $this->profile();
            $e->setCreatedByProfile($p);
            $e->setUpdatedByProfile($p);
        }
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $e = $args->getObject();
        if (method_exists($e, 'setUpdatedAt')) {
            $e->setUpdatedAt(new \DateTimeImmutable('now', new \DateTimeZone('UTC')));
        }
        if (method_exists($e, 'setUpdatedByProfile') && ($p = $this->profile())) {
            $e->setUpdatedByProfile($p);
        }
    }

    private function profile(): ?\App\Entity\Profile
    {
        try {
            return $this->profiles->getCurrentProfile();
        } catch (\Throwable) {
            return null; // fixtures, commandes
        }
    }
}
