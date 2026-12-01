<?php

namespace App\Service\Etp\Activity;

/** Base commune des activités « choisir parmi des options » (quiz, photolangage, émotions). */
abstract class AbstractChoiceActivity implements ActivityTypeInterface
{
    protected function optionsKey(): string { return 'options'; }

    public function validateConfig(array $activity): void
    {
        if (trim((string) ($activity['question'] ?? '')) === '') {
            throw new \InvalidArgumentException('La question est obligatoire.');
        }
        $opts = $activity[$this->optionsKey()] ?? [];
        if (!is_array($opts) || count($opts) < 2) {
            throw new \InvalidArgumentException('Il faut au moins deux propositions.');
        }
        foreach ($opts as $o) {
            if (!isset($o['id'], $o['label']) || trim((string) $o['label']) === '') {
                throw new \InvalidArgumentException('Chaque proposition doit avoir un id et un libellé.');
            }
        }
    }

    public function forPatient(array $activity): array
    {
        unset($activity['correct']);
        return $activity;
    }

    /** @return string[] ids choisis, validés */
    protected function chosen(array $activity, array $payload, bool $multiple): array
    {
        $ids = array_map('strval', (array) ($payload['choices'] ?? []));
        $valid = array_map(fn ($o) => (string) $o['id'], $activity[$this->optionsKey()]);
        if ($ids === [] || array_diff($ids, $valid) !== []) {
            throw new \InvalidArgumentException('Choix invalide.');
        }
        if (!$multiple && count($ids) > 1) {
            throw new \InvalidArgumentException('Un seul choix est attendu.');
        }
        return array_values(array_unique($ids));
    }

    protected function labels(array $activity, array $ids): string
    {
        $map = [];
        foreach ($activity[$this->optionsKey()] as $o) {
            $map[(string) $o['id']] = (string) $o['label'];
        }
        return implode(', ', array_map(fn ($id) => $map[$id], $ids));
    }

    public function evaluate(array $activity, array $payload): array
    {
        $ids = $this->chosen($activity, $payload, false);
        return ['summary' => $this->labels($activity, $ids), 'score' => null];
    }
}
