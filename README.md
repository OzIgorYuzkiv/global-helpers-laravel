# Установка пакета #

В `composer.json` прописать репозиторий:
```
"repositories": [
     {
       "type": "git",
       "url": "git@bitbucket.org:genioteamerp/global-helpers-laravel.git"
     }
]
```
Установить пакет с помощью Composer:

```composer require crmoz/global-helpers-laravel:dev-master```

Прописать в config/app.php сервис провайдер ``GlobalHelpers\ServiceProvider::class``

Запускаем команду `php artisan vendor:publish`

# Настройка логгирования в БД#

Запускаем команду ``php artisan migrate``

В настройках нужно указать драйвер для логгов в БД (global-helpers/general.php):
``'logger_driver' => 'db' ``

Для отслеживания логов будет роут:
`http://site.com/global-helpers/logs`

Этот url нужно использовать в http://proj.crmoz.com

В файл .env нужно указать `GLOBAL_HELPERS_TOKEN` , который был сгенерирован на сайте проектов.
В некоторых случаях может понадобиться чистка роутов и конфигов.
``
php artisan route:clear
php artisan config:clear
``