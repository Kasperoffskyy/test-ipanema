<?php

namespace Database\Factories;

use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Фабрика расписаний.
 *
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    /**
     * Индивидуальное расписание нового администратора, без рабочих дней.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'format' => BookingFormat::Individual,
            'capacity' => 1,
        ];
    }

    /**
     * Групповой формат с заданным числом мест.
     *
     * @param  int  $capacity  максимум участников
     * @return static
     */
    public function group(int $capacity): static
    {
        return $this->state(['format' => BookingFormat::Group, 'capacity' => $capacity]);
    }

    /**
     * Все дни недели рабочие с $from до $to.
     *
     * @param  string  $from  начало периода
     * @param  string  $to  конец рабочего дня
     * @return static
     */
    public function everyDay(string $from = '09:00', string $to = '18:00'): static
    {
        return $this->afterCreating(fn (Schedule $schedule) => $schedule->workingDays()->createMany(
            collect(range(1, 7))->map(fn (int $weekday) => [
                'weekday' => $weekday,
                'starts_at' => $from,
                'ends_at' => $to,
            ]),
        ));
    }
}
