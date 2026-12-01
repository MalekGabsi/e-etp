<?php

// SIMULATION Sanomoov : ce trait existe déjà dans Sanomoov (à supprimer à l'intégration).

namespace App\Entity\Traits;

use App\Entity\Profile;
use Doctrine\ORM\Mapping as ORM;

trait UserTraceableTrait
{
    #[ORM\ManyToOne(targetEntity: Profile::class)]
    private ?Profile $createdByProfile = null;

    #[ORM\ManyToOne(targetEntity: Profile::class)]
    private ?Profile $updatedByProfile = null;

    public function getCreatedByProfile(): ?Profile { return $this->createdByProfile; }
    public function setCreatedByProfile(?Profile $p): static { $this->createdByProfile = $p; return $this; }
    public function getUpdatedByProfile(): ?Profile { return $this->updatedByProfile; }
    public function setUpdatedByProfile(?Profile $p): static { $this->updatedByProfile = $p; return $this; }
}
