<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'appointment')]
class Appointment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Profile::class)]
    private ?Profile $profile = null;

    #[ORM\ManyToOne(targetEntity: Act::class)]
    private ?Act $act = null;

    #[ORM\ManyToOne(targetEntity: ActModality::class)]
    private ?ActModality $modality = null;

    #[ORM\ManyToOne(targetEntity: Establishment::class)]
    private ?Establishment $establishment = null;

    #[ORM\Column(length: 255)] private string $name = '';
    #[ORM\Column(type: 'datetime_immutable')] private ?\DateTimeImmutable $appDateStart = null;
    #[ORM\Column(type: 'datetime_immutable')] private ?\DateTimeImmutable $appDateEnd = null;
    #[ORM\Column] private int $duration = 60;
    #[ORM\Column] private int $nbPlaces = 8;
    #[ORM\Column] private int $nbTaken = 0;

    /** @var Collection<int, PatientAppointment> */
    #[ORM\OneToMany(mappedBy: 'appointment', targetEntity: PatientAppointment::class, cascade: ['persist'])]
    private Collection $patientAppointments;

    public function __construct() { $this->patientAppointments = new ArrayCollection(); }

    public function getId(): ?int { return $this->id; }
    public function getProfile(): ?Profile { return $this->profile; }
    public function setProfile(Profile $p): static { $this->profile = $p; return $this; }
    public function getAct(): ?Act { return $this->act; }
    public function setAct(Act $a): static { $this->act = $a; return $this; }
    public function getModality(): ?ActModality { return $this->modality; }
    public function setModality(ActModality $m): static { $this->modality = $m; return $this; }
    public function getEstablishment(): ?Establishment { return $this->establishment; }
    public function setEstablishment(?Establishment $e): static { $this->establishment = $e; return $this; }
    public function getName(): string { return $this->name; }
    public function setName(string $n): static { $this->name = $n; return $this; }
    public function getAppDateStart(): ?\DateTimeInterface { return $this->appDateStart; }
    public function setAppDateStart(\DateTimeImmutable $d): static { $this->appDateStart = $d; return $this; }
    public function getAppDateEnd(): ?\DateTimeInterface { return $this->appDateEnd; }
    public function setAppDateEnd(\DateTimeImmutable $d): static { $this->appDateEnd = $d; return $this; }
    public function getDuration(): int { return $this->duration; }
    public function setDuration(int $d): static { $this->duration = $d; return $this; }
    public function getNbPlaces(): int { return $this->nbPlaces; }
    public function setNbPlaces(int $n): static { $this->nbPlaces = $n; return $this; }
    public function getNbTaken(): int { return $this->nbTaken; }
    /** @return Collection<int, PatientAppointment> */
    public function getPatientAppointments(): Collection { return $this->patientAppointments; }
    public function addPatient(Profile $patient): static
    {
        $this->patientAppointments->add(new PatientAppointment($this, $patient));
        $this->nbTaken = $this->patientAppointments->count();
        return $this;
    }
}
