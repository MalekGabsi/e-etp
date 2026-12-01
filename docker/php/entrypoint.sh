#!/bin/sh
# Démarrage du back dans Docker : dépendances, clés JWT, base de données, données de démo, serveur.
set -e
cd /app

echo "[back] composer install"
composer install --no-interaction --prefer-dist

echo "[back] clés JWT"
php bin/console lexik:jwt:generate-keypair --skip-if-exists

echo "[back] schéma de la base"
if ! ls migrations/Version*.php >/dev/null 2>&1; then
  php bin/console doctrine:migrations:diff --no-interaction
fi
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

# Données de démo seulement si la base est vide (pour ne pas effacer les tests en cours).
if php bin/console dbal:run-sql "SELECT COUNT(*) AS n FROM profile" | grep -qE '^\s*0\s*$'; then
  echo "[back] chargement des données de démo"
  php bin/console doctrine:fixtures:load --no-interaction
fi

echo "[back] prêt sur http://localhost:8000"
exec php -S 0.0.0.0:8000 -t public
