<?php

namespace Tests\Feature;

use App\Contracts\SlotProvider;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonImmutable;
use Tests\TestCase;

/**
 * Генерация 60-минутных слотов из недельного графика.
 */
class SlotProviderTest extends TestCase
{
    /**
     * Слоты строятся только по рабочим дням и часам, с шагом 60 минут.
     *
     * @return void
     */
    public function test_builds_hourly_slots_for_working_days(): void
    {
        $schedule = Schedule::factory()->create();
        $schedule->workingDays()->create(['weekday' => 1, 'starts_at' => '09:00', 'ends_at' => '12:00']); // пн

        $slots = app(SlotProvider::class)->upcoming($schedule->load('workingDays'));
        $times = $slots->map(fn ($slot) => $slot->startsAt->format('Y-m-d H:i'))->all();

        // Сегодня (пн 04.01) и следующий понедельник (11.01); 14 дней вперёд включают ещё 18.01.
        $this->assertSame([
            '2027-01-04 09:00', '2027-01-04 10:00', '2027-01-04 11:00',
            '2027-01-11 09:00', '2027-01-11 10:00', '2027-01-11 11:00',
            '2027-01-18 09:00', '2027-01-18 10:00', '2027-01-18 11:00',
        ], $times);
    }

    /**
     * Прошедшие слоты не показываются, занятые места считаются, отменённые — нет.
     *
     * @return void
     */
    public function test_skips_past_and_counts_taken_seats(): void
    {
        $this->travelTo('2027-01-04 10:30:00');
        $schedule = Schedule::factory()->group(3)->create();
        $schedule->workingDays()->create(['weekday' => 1, 'starts_at' => '09:00', 'ends_at' => '13:00']);

        $this->book($schedule, '2027-01-04 11:00');
        $this->book($schedule, '2027-01-04 11:00');
        $this->book($schedule, '2027-01-04 11:00', cancelled: true);

        $today = app(SlotProvider::class)->upcoming($schedule->load('workingDays'))
            ->filter(fn ($slot) => $slot->startsAt->isToday())
            ->mapWithKeys(fn ($slot) => [$slot->startsAt->format('H:i') => $slot->free()])
            ->all();

        $this->assertSame(['11:00' => 1, '12:00' => 3], $today);
    }

    /**
     * find() узнаёт только реальные слоты расписания.
     *
     * @return void
     */
    public function test_find_rejects_times_outside_schedule(): void
    {
        $schedule = Schedule::factory()->everyDay('09:00', '18:00')->create()->load('workingDays');
        $slots = app(SlotProvider::class);

        $this->assertNotNull($slots->find($schedule, CarbonImmutable::parse('2027-01-05 10:00')));
        $this->assertNull($slots->find($schedule, CarbonImmutable::parse('2027-01-05 10:30')), 'не начало часа');
        $this->assertNull($slots->find($schedule, CarbonImmutable::parse('2027-01-05 18:00')), 'после окончания');
        $this->assertNull($slots->find($schedule, CarbonImmutable::parse('2027-01-03 10:00')), 'в прошлом');
        $this->assertNull($slots->find($schedule, CarbonImmutable::parse('2027-02-01 10:00')), 'дальше 14 дней');
    }

    /**
     * Создаёт запись напрямую в БД (минуя сервис) для подготовки данных.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  string  $startsAt  время начала слота
     * @param  bool  $cancelled  создать уже отменённой
     * @return Booking
     */
    private function book(Schedule $schedule, string $startsAt, bool $cancelled = false): Booking
    {
        return $schedule->bookings()->create([
            'user_id' => User::factory()->create()->id,
            'starts_at' => $startsAt,
            'cancelled_at' => $cancelled ? now() : null,
        ]);
    }
}
