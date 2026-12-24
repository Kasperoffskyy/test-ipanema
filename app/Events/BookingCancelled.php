<?php

namespace App\Events;

use App\Contracts\BookingEvent;
use App\Models\Booking;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/** Клиент отменил запись. Рассылается после коммита транзакции. */
final class BookingCancelled implements BookingEvent, ShouldDispatchAfterCommit
{
    use Dispatchable, SerializesModels;

    /** Создаёт событие по отменённой записи. */
    public function __construct(public Booking $booking) {}

    /** {@inheritDoc} */
    public function name(): string
    {
        return 'booking.cancelled';
    }
}
