<?php

namespace App\Entity\Etp;

use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\ORM\Mapping as ORM;

/** Réponse structurée d'une tentative, avec un résumé lisible. score = null pour les activités non corrigées. */
#[ORM\Entity]
#[ORM\Table(name: 'etp_answer')]
class EtpAnswer
{
    use TimestampableTrait;
    use UserTraceableTrait;

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    public function __construct(
        #[ORM\OneToOne(inversedBy: 'answer', targetEntity: EtpAttempt::class)]
        #[ORM\JoinColumn(nullable: false, unique: true)]
        private EtpAttempt $attempt,
        #[ORM\Column(type: 'json')]
        private array $payload,
        #[ORM\Column(type: 'text')]
        private string $summary,
        #[ORM\Column(nullable: true)]
        private ?int $score,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getAttempt(): EtpAttempt { return $this->attempt; }
    public function getPayload(): array { return $this->payload; }
    public function getSummary(): string { return $this->summary; }
    public function getScore(): ?int { return $this->score; }
}
