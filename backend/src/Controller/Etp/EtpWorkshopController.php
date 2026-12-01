<?php

namespace App\Controller\Etp;

use App\Entity\Etp\EtpWorkshop;
use App\Security\Voter\EtpContentVoter;
use App\Service\Etp\Activity\ActivityRegistry;
use App\Service\Etp\Contract\CurrentProfileProvider;
use App\Service\Etp\EtpSerializer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/etp', name: 'etp-workshops-')]
final class EtpWorkshopController extends AbstractController
{
    use EtpApiTrait;

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CurrentProfileProvider $profiles,
        private readonly EtpSerializer $serializer,
        private readonly ActivityRegistry $activities,
    ) {}

    #[Route('/activity-types', name: 'types', methods: ['GET'])]
    public function types(): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::CREATE);
        return $this->ok($this->activities->types());
    }

    #[Route('/workshops', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::CREATE);
        [$page, $per] = $this->pagination($request);
        $qb = EtpProgramController::scope($this->em->getRepository(EtpWorkshop::class)->createQueryBuilder('w'), 'w', $this->profiles->getCurrentProfile())
            ->andWhere('w.archived = false')->orderBy('w.title', 'ASC');
        $total = (int) (clone $qb)->select('COUNT(w.id)')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $per)->setMaxResults($per)->getQuery()->getResult();

        return $this->ok([
            'items' => array_map(fn ($w) => $this->serializer->workshop($w), $items),
            'nbPage' => $page, 'itemsPerPage' => $per, 'total' => $total,
        ]);
    }

    #[Route('/workshops', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::CREATE);
        $data = $this->body($request);
        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') {
            throw new \InvalidArgumentException('Le titre est obligatoire.');
        }
        $w = (new EtpWorkshop())
            ->setTitle($title)
            ->setDescription(isset($data['description']) ? (string) $data['description'] : null)
            ->setEstablishment($this->profiles->getCurrentProfile()->getEstablishment());
        $w->addVersion($this->activities->normalize((array) ($data['activities'] ?? [])));
        $this->em->persist($w);
        $this->em->flush();
        return $this->ok($this->serializer->workshop($w, true), 201);
    }

    #[Route('/workshops/{id}', name: 'get', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function get(EtpWorkshop $workshop): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::VIEW, $workshop);
        return $this->ok($this->serializer->workshop($workshop, true));
    }

    #[Route('/workshops/{id}', name: 'update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(EtpWorkshop $workshop, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::EDIT, $workshop);
        $data = $this->body($request);
        if (isset($data['title']) && trim((string) $data['title']) !== '') {
            $workshop->setTitle(trim((string) $data['title']));
        }
        if (array_key_exists('description', $data)) {
            $workshop->setDescription($data['description'] !== null ? (string) $data['description'] : null);
        }
        $this->em->flush();
        return $this->ok($this->serializer->workshop($workshop, true));
    }

    /** Enregistre le contenu sous une nouvelle version (l'ancienne reste intacte pour les séances passées). */
    #[Route('/workshops/{id}/versions', name: 'new-version', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function newVersion(EtpWorkshop $workshop, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::EDIT, $workshop);
        $activities = $this->activities->normalize((array) ($this->body($request)['activities'] ?? []));
        $v = $workshop->addVersion($activities);
        $this->em->persist($v);
        $this->em->flush();
        return $this->ok($this->serializer->workshop($workshop, true), 201);
    }
}
