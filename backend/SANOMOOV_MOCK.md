# Ce qui simule Sanomoov (à retirer à l'intégration)

Pendant le PTUT, ces fichiers jouent le rôle de Sanomoov. À l'intégration, on les supprime
et on garde uniquement la brique (`src/Entity/Etp`, `src/Service/Etp`, `src/Controller/Etp`,
`src/Security/Voter`, `src/EventListener/EtpExceptionListener.php`).

## Entités du contrat (§ 4.1) — existent déjà dans Sanomoov
- `src/Entity/User.php`, `ProfileType.php`, `Establishment.php`, `Profile.php`
- `src/Entity/ActType.php`, `ActSubType.php`, `ActModality.php`, `Act.php`
- `src/Entity/Appointment.php`, `PatientAppointment.php`
- `src/Entity/Traits/TimestampableTrait.php`, `UserTraceableTrait.php`
- (`QuestionTestType` n'est pas encore simulé : pas utilisé tant que la question des enquêtes n'est pas tranchée)

## Services du contrat (§ 4.3)
- `src/SanomoovMock/Service/*` + les 4 alias en bas de `config/services.yaml`

## Authentification (§ 4.2)
- `config/packages/security.yaml`, `config/packages/lexik_jwt_authentication.yaml`
- `src/SanomoovMock/Controller/MockAuthController.php` (`GET /api/get-current-user`)
- `src/SanomoovMock/Controller/MockAgendaController.php` (`GET /api/mock/patients`, `POST /api/mock/appointments` : remplace l'agenda Sanomoov)
- `src/SanomoovMock/EventListener/LoginResponseListener.php` (`POST /api/login`)
- `config/routes/sanomoov_mock.yaml`

## Divers
- `src/SanomoovMock/EventListener/AuditListener.php` (remplissage des colonnes d'audit)
- `src/SanomoovMock/DataFixtures/DemoFixtures.php` (données fictives)

## Points à vérifier avec l'équipe Sanomoov
- Forme exacte de la réponse de `GET /api/get-current-user` (document 02 § 5).
- Existence d'un mécanisme d'audit équivalent à `AuditListener`.
- Choix API Platform (ressources) ou contrôleurs classiques pour les routes `/api/etp/…`
  (ici : contrôleurs, pour respecter l'enveloppe `{ status, data }`).
