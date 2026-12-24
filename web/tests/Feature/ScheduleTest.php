<?php

namespace Tests\Feature;

use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\User;
use Tests\TestCase;

/**
 * Настройка расписания администратором.
 */
class ScheduleTest extends TestCase
{
    /**
     * Сохранение создаёт расписание, рабочие дни и уникальную ссылку.
     *
     * @return void
     */
    public function test_admin_creates_group_schedule(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/schedule', [
            'format' => 'group',
            'capacity' => 8,
            'days' => [1, 3],
            'hours' => [
                1 => ['starts_at' => '09:00', 'ends_at' => '12:00'],
                2 => ['starts_at' => '09:00', 'ends_at' => '12:00'], // не отмечен — не сохраняется
                3 => ['starts_at' => '14:00', 'ends_at' => '18:00'],
            ],
        ])->assertRedirect(route('schedule.edit'));

        $schedule = $admin->schedule()->with('workingDays')->first();
        $this->assertSame(BookingFormat::Group, $schedule->format);
        $this->assertSame(8, $schedule->seats());
        $this->assertSame([1, 3], $schedule->workingDays->pluck('weekday')->all());
        $this->assertNotEmpty($schedule->slug);

        $this->actingAs($admin)->get('/schedule')
            ->assertOk()
            ->assertSee(route('calendar.show', $schedule), false);
    }

    /**
     * У индивидуального формата всегда одно место, повторное сохранение заменяет дни.
     *
     * @return void
     */
    public function test_individual_format_has_one_seat_and_update_replaces_days(): void
    {
        $admin = User::factory()->create();
        Schedule::factory()->group(10)->everyDay()->for($admin, 'owner')->create();
        $slug = $admin->schedule->slug;

        $this->actingAs($admin)->put('/schedule', [
            'format' => 'individual',
            'capacity' => 10,
            'days' => [5],
            'hours' => [5 => ['starts_at' => '10:00', 'ends_at' => '11:00']],
        ])->assertSessionHasNoErrors();

        $schedule = $admin->schedule()->with('workingDays')->first();
        $this->assertSame(1, $schedule->seats());
        $this->assertCount(1, $schedule->workingDays);
        $this->assertSame($slug, $schedule->slug, 'ссылка не меняется при правке');
        $this->assertDatabaseCount('schedules', 1);
    }

    /**
     * Рабочее время короче часа и пустой список дней не принимаются.
     *
     * @return void
     */
    public function test_validation(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put('/schedule', ['format' => 'individual', 'days' => []])
            ->assertSessionHasErrors('days');

        $this->actingAs($admin)->put('/schedule', [
            'format' => 'individual',
            'days' => [1],
            'hours' => [1 => ['starts_at' => '10:00', 'ends_at' => '10:30']],
        ])->assertSessionHasErrors('hours.1');

        $this->actingAs($admin)->put('/schedule', [
            'format' => 'group', 'capacity' => 1, 'days' => [1],
            'hours' => [1 => ['starts_at' => '10:00', 'ends_at' => '12:00']],
        ])->assertSessionHasErrors('capacity');

        $this->assertDatabaseCount('schedules', 0);
    }
}
