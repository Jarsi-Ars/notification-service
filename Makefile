DC = docker compose -f docker/docker-compose.yaml --env-file docker/.env

up: ## Поднять все контейнеры
	$(DC) up -d --build

down: ## Остановить контейнеры
	$(DC) down

restart: ## Перезапустить все сервисы
	$(DC) restart

ps: ## Список контейнеров
	$(DC) ps

sh: ## Войти в sh контейнера (service=php-fpm по умолчанию)
	$(DC) exec $${service:-php-fpm} sh

logs: ## Логи всех сервисов
	$(DC) logs -f

setup: ## Первоначальная настройка стенда
	$(DC) exec php-fpm composer install
	$(DC) exec php-fpm php artisan key:generate --no-interaction
	$(DC) exec php-fpm php artisan migrate --force

migrate: ## Раскатить новые миграции
	$(DC) exec php-fpm php artisan migrate
