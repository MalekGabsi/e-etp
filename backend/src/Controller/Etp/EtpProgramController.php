<?php

namespace App\Controller\Etp;

use App\Entity\Etp\EtpProgram;
use App\Entity\Etp\EtpWorkshop;
use App\Entity\Profile;
use App\Security\Voter\EtpContentVoter;
use App\Service\Etp\Contract\CurrentProfileProvider;
use App\Service\Etp\EtpSerializer;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/etp/programs', name: 'etp-programs-')]
final class EtpProgramController extends AbstractController
{
    use EtpApiTrait;

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CurrentProfileProvider $profiles,
        private readonly EtpSerializer $serializer,
    ) {}

    /** Restreint une requête aux contenus visibles par le profil courant. */
    public static function scope(QueryBuilder $qb, string $alias, Profile $profile): QueryBuilder
    {
        return $profile->getEstablishment()
            ? $qb->andWhere("$alias.establishment = :est")->setParameter('est', $profile->getEstablishment())
            : $qb->andWhere("$alias.establishment IS NULL AND $alias.createdByProfile = :me")->setParameter('me', $profile);
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::CREATE);
        [$page, $per] = $this->pagination($request);
        $qb = self::scope($this->em->getRepository(EtpProgram::class)->createQueryBuilder('p'), 'p', $this->profiles->getCurrentProfile())
            ->andWhere('p.archived = false')->orderBy('p.updatedAt', 'DESC');
        $total = (int) (clone $qb)->select('COUNT(p.id)')->getQuery()->getSingleScalarResult();
        $items = $qb->setFirstResult(($page - 1) * $per)->setMaxResults($per)->getQuery()->getResult();

        return $this->ok([
            'items' => array_map(fn ($p) => $this->serializer->program($p), $items),
            'nbPage' => $page, 'itemsPerPage' => $per, 'total' => $total,
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::CREATE);
        $p = (new EtpProgram())->setEstablishment($this->profiles->getCurrentProfile()->getEstablishment());
        $this->apply($p, $this->body($request));
        $this->em->persist($p);
        $this->em->flush();
        return $this->ok($this->serializer->program($p, true), 201);
    }

    #[Route('/{id}', name: 'get', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function get(EtpProgram $program): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::VIEW, $program);
        return $this->ok($this->serializer->program($program, true));
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(EtpProgram $program, Request $request): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::EDIT, $program);
        $this->apply($program, $this->body($request));
        $this->em->flush();
        return $this->ok($this->serializer->program($program, true));
    }

    /** Archive (ne supprime pas : les séances passées doivent rester consultables). */
    #[Route('/{id}', name: 'archive', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function archive(EtpProgram $program): JsonResponse
    {
        $this->denyAccessUnlessGranted(EtpContentVoter::EDIT, $program);
        $program->setArchived(true);
        $this->em->flush();
        return $this->ok(null);
    }

    private function apply(EtpProgram $p, array $data): void
    {
        if (array_key_exists('title', $data)) {
            $title = trim((string) $data['title']);
            if ($title === '') {
                throw new \InvalidArgumentException('Le titre est obligatoire.');
            }
            $p->setTitle($title);
        } elseif ($p->getId() === null) {
            throw new \InvalidArgumentException('Le titre est obligatoire.');
        }
        if (array_key_exists('description', $data)) {
            $p->setDescription($data['description'] !== null ? (string) $data['description'] : null);
        }
        if (array_key_exists('objectives', $data)) {
            $p->setObjectives(array_filter((array) $data['objectives'], fn ($o) => trim((string) $o) !== ''));
        }
        if (array_key_exists('workshopIds', $data)) {
            $workshops = [];
            foreach ((array) $data['workshopIds'] as $id) {
                $w = $this->em->find(EtpWorkshop::class, (int) $id)
                    ?? throw new \InvalidArgumentException("Atelier $id introuvable.");
                $this->denyAccessUnlessGranted(EtpContentVoter::VIEW, $w);
                $workshops[] = $w;
            }
            $p->setWorkshops($workshops);
        }
    }
}
