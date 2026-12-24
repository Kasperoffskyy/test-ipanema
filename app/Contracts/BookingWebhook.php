<?php

namespace App\Contracts;

use App\Models\Booking;

/** Отправка событий о записях во внешнюю систему. */
interface BookingWebhook
{
    /** Отправляет событие $event (booking.created, booking.cancelled) по записи $booking. */
    public function send(string $event, Booking $booking): void;
}
