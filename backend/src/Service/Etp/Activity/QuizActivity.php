<?php

namespace App\Service\Etp\Activity;

/** Quiz à choix unique ou multiple. Config : question, multiple, options[{id,label}], correct[ids]. */
final class QuizActivity extends AbstractChoiceActivity
{
    public static function type(): string { return 'quiz'; }

    public function validateConfig(array $activity): void
    {
        parent::validateConfig($activity);
        $correct = (array) ($activity['correct'] ?? []);
        if ($correct === []) {
            throw new \InvalidArgumentException('Indiquez au moins une bonne réponse.');
        }
    }

    public function evaluate(array $activity, array $payload): array
    {
        $ids = $this->chosen($activity, $payload, (bool) ($activity['multiple'] ?? false));
        $correct = array_map('strval', (array) $activity['correct']);
        sort($ids);
        sort($correct);
        return ['summary' => $this->labels($activity, $ids), 'score' => $ids === $correct ? 1 : 0];
    }
}
