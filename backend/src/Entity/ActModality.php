<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'act_modality')]
class ActModality
{
    public function __construct(
        #[ORM\Id, ORM\Column] private int $id,
        #[ORM\Column(length: 100)] private string $type,
        #[ORM\Column] private bool $collective,
        #[ORM\Column] private bool $visio,
    ) {}

    public function getId(): int { return $this->id; }
    public function getType(): string { return $this->type; }
    public function isCollective(): bool { return $this->collective; }
    public function isVisio(): bool { return $this->visio; }
}
