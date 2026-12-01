<?php

namespace App\Service\Etp\Activity;

/** Carte des émotions : choisir une émotion. Config : question, options[{id,label,emoji}]. Non corrigé. */
final class EmotionsActivity extends AbstractChoiceActivity
{
    public static function type(): string { return 'emotions'; }
}
