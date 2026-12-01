#!/usr/bin/env bash
# Installe le squelette Symfony 6.4 et Next.js 16 autour des fichiers du projet.
# Les fichiers déjà présents (les nôtres) ne sont jamais écrasés.
set -euo pipefail
ROOT="$(cd "$(dirname "$0")" && pwd)"
TMP="$(mktemp -d)"

echo "== Vérification des outils"
php -r 'version_compare(PHP_VERSION, "8.3.0", ">=") || exit(1);' || { echo "PHP 8.3 requis"; exit 1; }
command -v composer >/dev/null || { echo "composer manquant"; exit 1; }
command -v npm >/dev/null || { echo "npm manquant"; exit 1; }
command -v docker >/dev/null || echo "!! docker absent : MariaDB et Mercure devront être lancés autrement"

cp -n "$ROOT/backend/env.local.example" "$ROOT/backend/.env.local" || true
cp -n "$ROOT/frontend/env.local.example" "$ROOT/frontend/.env.local" || true

echo "== Back Symfony 6.4"
if [ ! -f "$ROOT/backend/composer.json" ]; then
  composer create-project symfony/skeleton:"6.4.*" "$TMP/backend" --no-interaction
  cp -rn "$TMP/backend/." "$ROOT/backend/"
fi
cd "$ROOT/backend"
composer require --no-interaction \
  "api-platform/core:^3.4" symfony/orm-pack symfony/security-bundle symfony/validator \
  symfony/serializer-pack symfony/mercure-bundle lexik/jwt-authentication-bundle \
  nelmio/cors-bundle
composer require --dev --no-interaction symfony/maker-bundle doctrine/doctrine-fixtures-bundle symfony/test-pack
php bin/console lexik:jwt:generate-keypair --skip-if-exists

echo "== Front Next.js 16"
if [ ! -f "$ROOT/frontend/package.json" ]; then
  npx --yes create-next-app@16 "$TMP/frontend" --ts --eslint --app --src-dir \
    --no-tailwind --import-alias "@/*" --use-npm --yes
  cp -rn "$TMP/frontend/." "$ROOT/frontend/"
fi
cd "$ROOT/frontend"
npm install antd@5 @ant-design/icons@5 @ant-design/v5-patch-for-react-19 @ant-design/nextjs-registry axios @jitsi/react-sdk

rm -rf "$TMP"
cat <<'EOF'

== Installation terminée. Pour lancer :
  docker compose up -d mariadb mercure phpmyadmin        # base + Mercure + phpMyAdmin seulement
  cd backend
  php bin/console doctrine:migrations:diff --no-interaction
  php bin/console doctrine:migrations:migrate --no-interaction
  php bin/console doctrine:fixtures:load --no-interaction
  symfony server:start -d --port=8000                    # ou : php -S 127.0.0.1:8000 -t public
  cd ../frontend && npm run dev                          # http://localhost:3000

Comptes fictifs (mot de passe demo1234) : pro@demo.fr, alice@demo.fr, bruno@demo.fr
EOF
