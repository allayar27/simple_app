# Livewire Lab

Демонстрационный каталог продуктов на TALL stack. Проект показывает работу Laravel, Livewire 4, Flux UI и Blaze compiler с минимальным количеством JavaScript.

## Возможности

- каталог продуктов и категорий из SQLite;
- поиск и фильтрация через Livewire computed properties;
- динамический размер страницы: 5, 10 или 20 товаров;
- серверная пагинация;
- `wire:intersect` для подготовки следующей страницы;
- Livewire event dispatch между компонентами;
- модальное окно с деталями продукта на Flux UI;
- светлая и тёмная темы;
- фабрики, сидеры и Feature-тесты.

## Технологии

- PHP 8.5 в Docker;
- Laravel 13;
- Livewire 4;
- Flux UI 2;
- Blaze compiler;
- Tailwind CSS 4;
- Vite 8;
- SQLite;
- Nginx.

## Требования

Для запуска понадобятся:

- Git;
- Docker Desktop с Docker Compose;
- Node.js 22 и npm для сборки frontend-ассетов.

Локально устанавливать PHP и Composer не требуется.

## Первый запуск

Клонируйте репозиторий и перейдите в каталог проекта:

```bash
git clone <repository-url>
cd simple_app
```

Создайте локальный файл окружения:

```bash
cp .env.example .env
```

Установите frontend-зависимости и соберите CSS/JS:

```bash
npm ci
npm run build
```

Соберите PHP image и сгенерируйте уникальный ключ Laravel:

```bash
docker compose build php
docker compose run --rm --no-deps php php artisan key:generate
```

Запустите приложение:

```bash
docker compose up -d
```

После запуска приложение доступно по адресу:

```text
http://localhost:8080
```

При старте PHP-контейнер автоматически:

1. создаёт SQLite-файл;
2. запускает миграции;
3. запускает сидеры;
4. очищает кэш Blade.

В базу добавляются 5 категорий и 40 демонстрационных продуктов.

## Ежедневная разработка

Исходники подключены в контейнер через bind mount. Изменения в Blade, Livewire-компонентах и других PHP-файлах применяются после обычного обновления страницы.

Запуск сервисов:

```bash
docker compose up -d
```

Просмотр логов:

```bash
docker compose logs -f php nginx
```

Остановка:

```bash
docker compose down
```

Проверка состояния:

```bash
docker compose ps
```

## Работа с CSS и JavaScript

Для разработки с автоматической пересборкой:

```bash
npm run dev
```

Для production-сборки:

```bash
npm run build
```

Каталог `public/build` не добавляется в Git, поэтому после чистого клонирования необходимо выполнить `npm run build`.

## Artisan и Composer

Команды Laravel выполняются внутри PHP-контейнера:

```bash
docker compose exec php php artisan about
docker compose exec php php artisan route:list
docker compose exec php php artisan migrate
docker compose exec php php artisan db:seed
```

Установка Composer-пакета:

```bash
docker compose exec php composer require vendor/package
```

После изменения `composer.json` или `composer.lock` пересоберите PHP image:

```bash
docker compose up -d --build php
```

## База данных

Проект использует SQLite. В Docker база хранится в persistent volume по пути:

```text
/var/www/html/storage/app/database.sqlite
```

Повторный запуск сидеров:

```bash
docker compose exec php php artisan db:seed --force
```

Полное пересоздание таблиц и демонстрационных данных:

```bash
docker compose exec php php artisan migrate:fresh --seed
```

Удаление контейнеров вместе с базой и остальными volumes:

```bash
docker compose down -v
```

Команда `down -v` безвозвратно удаляет локальную SQLite-базу проекта.

## Тесты и качество кода

Запуск тестов:

```bash
docker compose exec php php artisan test
```

Запуск конкретного набора тестов:

```bash
docker compose exec php php artisan test --filter=LivewireDemoTest
```

Форматирование PHP-кода:

```bash
docker compose exec php vendor/bin/pint
```

## Полезные команды

Очистить кэши Laravel:

```bash
docker compose exec php php artisan optimize:clear
```

Очистить только Blade-кэш:

```bash
docker compose exec php php artisan view:clear
```

Пересобрать и перезапустить весь проект:

```bash
npm run build
docker compose up -d --build
```

## Переменные окружения

Основные настройки находятся в `.env`:

```dotenv
APP_NAME="Livewire Lab"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080
DB_CONNECTION=sqlite
```

Файл `.env` содержит локальные и секретные значения и не должен попадать в Git. В репозитории хранится только `.env.example`.

Docker Compose загружает Laravel-переменные через `env_file`. Путь к SQLite переопределяется в `docker-compose.yml`, потому что внутри контейнера база находится в Docker volume.

## Структура проекта

```text
app/Livewire/                 Livewire-компоненты каталога и модального окна
app/Models/                   модели Product и Category
database/factories/           фабрики тестовых данных
database/migrations/          миграции SQLite
database/seeders/             сидеры категорий и продуктов
resources/views/livewire/     Blade-шаблоны Livewire
resources/views/components/   кастомная пагинация
docker/php/                   PHP image, entrypoint и OPcache
docker/nginx/                 конфигурация Nginx
tests/Feature/                Feature-тесты приложения
```

## Решение проблем

### Изменения Blade не появились

Обычно достаточно обновить страницу. При необходимости очистите Blade-кэш:

```bash
docker compose exec php php artisan view:clear
```

### Изменения CSS не появились

Пересоберите frontend:

```bash
npm run build
```

После этого выполните жёсткое обновление страницы в браузере.

### Ошибка `Vite manifest not found`

Frontend-ассеты ещё не собраны:

```bash
npm ci
npm run build
```

### Ошибка `No application encryption key has been specified`

Сгенерируйте `APP_KEY` и пересоздайте PHP-контейнер:

```bash
docker compose run --rm --no-deps php php artisan key:generate
docker compose up -d --force-recreate php
```

### Порт 8080 занят

Измените порт Nginx в `docker-compose.yml`:

```yaml
ports:
  - "8081:80"
```

После этого обновите `APP_URL` в `.env` и перезапустите сервисы.

## Лицензия

Проект распространяется по лицензии MIT.
