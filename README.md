# СевБрик, завод гибкого камня

Сайт на Laravel, админка на Filament. Локально открывается в Herd: http://sevbrik.test

## Первый запуск на новом компьютере

    composer install
    copy .env.example .env
    php artisan key:generate
    php artisan migrate

## Вход в админку

Адрес: http://sevbrik.test/admin. Создать пользователя (пароль команда спросит сама):

    php artisan make:filament-user

Потом выдать ему доступ, подставив свою почту:

    php artisan tinker --execute="App\Models\User::where('email', 'ПОЧТА')->update(['is_admin' => true]);"

## Где что лежит

- **Тексты, фото, цены, реквизиты, калькулятор живут в базе и правятся в админке.** Правка в файлах ниже на готовый сайт уже не влияет.
- `database/content/` – начальные тексты страниц (загружаются один раз миграцией) и заготовки новых блоков `_new.html`
- `config/site.php` – список полей раздела «Настройки» и начальные значения. Вставка вида `[phone]` в тексте берется отсюда
- `app/Support/Content.php` собирает страницу, `app/Support/BlockHtml.php` принимает правки редактора
- `public/js/editor.js` – визуальный редактор: любая страница с `?edit=1` после входа в админку
- `public/css/site.css`, `public/js/site.js` – стили и скрипты, сборка не нужна
- `public/uploads/` – загруженные фото и ролики, в Git не попадают

Проверка: `php artisan test`. Старый прототип одним файлом остался в истории репозитория (коммит 7bf2922).

## Временный сайт

https://cy090343.tw1.ru, хостинг Timeweb. Обновить: `bash deploy.sh` в Git Bash. Закрыт от индексации, пока в `.env` на сервере `APP_ENV` не `production`.

## Основной домен

Адрес сайта задает `APP_URL` в `.env` на сервере. С `REDIRECT_TO_MAIN=true` все остальные адреса (технический, www, http) отвечают 301 на него. Включать только после того, как новый домен открывается по https: с редиректом сертификат не выпустят. Затем `php artisan optimize`.
