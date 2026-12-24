# Онлайн-запись — прототип

Сервис онлайн-записи для сервисного бизнеса: администратор регистрируется по телефону, настраивает рабочие дни и формат записи и получает ссылку. По ссылке клиенты сами записываются на свободное время.

**Тестовый стенд:** https://test-ipanema.vavellit.com

## Тестовые учётки

Код подтверждения у всех номеров — **0000**.

| Роль | Телефон | Что есть |
|---|---|---|
| Администратор, групповой формат (до 5 человек) | `77000000001` | Студия йоги, пн–сб 10:00–20:00, ссылка [/c/demo-yoga](https://test-ipanema.vavellit.com/c/demo-yoga) |
| Администратор, индивидуальный формат | `77000000002` | Барбершоп, пн–пт 09:00–18:00, ссылка [/c/demo-barber](https://test-ipanema.vavellit.com/c/demo-barber) |
| Клиент | `77000000003` | По одной записи к обоим администраторам |

Можно и зарегистрироваться самому: «Регистрация» → любой номер → код 0000.

## Запуск

Нужен только Docker (Docker Desktop или Docker Engine с compose).

```sh
git clone https://github.com/Kasperoffskyy/test-ipanema.git
cd test-ipanema
./docker/start.sh
```

Откройте http://localhost:8000. Первый старт MySQL занимает до минуты.

`docker/start.sh` при первом запуске создаёт `docker/.env` из `docker/.env.example` со случайными ключом приложения, паролями БД и секретом webhook-а, затем выполняет `docker compose up -d --build`. При старте контейнер сам применяет миграции и загружает демо-данные (`SEED_DEMO=true`; сид не затирает ручные правки).

Без `start.sh`, например в PowerShell: в папке `docker` скопируйте `.env.example` в `.env`, впишите в `APP_KEY` любой ключ вида `base64:<32 случайных байта в base64>` и выполните `docker compose up -d --build`.

Порт меняется в `docker/.env` (`APP_PORT`). Остановка — `docker compose down` в папке `docker`, полный сброс с базой — `docker compose down -v`.

### Тесты

```sh
cd docker
INSTALL_DEV=true docker compose build app
docker compose run --rm --no-deps app php artisan test
```

Тесты идут на SQLite в памяти и не трогают MySQL.

## Что внутри

```
web/     — Laravel-приложение (app, resources, tests, …)
docker/  — Dockerfile, docker-compose.yml, nginx.conf, entrypoint.sh, start.sh, .env.example
```

**Стек:** PHP 8.5, Laravel 13, MySQL 8.4, Redis 7 (кэш, сессии, очередь), Blade + Vue 3 (Vite), свой CSS на дизайн-токенах (`web/resources/css/app.css`), шрифт Inter.

**Контейнеры** (`docker-compose.yml`): `app` (php-fpm), `queue` (воркер очереди), `web` (nginx), `mysql`, `redis`. MySQL и Redis работают во внутренней сети без выхода наружу. Наружу открыт только `web` на `127.0.0.1`.

### Функции из ТЗ

| Требование | Где |
|---|---|
| Регистрация администратора (имя, фамилия, телефон, бизнес), вход по телефону и коду 0000 | `AuthController`, `RegisterRequest`, `LoginRequest`, `PhoneCodeRequest` |
| Рабочие дни, часы, формат (индивидуальный / групповой с лимитом), слот 60 минут | `ScheduleController`, `ScheduleManager` → `ScheduleService` |
| Уникальная ссылка на календарь | `schedules.slug`, маршрут `/c/{slug}` |
| Клиент видит расписание, выбирает дату и время, записывается с подтверждением телефона | `CalendarController`, `SlotProvider` → `WeeklySlotProvider`, Vue `SlotPicker` |
| Лимит участников не превышается | `BookingService::book` — транзакция и блокировка строки расписания (`SELECT … FOR UPDATE`) |
| Кабинет клиента: записи ко всем администраторам, отмена, место освобождается | `BookingController`, `BookingPolicy` |
| Webhook во внешнюю систему | события `BookingCreated` / `BookingCancelled` → очередь Redis → `BookingWebhook` → `HttpBookingWebhook` (HMAC-подпись) |
| Имитация внешней системы | `POST /webhook-sink` (неверная подпись → 401), журнал на [/webhooks](https://test-ipanema.vavellit.com/webhooks) |

### Устройство кода

- **Интерфейсы** в `app/Contracts`: `PhoneVerifier`, `SlotProvider`, `BookingManager`, `ScheduleManager`, `BookingWebhook`, `BookingEvent`. Контроллеры и сервисы зависят только от них. Привязки к реализациям собраны в одном месте — `AppServiceProvider::$singletons`. Например, чтобы вместо тестового кода 0000 подключить настоящий SMS-шлюз, достаточно новой реализации `PhoneVerifier` и одной строки в провайдере.
- **Eloquent и связи:** `User` → `schedule` / `bookings`, `Schedule` → `owner` / `workingDays` / `bookings`, `Booking` → `schedule` / `client`. Скоупы `active()` и `upcoming()`, касты в enum и даты.
- **Загрузка связей:** списки грузятся жадно (`with('schedule.owner')`, `with('client')`), в webhook-е связи догружаются через `loadMissing`. Вне продакшена включён `Model::preventLazyLoading()`, поэтому случайный N+1 сразу падает с ошибкой.
- **Индексы:** `users.phone` unique; `schedules.user_id` и `schedules.slug` unique; `working_days (schedule_id, weekday)` unique; `bookings (schedule_id, starts_at, cancelled_at)` — для подсчёта мест в слоте; `bookings (user_id, starts_at)` — для кабинета клиента.
- **Отмена** — это `cancelled_at`, а не удаление: история остаётся, а свободные места считаются только по активным записям.
- **Vue внутри Blade:** страницы рендерит Blade, интерактивные части — Vue-компоненты (`web/resources/js/components`: выбор слота, телефон с кодом, рабочие часы, формат записи, отмена с подтверждением). Они монтируются через `<x-vue name="…" :props="…">`. Остальной DOM Vue не компилирует, поэтому пользовательский текст не может стать шаблоном.

### Тесты

`tests/Feature` (26 тестов): регистрация и вход, настройка расписания, генерация слотов, запись гостя и вошедшего клиента, лимит мест в индивидуальном и групповом формате, повторная запись, время вне расписания, кабинет с записями к разным администраторам, отмена и освобождение места, запрет отмены чужой записи, отправка webhook-а с подписью, приём webhook-а заглушкой.

## Что можно доделать

- Настоящая отправка SMS (новая реализация `PhoneVerifier`) и ограничение попыток ввода кода.
- Перерывы внутри рабочего дня, исключения (праздники, отпуск), часовые пояса администраторов.
- Уведомления клиенту и администратору о записи и отмене.

## ИИ и время

- Инструменты: Claude Code (модель Claude Opus 5.5) — код, тесты, Docker, выкат на стенд. Постановка, ревью решений и правки по ходу — вручную.
- Затраченное время: _заполнить_.
