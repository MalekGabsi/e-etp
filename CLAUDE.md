# PTUT e-ETP — règles du projet

Brique d'éducation thérapeutique du patient à distance (e-ETP) pour Sanomoov.
Cliente : Lidia Delrieu (Sanomoov). Référence : document 05 « Cadre technique de la brique e-ETP ».

## Pile imposée (identique à Sanomoov)
- Back : PHP 8.3, Symfony 6.4, API Platform 3, Doctrine ORM 3 + migrations, MariaDB 10.11 (`utf8mb4_unicode_ci`)
- Front : Next.js 16, React 19, TypeScript, Ant Design 5, police Nunito / Nunito Sans (comme le prototype Lovable ; le cadre doc 05 indiquait PT Sans — à confirmer avec Lidia), couleurs Sanomoov
- Temps réel : Mercure. Visio : Jitsi via `@jitsi/react-sdk`
- Toute nouvelle dépendance Composer / npm doit être validée par le référent technique.

## Règles
1. La brique n'utilise de Sanomoov que le **contrat** (entités listées dans `backend/SANOMOOV_MOCK.md` + 4 interfaces `App\Service\Etp\Contract`).
2. Ne jamais ajouter de propriété/colonne aux entités Sanomoov : tout va dans les tables `etp_*`.
3. Préfixe `etp` partout : tables `etp_*`, routes `/api/etp/…`, dossiers `Etp` / `etp`.
4. API : JSON, enveloppe `{ "status": "success", "data": … }`, erreurs `{ "message": … }` + bon code HTTP, pagination `nbPage` / `itemsPerPage`, dates UTC.
5. Chaque opération a une règle d'accès (Voter) et des tests, y compris les refus.
6. Données fictives uniquement (données de santé, RGPD).
7. Tables `etp_*` : traits `TimestampableTrait` + `UserTraceableTrait`.
8. Tout ce qui simule Sanomoov est listé dans `backend/SANOMOOV_MOCK.md` et doit pouvoir être supprimé à l'intégration.

## Principes repris du prototype Lovable
- Atelier versionné ; une séance démarrée fige une copie (snapshot) du contenu.
- Réponses append-only : chaque envoi = nouvelle tentative ; relancer une activité = nouvelle manche ; `clientId` idempotent.
- La vue patient ne reçoit jamais les bonnes réponses ni les notes privées.
- Restitution au groupe anonyme ; les formats non corrigés (émotions, photolangage, question ouverte) ont un score `null`.
- Les événements Mercure ne transportent aucune donnée de santé : ils disent seulement « rechargez », le client relit via l'API sécurisée.
