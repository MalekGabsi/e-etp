<?php

namespace App\Controller\Etp;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/** Conventions d'API Sanomoov : enveloppe { status, data }, pagination nbPage / itemsPerPage. */
trait EtpApiTrait
{
    private function ok(mixed $data, int $status = 200): JsonResponse
    {
        return new JsonResponse(['status' => 'success', 'data' => $data], $status);
    }

    private function body(Request $request): array
    {
        $data = json_decode($request->getContent() ?: '{}', true);
        if (!is_array($data)) {
            throw new \InvalidArgumentException('Corps JSON invalide.');
        }
        return $data;
    }

    /** @return array{0:int,1:int} [page, itemsPerPage] */
    private function pagination(Request $request): array
    {
        $page = max(1, $request->query->getInt('nbPage', 1));
        $per = min(100, max(1, $request->query->getInt('itemsPerPage', 20)));
        return [$page, $per];
    }
}
