<?php

namespace App\Services;

use App\Contracts\BookingWebhook;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Container\Attributes\Config;
use Illuminate\Http\Client\Factory as Http;

/** POST JSON на внешний URL с HMAC-подписью тела в заголовке X-Signature. */
final class HttpBookingWebhook implements BookingWebhook
{
    /** Адрес и секрет — из config/booking.php. */
    public function __construct(
        private readonly Http $http,
        #[Config('booking.webhook.url')] private readonly ?string $url,
        #[Config('booking.webhook.secret')] private readonly string $secret,
    ) {}

    /** {@inheritDoc} */
    public function send(string $event, Booking $booking): void
    {
        if (! $this->url) {
            return;
        }

        // Ленивая жадная загрузка: подгружаем только то, чего ещё нет.
        $booking->loadMissing(['client', 'schedule.owner']);

        $body = json_encode([
            'event' => $event,
            'booking' => (new BookingResource($booking))->resolve(),
        ], JSON_UNESCAPED_UNICODE);

        $this->http
            ->withHeaders(['X-Signature' => self::sign($body, $this->secret)])
            ->withBody($body, 'application/json')
            ->timeout(5)
            ->post($this->url)
            ->throw(); // ошибка → исключение → очередь повторит задачу
    }

    /** HMAC-SHA256 подпись тела запроса — по ней внешняя система проверяет отправителя. */
    public static function sign(string $body, string $secret): string
    {
        return hash_hmac('sha256', $body, $secret);
    }
}
