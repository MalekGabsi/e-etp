<?php

namespace App\Entity\Etp;

use App\Entity\Establishment;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/** Atelier réutilisable dans plusieurs programmes ; son contenu vit dans des versions immuables. */
#[ORM\Entity]
#[ORM\Table(name: 'etp_workshop')]
class EtpWorkshop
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

    #[ORM\Column]
    private bool $archived = false;

    /** @var Collection<int, EtpWorkshopVersion> */
    #[ORM\OneToMany(mappedBy: 'workshop', targetEntity: EtpWorkshopVersion::class, cascade: ['persist'])]
    #[ORM\OrderBy(['version' => 'ASC'])]
    private Collection $versions;

    public function __construct() { $this->versions = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getEstablishment(): ?Establishment { return $this->establishment; }
    public function setEstablishment(?Establishment $e): static { $this->establishment = $e; return $this; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $t): static { $this->title = $t; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $d): static { $this->description = $d; return $this; }
    public function isArchived(): bool { return $this->archived; }
    public function setArchived(bool $a): static { $this->archived = $a; return $this; }
    /** @return Collection<int, EtpWorkshopVersion> */
    public function getVersions(): Collection { return $this->versions; }

    public function getCurrentVersion(): ?EtpWorkshopVersion
    {
        $last = $this->versions->last();
        return $last ?: null;
    }

    /** Crée une nouvelle version : les séances déjà démarrées gardent l'ancienne. */
    public function addVersion(array $activities): EtpWorkshopVersion
    {
        $next = ($this->getCurrentVersion()?->getVersion() ?? 0) + 1;
        $v = new EtpWorkshopVersion($this, $next, $activities);
        $this->versions->add($v);
        return $v;
    }
}
