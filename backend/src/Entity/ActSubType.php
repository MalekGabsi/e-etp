<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'act_sub_type')]
class ActSubType
{
    public function __construct(
        #[ORM\Id, ORM\Column] private int $id,
        #[ORM\ManyToOne(targetEntity: ActType::class)] private ?ActType $actType,
        #[ORM\Column(length: 100)] private string $label,
    ) {}

    public function getId(): int { return $this->id; }
    public function getActType(): ?ActType { return $this->actType; }
    public function getLabel(): string { return $this->label; }
}
