<?php

namespace App\Contracts;

use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\User;

/** Настройка расписания администратора. */
interface ScheduleManager
{
    /**
     * @param  array<int, array{starts_at: string, ends_at: string}>  $days  ключ — день недели ISO (1–7)
     */
    public function save(User $owner, BookingFormat $format, int $capacity, array $days): Schedule;
}
