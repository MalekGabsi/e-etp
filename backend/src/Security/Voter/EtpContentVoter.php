<?php

namespace App\Security\Voter;

use App\Entity\Etp\EtpProgram;
use App\Entity\Etp\EtpWorkshop;
use App\Service\Etp\Contract\CurrentProfileProvider;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * ETP_CONTENT_CREATE (sujet null) : un professionnel de santé.
 * ETP_CONTENT_VIEW / ETP_CONTENT_EDIT : professionnel de santé du même établissement
 * (ou créateur, s'il n'a pas d'établissement). À confirmer avec Sanomoov (question ouverte n° 5).
 */
final class EtpContentVoter extends Voter
{
    public const CREATE = 'ETP_CONTENT_CREATE';
    public const VIEW = 'ETP_CONTENT_VIEW';
    public const EDIT = 'ETP_CONTENT_EDIT';

    public function __construct(private readonly CurrentProfileProvider $profiles) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        if ($attribute === self::CREATE) {
            return $subject === null;
        }
        return in_array($attribute, [self::VIEW, self::EDIT], true)
            && ($subject instanceof EtpProgram || $subject instanceof EtpWorkshop);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        if ($token->getUser() === null) {
            return false;
        }
        $profile = $this->profiles->getCurrentProfile();
        if (!$profile->isEnabled() || !$this->profiles->isHealthcareProvider($profile)) {
            return false;
        }
        if ($attribute === self::CREATE) {
            return true;
        }
        /** @var EtpProgram|EtpWorkshop $subject */
        $est = $subject->getEstablishment();
        if ($est !== null) {
            return $profile->getEstablishment()?->getId() === $est->getId();
        }
        return $subject->getCreatedByProfile()?->getId() === $profile->getId();
    }
}
