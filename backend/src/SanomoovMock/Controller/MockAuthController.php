<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).

namespace App\SanomoovMock\Controller;

use App\Entity\Profile;
use App\Entity\User;
use App\Service\Etp\Contract\CurrentProfileProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class MockAuthController extends AbstractController
{
    /** Forme simplifiée de GET /api/get-current-user : à aligner sur le document 02 § 5 de Sanomoov. */
    #[Route('/api/get-current-user', name: 'get-current-user', methods: ['GET'])]
    public function currentUser(CurrentProfileProvider $profiles): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        $current = $profiles->getCurrentProfile();
        $map = fn (Profile $p) => [
            'id' => $p->getId(),
            'profileType' => ['id' => $p->getProfileType()->getId(), 'label' => $p->getProfileType()->getLabel()],
            'establishment' => $p->getEstablishment()
                ? ['id' => $p->getEstablishment()->getId(), 'denomination' => $p->getEstablishment()->getDenomination()]
                : null,
            'isAdministrator' => $p->getIsAdministrator(),
            'isPartnerEstablishment' => $p->getIsPartnerEstablishment(),
            'isHealthcareProvider' => $profiles->isHealthcareProvider($p),
            'currentProfile' => $p->isCurrentProfile(),
        ];

        return new JsonResponse(['status' => 'success', 'data' => [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'profiles' => array_map($map, $user->getProfiles()->toArray()),
            'profile' => $map($current),
        ]]);
    }
}
