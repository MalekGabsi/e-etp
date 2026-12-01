<?php

namespace App\Service\Etp\Activity;

use Symfony\Component\DependencyInjection\Attribute\TaggedIterator;

final class ActivityRegistry
{
    /** @var array<string, ActivityTypeInterface> */
    private array $types = [];

    /** @param iterable<ActivityTypeInterface> $types */
    public function __construct(#[TaggedIterator('etp.activity_type')] iterable $types)
    {
        foreach ($types as $t) {
            $this->types[$t::type()] = $t;
        }
    }

    public function get(string $type): ActivityTypeInterface
    {
        return $this->types[$type] ?? throw new \InvalidArgumentException(sprintf('Type d\'activité inconnu : %s', $type));
    }

    /** @return string[] */
    public function types(): array
    {
        return array_keys($this->types);
    }

    /** Valide une liste d'activités saisie par le pro et lui donne des identifiants stables. */
    public function normalize(array $activities): array
    {
        $out = [];
        foreach (array_values($activities) as $a) {
            if (!is_array($a) || !isset($a['type'])) {
                throw new \InvalidArgumentException('Chaque activité doit avoir un "type".');
            }
            $a['id'] = (string) ($a['id'] ?? bin2hex(random_bytes(6)));
            $a['title'] = trim((string) ($a['title'] ?? ''));
            $this->get($a['type'])->validateConfig($a);
            $out[] = $a;
        }
        return $out;
    }
}
