#!/usr/bin/env bash
set -e
cd "$(dirname "$0")/.."
composer install --no-interaction
npm ci
npm run build
if [ ! -f .env ]; then
  cp .env.example .env
  sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env
  php artisan key:generate
fi
if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
  php artisan migrate --force --seed
  php artisan db:seed --force --class='Database\Seeders\curso'
  SENHA=$(openssl rand -hex 6)
  SENHA=$SENHA php artisan tinker --execute='App\Models\User::query()->update(["password" => Illuminate\Support\Facades\Hash::make(getenv("SENHA"))]);'
  echo "Login: adm@admsenac.com  Senha: $SENHA" | tee storage/app/senha-demo.txt
fi
cat storage/app/senha-demo.txt
php artisan serve --host=0.0.0.0 --port=8000
