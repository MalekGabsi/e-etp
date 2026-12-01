<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'establishment')]
class Establishment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\Column(length: 255)] private string $denomination,
        #[ORM\Column] private bool $approved = true,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getDenomination(): string { return $this->denomination; }
    public function isApproved(): bool { return $this->approved; }
}
