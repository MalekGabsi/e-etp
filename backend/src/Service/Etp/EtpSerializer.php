<?php

namespace App\Service\Etp;

use App\Entity\Etp\EtpAttempt;
use App\Entity\Etp\EtpProgram;
use App\Entity\Etp\EtpSession;
use App\Entity\Etp\EtpWorkshop;
use App\Entity\Appointment;
use App\Entity\Profile;

/** Transforme les entités en tableaux JSON (une seule place pour le format de sortie). */
final class EtpSerializer
{
    public static function date(?\DateTimeInterface $d): ?string
    {
        return $d ? \DateTimeImmutable::createFromInterface($d)->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z') : null;
    }

    public function program(EtpProgram $p, bool $withWorkshops = false): array
    {
        $out = [
            'id' => $p->getId(),
            'title' => $p->getTitle(),
            'description' => $p->getDescription(),
            'objectives' => $p->getObjectives(),
            'archived' => $p->isArchived(),
            'updatedAt' => self::date($p->getUpdatedAt()),
        ];
        if ($withWorkshops) {
            $out['workshops'] = [];
            foreach ($p->getProgramWorkshops() as $pw) {
                $out['workshops'][] = $this->workshop($pw->getWorkshop());
            }
        }
        return $out;
    }

    public function workshop(EtpWorkshop $w, bool $withActivities = false): array
    {
        $v = $w->getCurrentVersion();
        $out = [
            'id' => $w->getId(),
            'title' => $w->getTitle(),
            'description' => $w->getDescription(),
            'archived' => $w->isArchived(),
            'currentVersion' => $v?->getVersion(),
            'currentVersionId' => $v?->getId(),
            'nbActivities' => $v ? count($v->getActivities()) : 0,
        ];
        if ($withActivities) {
            $out['activities'] = $v?->getActivities() ?? [];
        }
        return $out;
    }

    public function profileName(Profile $p): string
    {
        return trim($p->getUser()->getFirstName() . ' ' . $p->getUser()->getLastName());
    }

    public function appointment(Appointment $a, ?EtpSession $s, bool $withParticipants = false): array
    {
        $out = [
            'id' => $a->getId(),
            'name' => $a->getName(),
            'appDateStart' => self::date($a->getAppDateStart()),
            'appDateEnd' => self::date($a->getAppDateEnd()),
            'nbPlaces' => $a->getNbPlaces(),
            'nbTaken' => $a->getNbTaken(),
            'animator' => $a->getProfile() ? $this->profileName($a->getProfile()) : null,
            'session' => $s ? ['id' => $s->getId(), 'status' => $s->getStatus()] : null,
        ];
        if ($withParticipants) {
            $out['participants'] = [];
            foreach ($a->getPatientAppointments() as $pa) {
                $out['participants'][] = ['profileId' => $pa->getProfile()->getId(), 'name' => $this->profileName($pa->getProfile())];
            }
        }
        return $out;
    }

    public function attempt(EtpAttempt $t, bool $withName): array
    {
        $a = $t->getAnswer();
        return [
            'id' => $t->getId(),
            'activityId' => $t->getActivityId(),
            'round' => $t->getRound(),
            'number' => $t->getNumber(),
            'patientProfileId' => $withName ? $t->getPatientProfile()->getId() : null,
            'patientName' => $withName ? $this->profileName($t->getPatientProfile()) : null,
            'payload' => $a?->getPayload(),
            'summary' => $a?->getSummary(),
            'score' => $a?->getScore(),
            'createdAt' => self::date($t->getCreatedAt()),
        ];
    }
}
