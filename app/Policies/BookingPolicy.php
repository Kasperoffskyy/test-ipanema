<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /** Отменить может только сам клиент. */
    public function cancel(User $user, Booking $booking): bool
    {
        return $booking->client()->is($user);
    }
}
