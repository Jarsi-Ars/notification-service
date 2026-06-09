DC = docker compose -f docker/docker-compose.yaml

up:
	$(DC) up -d --build

down:
	$(DC) down

sh:
	$(DC) exec php-fpm sh

setup:
	$(DC) exec php-fpm composer install
	$(DC) exec php-fpm php artisan key:generate --no-interaction
	$(DC) exec php-fpm php artisan migrate --force

migrate:
	$(DC) exec php-fpm php artisan migrate

test:
	$(DC) exec php-fpm php artisan test
