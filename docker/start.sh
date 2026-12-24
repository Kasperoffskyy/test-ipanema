#!/bin/sh
# Запуск проекта одной командой: ./start.sh
# Первый запуск создаёт .env со случайными паролями БД и секретом webhook-а;
# пустой APP_KEY заполняется всегда. Адрес и порт можно задать при первом запуске:
#   APP_URL=https://example.com APP_PORT=8080 ./start.sh
set -e
cd "$(dirname "$0")"

random() { head -c 32 /dev/urandom | base64 | tr -d '\n'; }
alnum() { head -c 64 /dev/urandom | base64 | tr -dc 'A-Za-z0-9' | head -c 24; }
setenv() { sed -i.bak "s|^$1=.*|$1=$2|" .env && rm -f .env.bak; }

if [ ! -f .env ]; then
    cp .env.example .env
    setenv DB_PASSWORD "$(alnum)"
    setenv DB_ROOT_PASSWORD "$(alnum)"
    setenv BOOKING_WEBHOOK_SECRET "$(alnum)"
    if [ -n "$APP_URL" ]; then setenv APP_URL "$APP_URL"; fi
    if [ -n "$APP_PORT" ]; then setenv APP_PORT "$APP_PORT"; fi
    echo "Создан .env"
fi

if grep -q '^APP_KEY=$' .env; then
    setenv APP_KEY "base64:$(random)"
fi

docker compose up -d --build

port=$(grep '^APP_PORT=' .env | cut -d= -f2)
echo
echo "Готово: http://localhost:${port:-8000}  (первый старт MySQL — до минуты)"
echo "Тестовые учётки (код 0000): 77000000001, 77000000002 — администраторы, 77000000003 — клиент"
