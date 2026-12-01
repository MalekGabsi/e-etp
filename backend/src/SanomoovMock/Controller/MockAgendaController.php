<?php

// SIMULATION Sanomoov — à supprimer à l'intégration.
// Dans Sanomoov, le professionnel crée ses rendez-vous dans l'agenda existant et y inscrit ses patients.
// Ce contrôleur reproduit le strict minimum pour pouvoir créer des séances e-ETP pendant le PTUT.

namespace App\SanomoovMock\Controller;

use App\Entity\Act;
use App\Entity\ActModality;
use App\Entity\ActSubType;
use App\Entity\Appointment;
use App\Entity\Profile;
use App\Service\Etp\Contract\CurrentProfileProvider;
use App\Service\Etp\EtpNomenclatures;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/mock')]
final class MockAgendaController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CurrentProfileProvider $profiles,
    ) {}

    /** Patients pouvant être inscrits (dans Sanomoov : la patientèle du professionnel). */
    #[Route('/patients', name: 'mock-patients', methods: ['GET'])]
    public function patients(): JsonResponse
    {
        if ($error = $this->denyUnlessProvider()) {
            return $error;
        }
        $patients = $this->em->getRepository(Profile::class)->findBy(['profileType' => EtpNomenclatures::PROFILE_TYPE_PATIENT]);
        return new JsonResponse(['status' => 'success', 'data' => array_map(fn (Profile $p) => [
            'profileId' => $p->getId(),
            'name' => trim($p->getUser()->getFirstName() . ' ' . $p->getUser()->getLastName()),
        ], $patients)]);
    }

    /** Crée un rendez-vous ETP collectif en visio (acte sous-type ETP = 5, modalité Virtuel groupe = 5). */
    #[Route('/appointments', name: 'mock-appointments-create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        if ($error = $this->denyUnlessProvider()) {
            return $error;
        }
        $pro = $this->profiles->getCurrentProfile();
        $data = json_decode($request->getContent() ?: '{}', true) ?: [];

        $name = trim((string) ($data['name'] ?? ''));
        $duration = (int) ($data['duration'] ?? 90);
        $nbPlaces = (int) ($data['nbPlaces'] ?? 8);
        $patientIds = array_map('intval', (array) ($data['patientProfileIds'] ?? []));
        try {
            $start = (new \DateTimeImmutable((string) ($data['start'] ?? '')))->setTimezone(new \DateTimeZone('UTC'));
        } catch (\Exception) {
            return new JsonResponse(['message' => 'Date de début invalide.'], 400);
        }
        if ($name === '') {
            return new JsonResponse(['message' => 'Le titre est obligatoire.'], 400);
        }
        if ($duration < 15 || $duration > 480 || $nbPlaces < 1 || $nbPlaces > 50) {
            return new JsonResponse(['message' => 'Durée (15 à 480 min) ou nombre de places (1 à 50) invalide.'], 400);
        }
        if (count($patientIds) > $nbPlaces) {
            return new JsonResponse(['message' => 'Plus de patients inscrits que de places.'], 400);
        }

        // Réutilise l'acte ETP du professionnel, ou en crée un.
        $act = $this->em->getRepository(Act::class)->findOneBy(['profile' => $pro, 'actSubType' => EtpNomenclatures::ACT_SUB_TYPE_ETP]);
        if (!$act) {
            $subType = $this->em->find(ActSubType::class, EtpNomenclatures::ACT_SUB_TYPE_ETP);
            $act = new Act($subType->getActType(), $subType, $pro, 'Atelier ETP collectif en visio');
            $this->em->persist($act);
        }

        $appt = (new Appointment())
            ->setProfile($pro)
            ->setAct($act)
            ->setModality($this->em->find(ActModality::class, EtpNomenclatures::ACT_MODALITY_VIRTUAL_GROUP))
            ->setEstablishment($pro->getEstablishment())
            ->setName($name)
            ->setAppDateStart($start)
            ->setAppDateEnd($start->modify("+$duration minutes"))
            ->setDuration($duration)
            ->setNbPlaces($nbPlaces);
        foreach ($patientIds as $id) {
            $patient = $this->em->find(Profile::class, $id);
            if (!$patient || $patient->getProfileType()->getId() !== EtpNomenclatures::PROFILE_TYPE_PATIENT) {
                return new JsonResponse(['message' => "Patient $id introuvable."], 400);
            }
            $appt->addPatient($patient);
        }
        $this->em->persist($appt);
        $this->em->flush();

        return new JsonResponse(['status' => 'success', 'data' => ['id' => $appt->getId()]], 201);
    }

    private function denyUnlessProvider(): ?JsonResponse
    {
        $p = $this->profiles->getCurrentProfile();
        return $this->profiles->isHealthcareProvider($p) ? null : new JsonResponse(['message' => 'Accès refusé.'], 403);
    }
}
