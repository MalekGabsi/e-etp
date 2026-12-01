<?php

// SIMULATION Sanomoov — à supprimer à l'intégration (voir SANOMOOV_MOCK.md).

namespace App\SanomoovMock\EventListener;

use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

/** POST /api/login répond { "status": "success", "token": "<jwt>" } comme Sanomoov. */
#[AsEventListener(event: 'lexik_jwt_authentication.on_authentication_success')]
final class LoginResponseListener
{
    public function __invoke(AuthenticationSuccessEvent $event): void
    {
        $event->setData(['status' => 'success', 'token' => $event->getData()['token'] ?? null]);
    }
}
