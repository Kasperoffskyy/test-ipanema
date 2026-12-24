<?php

namespace App\Contracts;

use App\Data\Slot;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Откуда берутся слоты расписания и сколько в них свободных мест. */
interface SlotProvider
{
    /** @return Collection<int, Slot> будущие слоты расписания */
    public function upcoming(Schedule $schedule): Collection;

    /** Слот, начинающийся в $startsAt, или null, если такого времени в расписании нет. */
    public function find(Schedule $schedule, CarbonImmutable $startsAt): ?Slot;
}
