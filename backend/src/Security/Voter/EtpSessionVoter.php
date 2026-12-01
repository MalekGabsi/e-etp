<?php

namespace App\Security\Voter;

use App\Entity\Appointment;
use App\Service\Etp\Contract\CurrentProfileProvider;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * ETP_ANIMATE : le professionnel propriétaire du rendez-vous (et professionnel de santé).
 * ETP_PARTICIPATE : un patient inscrit au rendez-vous.
 * Le sujet est toujours l'Appointment Sanomoov.
 */
final class EtpSessionVoter extends Voter
{
    public const ANIMATE = 'ETP_ANIMATE';
    public const PARTICIPATE = 'ETP_PARTICIPATE';

    public function __construct(private readonly CurrentProfileProvider $profiles) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::ANIMATE, self::PARTICIPATE], true) && $subject instanceof Appointment;
    }

    /** @param Appointment $subject */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        if ($token->getUser() === null) {
            return false;
        }
        $profile = $this->profiles->getCurrentProfile();
        if (!$profile->isEnabled()) {
            return false;
        }

        return match ($attribute) {
            self::ANIMATE => $subject->getProfile()?->getId() === $profile->getId()
                && $this->profiles->isHealthcareProvider($profile),
            self::PARTICIPATE => $subject->getPatientAppointments()->exists(
                fn ($k, $pa) => $pa->getProfile()->getId() === $profile->getId()
            ),
            default => false,
        };
    }
}
