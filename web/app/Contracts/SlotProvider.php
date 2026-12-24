<?php

namespace App\Contracts;

use App\Data\Slot;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Откуда берутся слоты расписания и сколько в них свободных мест. */
interface SlotProvider
{
    /**
     * Будущие слоты расписания с числом свободных мест.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @return Collection<int, Slot> будущие слоты расписания
     */
    public function upcoming(Schedule $schedule): Collection;

    /**
     * Слот, начинающийся в $startsAt, или null, если такого времени в расписании нет.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  CarbonImmutable  $startsAt  время начала слота
     * @return ?Slot
     */
    public function find(Schedule $schedule, CarbonImmutable $startsAt): ?Slot;
}
