# PTUT e-ETP — brique Sanomoov (prototype, données fictives)

Première tranche verticale : **programme → atelier → rendez-vous ETP → activité lancée en direct → réponse patient → résultats chez le pro**.

## Lancer avec Docker uniquement (recommandé pour tester)

Seul prérequis : **Docker** (avec Docker Compose). Pas besoin de PHP, Composer, Node ni Symfony.

```bash
git clone <url-du-depot> ptut-etp
cd ptut-etp
docker compose up --build
```

Le premier lancement prend quelques minutes (téléchargement des images et des dépendances).
Quand le terminal affiche `[back] prêt` et `Ready` côté front, ouvrir **http://localhost:3000**.

| Service | Adresse |
| --- | --- |
| Application | http://localhost:3000 |
| API (back) | http://localhost:8000 |
| phpMyAdmin | http://localhost:8081 (serveur `mariadb`, utilisateur `etp`, mot de passe `etp`) |

- Arrêter : `Ctrl+C`, ou `docker compose down` (les données sont gardées).
- Repartir de zéro (efface la base) : `docker compose down -v` puis `docker compose up`.
- Les données de démo sont chargées automatiquement au premier lancement, quand la base est vide.

## Installation pour développer sans Docker pour le back et le front

Prérequis : PHP 8.3, Composer, Node 20+, Docker (pour MariaDB et Mercure), et idéalement la CLI Symfony.

```bash
cd ~/fie5/ptut-etp
chmod +x setup.sh && ./setup.sh
```

Le script crée le squelette Symfony 6.4 et Next.js 16 **autour** de nos fichiers (il n'écrase rien),
installe les dépendances et génère les clés JWT.

## Lancer

```bash
docker compose up -d mariadb mercure phpmyadmin   # seulement la base, Mercure et phpMyAdmin
cd backend
php bin/console doctrine:migrations:diff -n
php bin/console doctrine:migrations:migrate -n
php bin/console doctrine:fixtures:load -n
symfony server:start -d --port=8000        # ou : php -S 127.0.0.1:8000 -t public
cd ../frontend && npm run dev              # http://localhost:3000
```

Comptes fictifs (mot de passe `demo1234`) :

| Compte | Rôle |
| --- | --- |
| pro@demo.fr | Professionnelle de santé, anime le rendez-vous de démo |
| alice@demo.fr, bruno@demo.fr | Patients inscrits |
| chloe@demo.fr | Patiente **non** inscrite (doit être refusée) |

## Scénario de démo

1. Fenêtre 1 : `pro@demo.fr` → « Ouvrir le cockpit » → choisir l'atelier → **Démarrer**.
2. Fenêtre 2 (navigation privée) : `alice@demo.fr` → « Rejoindre la séance ».
3. Le pro clique **Lancer** sur le quiz : la question apparaît chez Alice, elle répond, le pro voit la réponse.
4. Le pro clique « Montrer les résultats au groupe », puis **Clôturer** : Alice revient à la visio.

## Organisation

```
backend/src/
  Entity/Etp/              tables etp_* (la brique)
  Service/Etp/             logique de séance, contrat (4 interfaces), types d'activités
  Controller/Etp/          routes /api/etp/…
  Security/Voter/          règles d'accès
  Entity/*.php (hors Etp), SanomoovMock/   SIMULATION de Sanomoov (voir backend/SANOMOOV_MOCK.md)
frontend/src/
  lib/jwtAxios.ts, lib/useAuthUser.ts      même contrat que Sanomoov
  app/etp/…                                tableau de bord, éditeur d'atelier, cockpit, séance patient
  components/activities/                   éditeur, player, résultats de chaque type d'activité
```

## Routes de l'API

| Méthode | Route | Accès |
| --- | --- | --- |
| POST | /api/login | public |
| GET | /api/get-current-user | connecté |
| GET/POST | /api/etp/programs, PUT/DELETE /api/etp/programs/{id} | pro de santé, même établissement |
| GET/POST | /api/etp/workshops, POST /api/etp/workshops/{id}/versions | pro de santé, même établissement |
| GET | /api/etp/activity-types | pro de santé |
| GET | /api/etp/appointments | connecté (ses propres RDV ETP) |
| GET | /api/etp/appointments/{id}/video-room | animateur ou participant |
| POST | /api/etp/appointments/{id}/session | animateur |
| GET | /api/etp/appointments/{id}/session | animateur (vue complète) ou participant (vue patient) |
| GET | /api/etp/appointments/{id}/session/results | animateur (toutes les réponses de la séance) |
| POST | …/session/launch, /stop, /share, /end | animateur |
| POST | …/session/answers | participant |

## Ajouter un type d'activité
1. Back : une classe dans `backend/src/Service/Etp/Activity/` qui implémente `ActivityTypeInterface`.
2. Front : un cas dans `ActivityEditor`, `ActivityPlayer`, `ActivityResults` et `ACTIVITY_LABELS`.

## Reste à faire (prochaines tranches)
- Tests PHPUnit des routes, dont les refus (patiente non inscrite, autre établissement).
- Documentation OpenAPI des routes `/api/etp`.
- Écran de projection séparé, mode « afficher sur l'écran du pro », enquêtes avant/après.
- Résultats par patient (fiche patient), export, anonymisation.
- Médias (images du photolangage), autres formats d'activités.
- Couleurs exactes de la charte Sanomoov (`frontend/src/app/layout.tsx`).
