<?php

namespace App\Services;

use App\Contracts\SlotProvider;
use App\Data\Slot;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

/** Слоты по 60 минут из недельного графика (рабочие дни + часы). */
final class WeeklySlotProvider implements SlotProvider
{
    /**
     * Будущие слоты расписания с числом свободных мест.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @return Collection
     */
    public function upcoming(Schedule $schedule): Collection
    {
        $today = CarbonImmutable::today();
        $until = $this->lastDay();
        $taken = $this->takenSeats($schedule, now(), $until);

        return collect(CarbonPeriod::create($today, '1 day', $until))
            ->flatMap(fn ($day) => $this->startTimesOn($schedule, CarbonImmutable::instance($day)))
            ->filter(fn (CarbonImmutable $startsAt) => $startsAt->isFuture())
            ->map(fn (CarbonImmutable $startsAt) => new Slot(
                $startsAt,
                $schedule->seats(),
                (int) ($taken[$startsAt->toDateTimeString()] ?? 0),
            ))
            ->values();
    }

    /**
     * Слот, начинающийся в $startsAt, или null, если такого времени в расписании нет.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  CarbonImmutable  $startsAt  время начала слота
     * @return ?Slot
     */
    public function find(Schedule $schedule, CarbonImmutable $startsAt): ?Slot
    {
        $inRange = $startsAt->isFuture()
            && $startsAt->lte($this->lastDay());

        $exists = $inRange && $this->startTimesOn($schedule, $startsAt->startOfDay())
            ->contains(fn (CarbonImmutable $time) => $time->eq($startsAt));

        if (! $exists) {
            return null;
        }

        $taken = $schedule->bookings()->active()->where('starts_at', $startsAt)->count();

        return new Slot($startsAt, $schedule->seats(), $taken);
    }

    /**
     * Последний момент, на который можно записаться (горизонт — config/booking.php).
     *
     * @return CarbonImmutable
     */
    private function lastDay(): CarbonImmutable
    {
        return CarbonImmutable::today()->addDays((int) config('booking.days_ahead'))->endOfDay();
    }

    /**
     * Времена начала слотов в указанный день по рабочим часам расписания.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  CarbonImmutable  $day  день
     * @return Collection<int, CarbonImmutable>
     */
    private function startTimesOn(Schedule $schedule, CarbonImmutable $day): Collection
    {
        $workingDay = $schedule->workingDays->firstWhere('weekday', $day->dayOfWeekIso);

        if (! $workingDay) {
            return collect();
        }

        $first = $day->setTimeFromTimeString($workingDay->starts_at);
        $last = $day->setTimeFromTimeString($workingDay->ends_at)->subMinutes(Schedule::SLOT_MINUTES);

        if ($first->gt($last)) {
            return collect();
        }

        return collect(CarbonPeriod::create($first, Schedule::SLOT_MINUTES.' minutes', $last))
            ->map(fn ($time) => CarbonImmutable::instance($time));
    }

    /**
     * Занятые места по слотам одним запросом: ['2026-12-25 10:00:00' => 3, …].
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  CarbonInterface  $from  начало периода
     * @param  CarbonInterface  $until  конец периода
     * @return Collection
     */
    private function takenSeats(Schedule $schedule, CarbonInterface $from, CarbonInterface $until): Collection
    {
        return $schedule->bookings()
            ->active()
            ->whereBetween('starts_at', [$from, $until])
            ->toBase()
            ->selectRaw('starts_at, count(*) as taken')
            ->groupBy('starts_at')
            ->pluck('taken', 'starts_at');
    }
}
