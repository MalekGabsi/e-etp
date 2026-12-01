<?php

namespace App\Entity\Etp;

use App\Entity\Profile;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\ORM\Mapping as ORM;

/** Une tentative d'un patient sur une activité (append-only, clé idempotente). */
#[ORM\Entity]
#[ORM\Table(name: 'etp_attempt')]
#[ORM\Index(columns: ['session_id', 'activity_id', 'round'])]
class EtpAttempt
{
    use TimestampableTrait;
    use UserTraceableTrait;

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(mappedBy: 'attempt', targetEntity: EtpAnswer::class, cascade: ['persist'])]
    private ?EtpAnswer $answer = null;

    public function __construct(
        #[ORM\Column(length: 64, unique: true)]
        private string $clientId,
        #[ORM\ManyToOne(targetEntity: EtpSession::class)]
        #[ORM\JoinColumn(nullable: false)]
        private EtpSession $session,
        #[ORM\ManyToOne(targetEntity: Profile::class)]
        #[ORM\JoinColumn(nullable: false)]
        private Profile $patientProfile,
        #[ORM\Column(length: 64)]
        private string $activityId,
        #[ORM\Column]
        private int $round,
        #[ORM\Column]
        private int $number,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getClientId(): string { return $this->clientId; }
    public function getSession(): EtpSession { return $this->session; }
    public function getPatientProfile(): Profile { return $this->patientProfile; }
    public function getActivityId(): string { return $this->activityId; }
    public function getRound(): int { return $this->round; }
    public function getNumber(): int { return $this->number; }
    public function getAnswer(): ?EtpAnswer { return $this->answer; }
    public function setAnswer(EtpAnswer $a): static { $this->answer = $a; return $this; }
}
