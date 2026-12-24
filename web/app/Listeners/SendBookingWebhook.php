<?php

namespace App\Listeners;

use App\Contracts\BookingEvent;
use App\Contracts\BookingWebhook;
use Illuminate\Contracts\Queue\ShouldQueue;

/** Отправляет любое событие записи во внешнюю систему, в фоне через очередь (Redis). */
final class SendBookingWebhook implements ShouldQueue
{
    public int $tries = 5;

    public array $backoff = [10, 30, 60, 300];

    /**
     * Получает отправителя через контейнер — по интерфейсу.
     *
     * @param  BookingWebhook  $webhook  отправитель webhook-ов
     */
    public function __construct(private readonly BookingWebhook $webhook) {}

    /**
     * Отправляет событие во внешнюю систему; при ошибке очередь повторит попытку.
     *
     * @param  BookingEvent  $event  событие
     * @return void
     */
    public function handle(BookingEvent $event): void
    {
        $this->webhook->send($event->name(), $event->booking);
    }
}
