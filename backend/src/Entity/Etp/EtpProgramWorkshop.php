<?php

namespace App\Entity\Etp;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\ORM\Mapping as ORM;

/** Lien ordonné programme ↔ atelier (un atelier peut servir dans plusieurs programmes). */
#[ORM\Entity]
#[ORM\Table(name: 'etp_program_workshop')]
class EtpProgramWorkshop
{
    use TimestampableTrait;
    use UserTraceableTrait;

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: EtpProgram::class, inversedBy: 'programWorkshops')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private EtpProgram $program,
        #[ORM\ManyToOne(targetEntity: EtpWorkshop::class)]
        #[ORM\JoinColumn(nullable: false)]
        private EtpWorkshop $workshop,
        #[ORM\Column]
        private int $position,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getProgram(): EtpProgram { return $this->program; }
    public function getWorkshop(): EtpWorkshop { return $this->workshop; }
    public function getPosition(): int { return $this->position; }
}
