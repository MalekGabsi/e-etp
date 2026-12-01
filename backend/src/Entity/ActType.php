<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'act_type')]
class ActType
{
    public function __construct(
        #[ORM\Id, ORM\Column] private int $id,
        #[ORM\Column(length: 100)] private string $label,
    ) {}

    public function getId(): int { return $this->id; }
    public function getLabel(): string { return $this->label; }
}
