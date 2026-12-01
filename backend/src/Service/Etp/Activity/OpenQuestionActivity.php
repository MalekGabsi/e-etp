<?php

namespace App\Service\Etp\Activity;

/** Question ouverte : réponse libre. Config : question. Non corrigé. */
final class OpenQuestionActivity implements ActivityTypeInterface
{
    public static function type(): string { return 'open-question'; }

    public function validateConfig(array $activity): void
    {
        if (trim((string) ($activity['question'] ?? '')) === '') {
            throw new \InvalidArgumentException('La question est obligatoire.');
        }
    }

    public function forPatient(array $activity): array { return $activity; }

    public function evaluate(array $activity, array $payload): array
    {
        $text = trim((string) ($payload['text'] ?? ''));
        if ($text === '' || mb_strlen($text) > 2000) {
            throw new \InvalidArgumentException('La réponse doit contenir entre 1 et 2000 caractères.');
        }
        return ['summary' => $text, 'score' => null];
    }
}
