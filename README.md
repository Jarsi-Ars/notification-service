## Notification Service

Микросервис уведомлений (SMS/Email) на Laravel 12.  
Массовые рассылки, приоритетные очереди, статусы доставки.

**✅ Сделано** 
- API рассылки и статусов
- приоритетные очереди
- идемпотентность
- моки провайдеров
- retry
- интеграционные тесты
- docker-стек
- Swagger

**❌ Не сделано**
- exactly-once
- аутентификация

---

### Стек

- PHP 8.3 (Laravel 12)
- PostgreSQL 18
- RabbitMQ 4
- Redis 8
- Nginx
- Swagger

---

### Архитектура

> POST /api/notifications  
1. Проверка Idempotency-Key (Idempotency-Key - UUID обязателен)  
2. NotificationService: сохраняет запрос + по сообщению на получателя (status=queued)  
3. SendNotificationJob: очередь по приоритету  
    - notifications-transactional  
    - notifications-marketing  
4. Воркер вызывает мок-провайдера (SMS/Email)  
5. Статус сообщения: queued - sent - delivered / failed  

> GET /api/subscribers/{id}/notifications

История и текущие статусы сообщений подписчика из PostgreSQL

---

### Запуск проекта

Требования для запуска:
- наличие Docker: `docker -v`
- наличие Docker Compose: `docker compose version`
- наличие Make: `make -v`
- docker/.env заполнен данными: `cp docker/.env.example docker/.env`
- .env заполнен данными: `cp .env.example .env`

Инструкция по запуску:
1. Собрать образы, поднять стек, накатить миграции и демо-данные: `make setup`
2. Проверка приложения: http://localhost:8080/api/documentation

---

### Запуск тестов

1. Создать тестовую БД: `make init-db-test`
2. Запустить интеграционные тесты: `make test`

---

### Makefile команды

- Разворачивание проекта и запуск стенда: `make setup`
- Поднять все контейнеры: `make up`
- Остановить контейнеры: `make down`
- Перезапустить все сервисы: `make restart`
- Список контейнеров: `make ps`
- Войти в php-fpm контейнер: `make sh`
- Логи всех сервисов: `make logs`
- Раскатить новые миграции: `make migrate`
- Пересоздать схему: `make migratefresh`
- Создать тестовую БД: `init-db-test`
- Запустить интеграционные тесты: `make test`

---

### Мок-провайдеры

Внешние шлюзы - заглушки. Поведение задаётся маркерами в тексте сообщения (для проверки статусов и retry):
- `DELIVER_ME` - успешная доставка (`delivered`)
- `FAIL_ME` - постоянная ошибка (`failed`)
- `RETRY_ME` - временная ошибка шлюза (повтор, до 3 попыток)
