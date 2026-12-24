<?php

namespace App\Contracts;

use App\Models\Booking;

/** Отправка событий о записях во внешнюю систему. */
interface BookingWebhook
{
    public function send(string $event, Booking $booking): void;
}
