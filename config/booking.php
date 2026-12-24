<?php

return [
    // Тестовый код подтверждения телефона (реальной отправки SMS нет).
    'otp_code' => env('BOOKING_OTP_CODE', '0000'),

    // На сколько дней вперёд клиент видит расписание.
    'days_ahead' => (int) env('BOOKING_DAYS_AHEAD', 14),

    'webhook' => [
        'url' => env('BOOKING_WEBHOOK_URL'),
        'secret' => env('BOOKING_WEBHOOK_SECRET', ''),
    ],
];
