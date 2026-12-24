<?php

namespace App\Services;

use App\Contracts\ScheduleManager;
use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/** Сохранение расписания администратора. */
final class ScheduleService implements ScheduleManager
{
    /**
     * Создаёт или обновляет расписание администратора вместе с рабочими днями.
     *
     * @param  User  $owner  администратор
     * @param  BookingFormat  $format  формат записи
     * @param  int  $capacity  максимум участников
     * @param  array<int, array{starts_at: string, ends_at: string}>  $days  ключ — день недели (1–7)
     * @return Schedule
     */
    public function save(User $owner, BookingFormat $format, int $capacity, array $days): Schedule
    {
        return DB::transaction(function () use ($owner, $format, $capacity, $days) {
            $schedule = $owner->schedule()->updateOrCreate([], [
                'format' => $format,
                'capacity' => $format === BookingFormat::Group ? $capacity : 1,
            ]);

            $schedule->workingDays()->delete();
            $schedule->workingDays()->createMany(
                collect($days)->map(fn (array $hours, int $weekday) => [
                    'weekday' => $weekday,
                    'starts_at' => $hours['starts_at'],
                    'ends_at' => $hours['ends_at'],
                ])->values(),
            );

            return $schedule;
        });
    }
}
