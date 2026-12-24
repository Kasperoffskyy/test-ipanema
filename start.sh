#!/bin/sh
# Запуск проекта одной командой: ./start.sh
# Первый запуск создаёт .env со случайными ключом приложения, паролями БД и секретом webhook-а.
set -e
cd "$(dirname "$0")"

random() { head -c 32 /dev/urandom | base64 | tr -d '\n'; }
alnum() { head -c 64 /dev/urandom | base64 | tr -dc 'A-Za-z0-9' | head -c 24; }

if [ ! -f .env ]; then
    cp .env.example .env
    sed -i.bak \
        -e "s|^APP_KEY=.*|APP_KEY=base64:$(random)|" \
        -e "s|^DB_PASSWORD=.*|DB_PASSWORD=$(alnum)|" \
        -e "s|^DB_ROOT_PASSWORD=.*|DB_ROOT_PASSWORD=$(alnum)|" \
        -e "s|^BOOKING_WEBHOOK_SECRET=.*|BOOKING_WEBHOOK_SECRET=$(alnum)|" \
        .env
    rm -f .env.bak
    echo "Создан .env"
fi

docker compose up -d --build

port=$(grep '^APP_PORT=' .env | cut -d= -f2)
echo
echo "Готово: http://localhost:${port:-8000}  (первый старт MySQL — до минуты)"
echo "Тестовые учётки (код 0000): 77000000001, 77000000002 — администраторы, 77000000003 — клиент"
