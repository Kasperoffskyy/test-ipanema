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

    public function __construct(private readonly BookingWebhook $webhook) {}

    public function handle(BookingEvent $event): void
    {
        $this->webhook->send($event->name(), $event->booking);
    }
}
