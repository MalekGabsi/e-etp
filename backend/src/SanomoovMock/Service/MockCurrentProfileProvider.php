<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).

namespace App\SanomoovMock\Service;

use App\Entity\Profile;
use App\Entity\User;
use App\Service\Etp\Contract\CurrentProfileProvider;
use App\Service\Etp\EtpNomenclatures;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

final class MockCurrentProfileProvider implements CurrentProfileProvider
{
    public function __construct(private readonly Security $security) {}

    public function getCurrentProfile(): Profile
    {
        $user = $this->security->getUser();
        if (!$user instanceof User || $user->getProfiles()->isEmpty()) {
            throw new AccessDeniedException('Aucun profil courant.');
        }
        foreach ($user->getProfiles() as $p) {
            if ($p->isCurrentProfile()) {
                return $p;
            }
        }
        return $user->getProfiles()->first();
    }

    public function isHealthcareProvider(Profile $profile): bool
    {
        return $profile->getProfileType()?->getId() === EtpNomenclatures::PROFILE_TYPE_PROVIDER
            && $profile->getIsProfessional();
    }
}
