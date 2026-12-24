<?php

return [
    // Тестовый код подтверждения телефона (реальной отправки SMS нет).
    'otp_code' => env('BOOKING_OTP_CODE', '0000'),

    // На сколько дней вперёд клиент видит расписание.
    'days_ahead' => (int) env('BOOKING_DAYS_AHEAD', 14),

    // Сколько будущих записей один клиент может держать у одного администратора.
    'max_active_per_client' => (int) env('BOOKING_MAX_ACTIVE_PER_CLIENT', 3),

    'webhook' => [
        'url' => env('BOOKING_WEBHOOK_URL'),
        'secret' => env('BOOKING_WEBHOOK_SECRET', ''),
    ],
];
