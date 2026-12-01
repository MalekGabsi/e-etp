<?php

namespace App\Entity\Etp;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\ORM\Mapping as ORM;

/** Contenu figé d'un atelier : liste ordonnée d'activités (JSON). Jamais modifiée après création. */
#[ORM\Entity]
#[ORM\Table(name: 'etp_workshop_version')]
#[ORM\UniqueConstraint(columns: ['workshop_id', 'version'])]
class EtpWorkshopVersion
{
    use TimestampableTrait;
    use UserTraceableTrait;

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: EtpWorkshop::class, inversedBy: 'versions')]
        #[ORM\JoinColumn(nullable: false)]
        private EtpWorkshop $workshop,
        #[ORM\Column]
        private int $version,
        /** @var array<int, array<string, mixed>> */
        #[ORM\Column(type: 'json')]
        private array $activities,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getWorkshop(): EtpWorkshop { return $this->workshop; }
    public function getVersion(): int { return $this->version; }
    public function getActivities(): array { return $this->activities; }
}
