<?php

namespace App\Services;

use App\Contracts\BookingWebhook;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Http\Client\Factory as Http;

/** POST JSON на внешний URL с HMAC-подписью тела в заголовке X-Signature. */
final class HttpBookingWebhook implements BookingWebhook
{
    /**
     * HTTP-клиент Laravel приходит из контейнера.
     *
     * @param  Http  $http  HTTP-клиент
     */
    public function __construct(private readonly Http $http) {}

    /**
     * Отправляет событие по записи во внешнюю систему.
     *
     * @param  string  $event  событие
     * @param  Booking  $booking  запись
     * @return void
     */
    public function send(string $event, Booking $booking): void
    {
        $url = config('booking.webhook.url');

        // Без секрета подпись бессмысленна — не отправляем.
        if (! $url || ! config('booking.webhook.secret')) {
            return;
        }

        // Ленивая жадная загрузка: подгружаем только то, чего ещё нет.
        $booking->loadMissing(['client', 'schedule.owner']);

        $body = json_encode([
            'event' => $event,
            'booking' => (new BookingResource($booking))->resolve(),
        ], JSON_UNESCAPED_UNICODE);

        $this->http
            ->withHeaders(['X-Signature' => self::sign($body, (string) config('booking.webhook.secret'))])
            ->withBody($body, 'application/json')
            ->timeout(5)
            ->post($url)
            ->throw(); // ошибка → исключение → очередь повторит задачу
    }

    /**
     * HMAC-SHA256 подпись тела запроса — по ней внешняя система проверяет отправителя.
     *
     * @param  string  $body  тело запроса
     * @param  string  $secret  секрет подписи
     * @return string
     */
    public static function sign(string $body, string $secret): string
    {
        return hash_hmac('sha256', $body, $secret);
    }
}
