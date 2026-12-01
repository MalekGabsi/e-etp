<?php

namespace App\Service\Etp\Activity;

/** Photolangage : choisir une image. Config : question, options[{id,label,imageUrl?}]. Non corrigé. */
final class PhotolangageActivity extends AbstractChoiceActivity
{
    public static function type(): string { return 'photolangage'; }
}
