<?php

namespace App\Entity\Etp;

use App\Entity\Appointment;
use App\Entity\Traits\TimestampableTrait;
use App\Entity\Traits\UserTraceableTrait;
use Doctrine\ORM\Mapping as ORM;

/** Déroulé en direct d'une séance e-ETP, rattaché à un rendez-vous Sanomoov. */
#[ORM\Entity]
#[ORM\Table(name: 'etp_session')]
class EtpSession
{
    use TimestampableTrait;
    use UserTraceableTrait;

    public const STATUS_LIVE = 'live';
    public const STATUS_ENDED = 'ended';
    public const MODE_SEND = 'send';      // activité envoyée aux patients
    public const MODE_DISPLAY = 'display'; // activité affichée sur l'écran du pro seulement

    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private string $status = self::STATUS_LIVE;

    #[ORM\Column(length: 64, nullable: true)]
    private ?string $activeActivityId = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $mode = null;

    /** Manche de l'activité active : relancer une activité ouvre une nouvelle manche. */
    #[ORM\Column]
    private int $round = 0;

    /** Textes choisis par le pro pour la restitution au groupe (sans noms). */
    #[ORM\Column(type: 'json')]
    private array $sharedResults = [];

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $endedAt = null;

    public function __construct(
        #[ORM\OneToOne(targetEntity: Appointment::class)]
        #[ORM\JoinColumn(nullable: false, unique: true)]
        private Appointment $appointment,
        #[ORM\ManyToOne(targetEntity: EtpWorkshopVersion::class)]
        #[ORM\JoinColumn(nullable: false)]
        private EtpWorkshopVersion $workshopVersion,
        /** Copie figée des activités au démarrage. */
        #[ORM\Column(type: 'json')]
        private array $snapshot,
    ) {}

    public function getId(): ?int { return $this->id; }
    public function getAppointment(): Appointment { return $this->appointment; }
    public function getWorkshopVersion(): EtpWorkshopVersion { return $this->workshopVersion; }
    public function getSnapshot(): array { return $this->snapshot; }
    public function getStatus(): string { return $this->status; }
    public function isLive(): bool { return $this->status === self::STATUS_LIVE; }
    public function getActiveActivityId(): ?string { return $this->activeActivityId; }
    public function getMode(): ?string { return $this->mode; }
    public function getRound(): int { return $this->round; }
    public function getSharedResults(): array { return $this->sharedResults; }
    public function setSharedResults(array $r): static { $this->sharedResults = array_values(array_map('strval', $r)); return $this; }
    public function getEndedAt(): ?\DateTimeImmutable { return $this->endedAt; }

    public function findActivity(string $id): ?array
    {
        foreach ($this->snapshot as $a) {
            if (($a['id'] ?? null) === $id) {
                return $a;
            }
        }
        return null;
    }

    public function launch(string $activityId, string $mode): void
    {
        $this->activeActivityId = $activityId;
        $this->mode = $mode;
        $this->round++;
        $this->sharedResults = [];
    }

    public function stop(): void
    {
        $this->activeActivityId = null;
        $this->mode = null;
        $this->sharedResults = [];
    }

    public function end(): void
    {
        $this->stop();
        $this->status = self::STATUS_ENDED;
        $this->endedAt = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }
}
