DC = docker compose -f docker/docker-compose.yaml --env-file docker/.env

up: ## Поднять все контейнеры
	$(DC) up -d --build

down: ## Остановить контейнеры
	$(DC) down

restart: ## Перезапустить все сервисы
	$(DC) restart

ps: ## Список контейнеров
	$(DC) ps

sh: ## Войти в php-fpm контейнер
	$(DC) exec php-fpm sh

logs: ## Логи всех сервисов
	$(DC) logs -f

setup: ## Первоначальная настройка стенда
	$(DC) exec php-fpm composer install
	$(DC) exec php-fpm php artisan key:generate --no-interaction
	$(DC) exec php-fpm php artisan migrate --force
	$(DC) exec php-fpm php artisan db:seed --force

migrate: ## Раскатить новые миграции
	$(DC) exec php-fpm php artisan migrate

migrate-fresh: ## Пересоздать схему
	$(DC) exec php-fpm php artisan migrate:fresh --force

test: ## Запустить интеграционные тесты на тестовой БД
	$(DC) exec php-fpm php artisan migrate:fresh --database=pgsql_testing --force
	$(DC) exec php-fpm php artisan test
