# Деплой

## Подготовка

1. Скопировать `.env.production` в `.env` и заполнить:
   ```bash
   cp .env.production .env
   # Отредактировать .env:
   #   APP_KEY - сгенерировать: php artisan key:generate
   #   APP_URL - домен сайта
   #   DB_PASSWORD - надёжный пароль
   #   SESSION_DOMAIN - домен сайта
   ```

2. Закинуть логотип в `public/logo.png`

3. Убрать из репозитория:
   - `example_import.xlsx`
   - Логотип из корня проекта

## Запуск

```bash
# Собрать и запустить
docker compose up -d --build

# Сгенерировать ключ (если APP_KEY пустой)
docker compose exec app php artisan key:generate

# Запустить миграции
docker compose exec app php artisan migrate --force

# Очистить кэш
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

## Проверка

```bash
# Статус контейнеров
docker compose ps

# Логи
docker compose logs -f

# Открыть в браузере
http://your-domain.com
```

## Бэкап БД

```bash
docker compose exec db pg_dump -U postgres test > backup_$(date +%Y%m%d).sql
```

## Обновление

```bash
git pull
docker compose up -d --build
docker compose exec app php artisan migrate --force
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```
