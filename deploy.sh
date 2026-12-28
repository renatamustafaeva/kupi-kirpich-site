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
PHP=/opt/php85/bin/php   # та же версия, что у сайта в панели

git pull -q --ff-only
$PHP -d memory_limit=1024M ~/bin/composer install --no-dev --optimize-autoloader --no-interaction --quiet
tar -xzf ~/build.tgz -C public && rm ~/build.tgz

mkdir -p ~/backups && chmod 700 ~/backups
$PHP -r '(new PDO("sqlite:database/database.sqlite"))->exec("VACUUM INTO \"".$argv[1]."\"");' ~/backups/db-$(date +%Y%m%d-%H%M%S).sqlite

$PHP artisan migrate --force
$PHP artisan optimize
$PHP artisan filament:optimize

# Хостинг не пускает ссылкой из public_html в папку проекта, поэтому файлы копируются, а index.php вызывает проект.
cp -r public/. ~/public_html/
echo "<?php require '$HOME/sevbrik/public/index.php';" > ~/public_html/index.php
REMOTE
echo "Готово: https://cy090343.tw1.ru"
