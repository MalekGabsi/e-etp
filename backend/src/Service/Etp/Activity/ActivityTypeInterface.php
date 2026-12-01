<?php

namespace App\Service\Etp\Activity;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * Un type d'activité pédagogique. Pour ajouter un format (ex. « classement ») :
 * 1. créer une classe qui implémente cette interface dans ce dossier ;
 * 2. créer l'éditeur et le player côté front (frontend/src/components/activities).
 * Rien d'autre à toucher : ni la base, ni le cockpit.
 */
#[AutoconfigureTag('etp.activity_type')]
interface ActivityTypeInterface
{
    /** Identifiant stocké dans le JSON de l'activité (champ "type"). */
    public static function type(): string;

    /** Vérifie la configuration saisie par le pro ; lève \InvalidArgumentException si invalide. */
    public function validateConfig(array $activity): void;

    /** Ce que le patient a le droit de voir (jamais les bonnes réponses). */
    public function forPatient(array $activity): array;

    /**
     * Vérifie la réponse du patient et calcule résumé + score.
     * @return array{summary: string, score: ?int}
     */
    public function evaluate(array $activity, array $payload): array;
}
