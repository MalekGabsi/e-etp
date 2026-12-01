<?php

namespace App\Service\Etp\Contract;

use App\Entity\Profile;

/** Accès à la salle de visio d'une séance (contrat § 4.3). */
interface VideoRoomProvider
{
    public function getAccess(int $appointmentId, Profile $profile): VideoRoomAccess;
}
