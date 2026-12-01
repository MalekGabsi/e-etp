<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'profile')]
class Profile
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'profiles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: ProfileType::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?ProfileType $profileType = null;

    #[ORM\ManyToOne(targetEntity: Establishment::class)]
    private ?Establishment $establishment = null;

    #[ORM\Column] private bool $currentProfile = false;
    #[ORM\Column] private bool $defaultProfile = false;
    #[ORM\Column] private bool $isAdministrator = false;
    #[ORM\Column] private bool $isPartnerEstablishment = false;
    #[ORM\Column] private bool $isProfessional = false;
    #[ORM\Column] private bool $approved = true;
    #[ORM\Column] private bool $enabled = true;

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(User $u): static { $this->user = $u; return $this; }
    public function getProfileType(): ?ProfileType { return $this->profileType; }
    public function setProfileType(ProfileType $t): static { $this->profileType = $t; return $this; }
    public function getEstablishment(): ?Establishment { return $this->establishment; }
    public function setEstablishment(?Establishment $e): static { $this->establishment = $e; return $this; }
    public function isCurrentProfile(): bool { return $this->currentProfile; }
    public function setCurrentProfile(bool $v): static { $this->currentProfile = $v; return $this; }
    public function getDefaultProfile(): bool { return $this->defaultProfile; }
    public function setDefaultProfile(bool $v): static { $this->defaultProfile = $v; return $this; }
    public function getIsAdministrator(): bool { return $this->isAdministrator; }
    public function setAdministrator(bool $v): static { $this->isAdministrator = $v; return $this; }
    public function getIsPartnerEstablishment(): bool { return $this->isPartnerEstablishment; }
    public function setPartnerEstablishment(bool $v): static { $this->isPartnerEstablishment = $v; return $this; }
    public function getIsProfessional(): bool { return $this->isProfessional; }
    public function setIsProfessional(bool $v): static { $this->isProfessional = $v; return $this; }
    public function isApproved(): bool { return $this->approved; }
    public function isEnabled(): bool { return $this->enabled; }
}
