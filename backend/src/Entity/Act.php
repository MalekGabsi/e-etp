<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'act')]
class Act
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: ActType::class)] private ?ActType $actType,
        #[ORM\ManyToOne(targetEntity: ActSubType::class)] private ?ActSubType $actSubType,
        #[ORM\ManyToOne(targetEntity: Profile::class)] private ?Profile $profile,
        #[ORM\Column(length: 255)] private string $name,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getActType(): ?ActType { return $this->actType; }
    public function getActSubType(): ?ActSubType { return $this->actSubType; }
    public function getProfile(): ?Profile { return $this->profile; }
    public function getName(): string { return $this->name; }
}
