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

- `resources/views/site/` – страницы, `resources/views/layouts/site.blade.php` – шапка, футер, формы
- `config/site.php` – заголовки и описания для поиска, вопросы и ответы, сертификаты
- `public/css/site.css`, `public/js/site.js` – стили и скрипты, сборка не нужна
- `public/img/`, `public/video/` – фото и ролики
- товары, цены и заявки – в админке

Проверка: `php artisan test`. Старый прототип одним файлом остался в истории репозитория (коммит 7bf2922).

## Временный сайт

https://cy090343.tw1.ru, хостинг Timeweb. Обновить: `bash deploy.sh` в Git Bash. Закрыт от индексации, пока в `.env` на сервере `APP_ENV` не `production`.
