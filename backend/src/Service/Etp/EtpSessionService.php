<?php

namespace App\Service\Etp;

use App\Entity\Appointment;
use App\Entity\Etp\EtpAnswer;
use App\Entity\Etp\EtpAttempt;
use App\Entity\Etp\EtpSession;
use App\Entity\Etp\EtpWorkshopVersion;
use App\Entity\Profile;
use App\Service\Etp\Activity\ActivityRegistry;
use App\Service\Etp\Contract\RealtimePublisher;
use Doctrine\ORM\EntityManagerInterface;

/** Logique d'une séance en direct. Les droits sont vérifiés en amont par EtpSessionVoter. */
final class EtpSessionService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly ActivityRegistry $activities,
        private readonly RealtimePublisher $realtime,
        private readonly EtpSerializer $serializer,
    ) {}

    public static function topic(EtpSession $s): string
    {
        return 'etp/sessions/' . $s->getId();
    }

    public function findByAppointment(Appointment $a): ?EtpSession
    {
        return $this->em->getRepository(EtpSession::class)->findOneBy(['appointment' => $a]);
    }

    public function start(Appointment $a, EtpWorkshopVersion $v): EtpSession
    {
        if ($a->getAct()?->getActSubType()?->getId() !== EtpNomenclatures::ACT_SUB_TYPE_ETP) {
            throw new \DomainException('Ce rendez-vous n\'est pas un acte ETP.');
        }
        if ($this->findByAppointment($a)) {
            throw new \DomainException('La séance a déjà été démarrée.');
        }
        $s = new EtpSession($a, $v, $v->getActivities());
        $this->em->persist($s);
        $this->em->flush();
        return $s;
    }

    public function launch(EtpSession $s, string $activityId, string $mode): void
    {
        $this->assertLive($s);
        if (!$s->findActivity($activityId)) {
            throw new \InvalidArgumentException('Activité inconnue dans cette séance.');
        }
        if (!in_array($mode, [EtpSession::MODE_SEND, EtpSession::MODE_DISPLAY], true)) {
            throw new \InvalidArgumentException('Mode invalide.');
        }
        $s->launch($activityId, $mode);
        $this->em->flush();
        $this->notifyChange($s, 'activity.launched');
    }

    public function stop(EtpSession $s): void
    {
        $this->assertLive($s);
        $s->stop();
        $this->em->flush();
        $this->notifyChange($s, 'activity.stopped');
    }

    public function share(EtpSession $s, array $texts): void
    {
        $this->assertLive($s);
        $s->setSharedResults($texts);
        $this->em->flush();
        $this->notifyChange($s, 'results.shared');
    }

    public function end(EtpSession $s): void
    {
        $this->assertLive($s);
        $s->end();
        $this->em->flush();
        $this->notifyChange($s, 'session.ended');
    }

    /** Enregistre une réponse patient. Idempotent sur clientId. */
    public function submit(EtpSession $s, Profile $patient, string $clientId, array $payload): EtpAttempt
    {
        $repo = $this->em->getRepository(EtpAttempt::class);
        $existing = $repo->findOneBy(['clientId' => $clientId]);
        if ($existing) {
            if ($existing->getPatientProfile() !== $patient || $existing->getSession() !== $s) {
                throw new \InvalidArgumentException('Identifiant de réponse déjà utilisé.');
            }
            return $existing;
        }
        $this->assertLive($s);
        $activityId = $s->getActiveActivityId();
        if ($activityId === null || $s->getMode() !== EtpSession::MODE_SEND) {
            throw new \DomainException('Aucune activité ouverte aux réponses.');
        }
        $activity = $s->findActivity($activityId);
        $result = $this->activities->get($activity['type'])->evaluate($activity, $payload);

        $number = 1 + $repo->count([
            'session' => $s, 'patientProfile' => $patient, 'activityId' => $activityId, 'round' => $s->getRound(),
        ]);
        $attempt = new EtpAttempt($clientId, $s, $patient, $activityId, $s->getRound(), $number);
        $attempt->setAnswer(new EtpAnswer($attempt, $payload, $result['summary'], $result['score']));
        $this->em->persist($attempt);
        $this->em->flush();
        $this->notifyChange($s, 'answer.received');
        return $attempt;
    }

    /** Vue du pro : tout le déroulé, avec les réponses nominatives de la manche en cours. */
    public function proView(EtpSession $s): array
    {
        $answers = [];
        if ($s->getActiveActivityId()) {
            $attempts = $this->em->getRepository(EtpAttempt::class)->findBy(
                ['session' => $s, 'activityId' => $s->getActiveActivityId(), 'round' => $s->getRound()],
                ['id' => 'ASC'],
            );
            // On garde la dernière tentative de chaque patient.
            $last = [];
            foreach ($attempts as $t) {
                $last[$t->getPatientProfile()->getId()] = $t;
            }
            $answers = array_map(fn ($t) => $this->serializer->attempt($t, true), array_values($last));
        }
        $participants = [];
        foreach ($s->getAppointment()->getPatientAppointments() as $pa) {
            $participants[] = ['profileId' => $pa->getProfile()->getId(), 'name' => $this->serializer->profileName($pa->getProfile())];
        }
        return $this->baseView($s) + [
            'activities' => $s->getSnapshot(),
            'participants' => $participants,
            'answers' => $answers,
        ];
    }

    /**
     * Résultats complets d'une séance pour le professionnel (après ou pendant la séance) :
     * toutes les activités figées, les inscrits et toutes les tentatives, nominatives.
     * C'est la base de ce qui serait versé au dossier patient dans Sanomoov.
     */
    public function results(EtpSession $s): array
    {
        $attempts = $this->em->getRepository(EtpAttempt::class)->findBy(['session' => $s], ['id' => 'ASC']);
        $participants = [];
        foreach ($s->getAppointment()->getPatientAppointments() as $pa) {
            $participants[] = ['profileId' => $pa->getProfile()->getId(), 'name' => $this->serializer->profileName($pa->getProfile())];
        }
        return $this->baseView($s) + [
            'endedAt' => EtpSerializer::date($s->getEndedAt()),
            'startedAt' => EtpSerializer::date($s->getCreatedAt()),
            'activities' => $s->getSnapshot(),
            'participants' => $participants,
            'attempts' => array_map(fn ($t) => $this->serializer->attempt($t, true), $attempts),
        ];
    }

    /** Vue du patient : uniquement l'activité active, sans correction, et ses propres réponses. */
    public function patientView(EtpSession $s, Profile $patient): array
    {
        $active = null;
        $mine = [];
        if ($s->getActiveActivityId() && $s->getMode() === EtpSession::MODE_SEND) {
            $a = $s->findActivity($s->getActiveActivityId());
            $active = $this->activities->get($a['type'])->forPatient($a);
            $attempts = $this->em->getRepository(EtpAttempt::class)->findBy(
                ['session' => $s, 'patientProfile' => $patient, 'activityId' => $a['id'], 'round' => $s->getRound()],
                ['id' => 'ASC'],
            );
            $mine = array_map(fn ($t) => $this->serializer->attempt($t, false), $attempts);
        }
        return $this->baseView($s) + ['activeActivity' => $active, 'myAnswers' => $mine];
    }

    private function baseView(EtpSession $s): array
    {
        return [
            'id' => $s->getId(),
            'appointmentId' => $s->getAppointment()->getId(),
            'title' => $s->getAppointment()->getName(),
            'workshopTitle' => $s->getWorkshopVersion()->getWorkshop()->getTitle(),
            'workshopVersion' => $s->getWorkshopVersion()->getVersion(),
            'status' => $s->getStatus(),
            'activeActivityId' => $s->getActiveActivityId(),
            'mode' => $s->getMode(),
            'round' => $s->getRound(),
            'sharedResults' => $s->getSharedResults(),
            'topic' => self::topic($s),
        ];
    }

    private function assertLive(EtpSession $s): void
    {
        if (!$s->isLive()) {
            throw new \DomainException('La séance est terminée.');
        }
    }

    /** L'événement ne contient aucune donnée de santé : les clients relisent via l'API sécurisée. */
    private function notifyChange(EtpSession $s, string $event): void
    {
        $this->realtime->publish([self::topic($s)], $event, ['sessionId' => $s->getId(), 'round' => $s->getRound()]);
    }
}
