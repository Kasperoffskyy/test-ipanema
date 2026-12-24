<?php

namespace App\Contracts;

use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\User;

/** Настройка расписания администратора. */
interface ScheduleManager
{
    /**
     * Создаёт или обновляет расписание администратора вместе с рабочими днями.
     *
     * @param  User  $owner  администратор
     * @param  BookingFormat  $format  формат записи
     * @param  int  $capacity  максимум участников
     * @param  array<int, array{starts_at: string, ends_at: string}>  $days  ключ — день недели ISO (1–7)
     * @return Schedule
     */
    public function save(User $owner, BookingFormat $format, int $capacity, array $days): Schedule;
}
