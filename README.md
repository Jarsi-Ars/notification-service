## Notification Service

Микросервис уведомлений (SMS/Email) на Laravel 12.  
Массовые рассылки, приоритетные очереди, статусы доставки.

---

### Стек

- PHP 8.3 (Laravel 12)
- PostgreSQL 18
- Redis 8
- RabbitMQ 4
- Nginx

---

### Инструкция по разворачиваю проекта

1. Клонировать репозиторий - `git clone <url> notification-service && cd notification-service`
2. Скопировать конфиг приложения и заполнить данными - `cp .env.example .env`
3. Поднять контейнеры - `make up`
4. Раскатить миграции - `make setup`
5. Проверить, что приложение работает штатно (должны получить 200 OK статус) - `curl -I http://localhost:8080/up`

## Команды

```bash
make up       # поднять контейнеры (сборка + запуск)
make down     # остановить
make sh       # зайти в php-fpm
make migrate  # применить миграции
make test     # запустить тесты
```
