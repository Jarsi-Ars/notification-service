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

migrate: ## Раскатить новые миграции
	$(DC) exec php-fpm php artisan migrate

migrate-fresh: ## Пересоздать схему
	$(DC) exec php-fpm php artisan migrate:fresh --force

init-db-test: ## Создать тестовую БД notifications_test
	$(DC) exec -T postgres psql -U postgres -c "CREATE DATABASE notifications_test" || true

test: ## Запустить интеграционные тесты на тестовой БД
	$(DC) exec php-fpm php artisan migrate:fresh --database=pgsql_testing --force
	$(DC) exec php-fpm php artisan test

setup: ## Разворачивание проекта и запуск стенда
	$(DC) up -d --build --wait
	$(DC) exec php-fpm composer install --no-interaction --no-progress
	$(DC) exec php-fpm php artisan key:generate --no-interaction
	$(DC) exec php-fpm php artisan migrate --force
	$(DC) exec php-fpm php artisan db:seed --force
