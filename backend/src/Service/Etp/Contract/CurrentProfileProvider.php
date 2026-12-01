<?php

namespace App\Service\Etp\Contract;

use App\Entity\Profile;

/** Qui est connecté, avec quel profil courant (contrat § 4.3). Implémenté par Sanomoov à l'intégration. */
interface CurrentProfileProvider
{
    public function getCurrentProfile(): Profile;

    public function isHealthcareProvider(Profile $profile): bool;
}
