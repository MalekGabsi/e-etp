<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private string $email = '';

    #[ORM\Column]
    private string $password = '';

    #[ORM\Column(type: 'json')]
    private array $roles = [];

    #[ORM\Column(length: 100)]
    private string $firstName = '';

    #[ORM\Column(length: 100)]
    private string $lastName = '';

    #[ORM\Column(length: 30, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column]
    private bool $enabled = true;

    /** @var Collection<int, Profile> */
    #[ORM\OneToMany(mappedBy: 'user', targetEntity: Profile::class)]
    private Collection $profiles;

    public function __construct() { $this->profiles = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $e): static { $this->email = $e; return $this; }
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $p): static { $this->password = $p; return $this; }
    public function getRoles(): array { return array_values(array_unique([...$this->roles, 'ROLE_USER'])); }
    public function setRoles(array $r): static { $this->roles = $r; return $this; }
    public function getFirstName(): string { return $this->firstName; }
    public function setFirstName(string $v): static { $this->firstName = $v; return $this; }
    public function getLastName(): string { return $this->lastName; }
    public function setLastName(string $v): static { $this->lastName = $v; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function isEnabled(): bool { return $this->enabled; }
    /** @return Collection<int, Profile> */
    public function getProfiles(): Collection { return $this->profiles; }
    public function addProfile(Profile $p): static { if (!$this->profiles->contains($p)) { $this->profiles->add($p); $p->setUser($this); } return $this; }

    public function getUserIdentifier(): string { return $this->email; }
    public function eraseCredentials(): void {}
}
