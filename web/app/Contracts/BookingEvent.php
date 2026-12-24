<?php

namespace App\Contracts;

use App\Models\Booking;

/** Общий контракт событий записи: на него подписан webhook-слушатель. */
interface BookingEvent
{
    public Booking $booking { get; }

    /**
     * Имя события во внешней системе, например booking.created.
     *
     * @return string
     */
    public function name(): string;
}
