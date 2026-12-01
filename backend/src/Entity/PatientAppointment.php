<?php

// SIMULATION Sanomoov (contrat § 4.1) — à supprimer à l'intégration.

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'patient_appointment')]
class PatientAppointment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private bool $presence = false;

    public function __construct(
        #[ORM\ManyToOne(targetEntity: Appointment::class, inversedBy: 'patientAppointments')]
        #[ORM\JoinColumn(nullable: false)]
        private Appointment $appointment,
        #[ORM\ManyToOne(targetEntity: Profile::class)]
        #[ORM\JoinColumn(nullable: false)]
        private Profile $profile,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getAppointment(): Appointment { return $this->appointment; }
    public function getProfile(): Profile { return $this->profile; }
    public function isPresence(): bool { return $this->presence; }
    public function setPresence(bool $v): static { $this->presence = $v; return $this; }
}
