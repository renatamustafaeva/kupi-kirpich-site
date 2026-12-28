#!/bin/bash
# Обновление сайта на Timeweb. Запуск из папки проекта в Git Bash: bash deploy.sh
# Данные на сервере (заявки, цены, пользователи) не трогает, перед миграциями копирует базу в ~/backups.
set -euo pipefail

SERVER=timeweb-sevbrik   # имя из ~/.ssh/config

if [ -n "$(git status --porcelain)" ]; then
    echo "Есть несохраненные изменения. Сначала сохраните их: git add -A && git commit -m \"что изменили\""
    exit 1
fi

git push
npm run build
tar -czf - -C public build | ssh "$SERVER" 'cat > ~/build.tgz'

ssh "$SERVER" 'bash -s' <<'REMOTE'
set -euo pipefail
cd ~/sevbrik
PHP=/opt/php84/bin/php   # та же версия, что у сайта в панели

git pull -q --ff-only
$PHP -d memory_limit=1024M ~/bin/composer install --no-dev --optimize-autoloader --no-interaction --quiet
tar -xzf ~/build.tgz -C public && rm ~/build.tgz

# Без этого миграции увидят старые настройки из кеша.
$PHP artisan config:clear

mkdir -p ~/backups && chmod 700 ~/backups
BACKUP=~/backups/db-$(date +%Y%m%d-%H%M%S).sqlite
$PHP -r '(new PDO("sqlite:database/database.sqlite"))->exec("VACUUM INTO \"".$argv[1]."\"");' "$BACKUP"

# Сначала миграции на копии: если там ошибка, рабочая база не тронута.
TRY=~/backups/try.sqlite
cp "$BACKUP" "$TRY"
DB_DATABASE="$TRY" $PHP artisan migrate --force
rm "$TRY"

$PHP artisan migrate --force
$PHP artisan optimize
$PHP artisan filament:optimize
REMOTE
echo "Готово: https://cy090343.tw1.ru"
