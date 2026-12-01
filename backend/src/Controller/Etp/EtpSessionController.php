<?php

namespace App\Controller\Etp;

use App\Entity\Appointment;
use App\Entity\Etp\EtpWorkshopVersion;
use App\Entity\PatientAppointment;
use App\Security\Voter\EtpContentVoter;
use App\Security\Voter\EtpSessionVoter;
use App\Service\Etp\Contract\CurrentProfileProvider;
use App\Service\Etp\Contract\VideoRoomProvider;
use App\Service\Etp\EtpNomenclatures;
use App\Service\Etp\EtpSerializer;
use App\Service\Etp\EtpSessionService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

/** Séance en direct, rattachée à un rendez-vous Sanomoov (identifié par son id). */
#[Route('/api/etp/appointments', name: 'etp-sessions-')]
final class EtpSessionController extends AbstractController
{
    use EtpApiTrait;

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CurrentProfileProvider $profiles,
        private readonly EtpSessionService $sessions,
        private readonly EtpSerializer $serializer,
        private readonly VideoRoomProvider $video,
    ) {}

    /** Rendez-vous ETP du profil courant : ceux qu'il anime (pro) ou auxquels il est inscrit (patient). */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $profile = $this->profiles->getCurrentProfile();
        $qb = $this->em->getRepository(Appointment::class)->createQueryBuilder('a')
            ->join('a.act', 'act')
            ->andWhere('IDENTITY(act.actSubType) = :etp')->setParameter('etp', EtpNomenclatures::ACT_SUB_TYPE_ETP)
            ->orderBy('a.appDateStart', 'ASC');
        $isPatient = $profile->getProfileType()->getId() === EtpNomenclatures::PROFILE_TYPE_PATIENT;
        if ($isPatient) {
            $qb->andWhere('a.id IN (SELECT IDENTITY(pa.appointment) FROM ' . PatientAppointment::class . ' pa WHERE pa.profile = :me)');
        } else {
            $qb->andWhere('a.profile = :me');
        }
        $items = $qb->setParameter('me', $profile)->getQuery()->getResult();
        return $this->ok(array_map(
            fn (Appointment $a) => $this->serializer->appointment($a, $this->sessions->findByAppointment($a), !$isPatient),
            $items,
        ));
    }

    #[Route('/{id}/video-room', name: 'video', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function videoRoom(Appointment $appointment): JsonResponse
    {
        $this->assertCanJoin($appointment);
        return $this->ok($this->video->getAccess($appointment->getId(), $this->profiles->getCurrentProfile())->toArray());
    }

    #[Route('/{id}/session', name: 'start', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function start(Appointment $appointment, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::ANIMATE, $appointment);
        $versionId = (int) ($this->body($request)['workshopVersionId'] ?? 0);
        $version = $this->em->find(EtpWorkshopVersion::class, $versionId)
            ?? throw new \InvalidArgumentException('Version d\'atelier introuvable.');
        $this->denyAccessUnlessGranted(EtpContentVoter::VIEW, $version->getWorkshop());
        $s = $this->sessions->start($appointment, $version);
        return $this->ok($this->sessions->proView($s), 201);
    }

    /** Vue pro (animateur) ou vue patient (participant), selon le profil courant. */
    #[Route('/{id}/session', name: 'get', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function get(Appointment $appointment): JsonResponse
    {
        $s = $this->sessions->findByAppointment($appointment);
        if ($this->isGranted(EtpSessionVoter::ANIMATE, $appointment)) {
            return $this->ok($s ? $this->sessions->proView($s) : null);
        }
        $this->denyAccessUnlessGranted(EtpSessionVoter::PARTICIPATE, $appointment);
        return $this->ok($s ? $this->sessions->patientView($s, $this->profiles->getCurrentProfile()) : null);
    }

    /** Résultats de la séance (professionnel animateur uniquement). */
    #[Route('/{id}/session/results', name: 'results', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function results(Appointment $appointment): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::ANIMATE, $appointment);
        return $this->ok($this->sessions->results($this->session($appointment)));
    }

    #[Route('/{id}/session/launch', name: 'launch', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function launch(Appointment $appointment, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::ANIMATE, $appointment);
        $data = $this->body($request);
        $s = $this->session($appointment);
        $this->sessions->launch($s, (string) ($data['activityId'] ?? ''), (string) ($data['mode'] ?? 'send'));
        return $this->ok($this->sessions->proView($s));
    }

    #[Route('/{id}/session/stop', name: 'stop', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function stop(Appointment $appointment): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::ANIMATE, $appointment);
        $s = $this->session($appointment);
        $this->sessions->stop($s);
        return $this->ok($this->sessions->proView($s));
    }

    /** Restitution au groupe : uniquement les textes choisis par le pro, sans noms. */
    #[Route('/{id}/session/share', name: 'share', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function share(Appointment $appointment, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::ANIMATE, $appointment);
        $s = $this->session($appointment);
        $this->sessions->share($s, (array) ($this->body($request)['texts'] ?? []));
        return $this->ok($this->sessions->proView($s));
    }

    #[Route('/{id}/session/end', name: 'end', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function end(Appointment $appointment): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::ANIMATE, $appointment);
        $s = $this->session($appointment);
        $this->sessions->end($s);
        return $this->ok($this->sessions->proView($s));
    }

    #[Route('/{id}/session/answers', name: 'answer', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function answer(Appointment $appointment, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpSessionVoter::PARTICIPATE, $appointment);
        $data = $this->body($request);
        $clientId = (string) ($data['clientId'] ?? '');
        if (!preg_match('/^[A-Za-z0-9-]{8,64}$/', $clientId)) {
            throw new \InvalidArgumentException('clientId invalide.');
        }
        $s = $this->session($appointment);
        $attempt = $this->sessions->submit($s, $this->profiles->getCurrentProfile(), $clientId, (array) ($data['payload'] ?? []));
        return $this->ok($this->serializer->attempt($attempt, false), 201);
    }

    private function session(Appointment $a)
    {
        return $this->sessions->findByAppointment($a) ?? throw new NotFoundHttpException();
    }

    private function assertCanJoin(Appointment $a): void
    {
        if (!$this->isGranted(EtpSessionVoter::ANIMATE, $a)) {
            $this->denyAccessUnlessGranted(EtpSessionVoter::PARTICIPATE, $a);
        }
    }
}
