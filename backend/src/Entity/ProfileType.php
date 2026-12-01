<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'profile_type')]
class ProfileType
{
    public function __construct(
        #[ORM\Id, ORM\Column] private int $id,
        #[ORM\Column(length: 50)] private string $label,
    ) {}

    public function getId(): int { return $this->id; }
    public function getLabel(): string { return $this->label; }
}
