<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

/** Права на действия с записями. */
class BookingPolicy
{
    /** Отменить может только сам клиент. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $booking->client()->is($user);
    }
}
