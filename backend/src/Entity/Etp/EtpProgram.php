<?php

namespace App\Entity\Etp;

use App\Entity\Establishment;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/** Programme d'ETP : titre, description, objectifs, ateliers ordonnés. */
#[ORM\Entity]
#[ORM\Table(name: 'etp_program')]
class EtpProgram
{
    use TimestampableTrait;
    use UserTraceableTrait;

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Establishment::class)]
    private ?Establishment $establishment = null;

    #[ORM\Column(length: 255)]
    private string $title = '';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    /** @var string[] */
    #[ORM\Column(type: 'json')]
    private array $objectives = [];

    #[ORM\Column]
    private bool $archived = false;

    /** @var Collection<int, EtpProgramWorkshop> */
    #[ORM\OneToMany(mappedBy: 'program', targetEntity: EtpProgramWorkshop::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $programWorkshops;

    public function __construct() { $this->programWorkshops = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getEstablishment(): ?Establishment { return $this->establishment; }
    public function setEstablishment(?Establishment $e): static { $this->establishment = $e; return $this; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $t): static { $this->title = $t; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $d): static { $this->description = $d; return $this; }
    public function getObjectives(): array { return $this->objectives; }
    public function setObjectives(array $o): static { $this->objectives = array_values(array_map('strval', $o)); return $this; }
    public function isArchived(): bool { return $this->archived; }
    public function setArchived(bool $a): static { $this->archived = $a; return $this; }
    /** @return Collection<int, EtpProgramWorkshop> */
    public function getProgramWorkshops(): Collection { return $this->programWorkshops; }

    /** @param EtpWorkshop[] $workshops dans l'ordre voulu */
    public function setWorkshops(array $workshops): static
    {
        $this->programWorkshops->clear();
        foreach (array_values($workshops) as $i => $w) {
            $this->programWorkshops->add(new EtpProgramWorkshop($this, $w, $i));
        }
        return $this;
    }
}
