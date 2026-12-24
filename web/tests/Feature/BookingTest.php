<?php

namespace Tests\Feature;

use App\Contracts\BookingManager;
use App\Events\BookingCancelled;
use App\Events\BookingCreated;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/**
 * Запись клиентов по публичной ссылке, лимит мест, кабинет и отмена.
 */
class BookingTest extends TestCase
{
    private const SLOT = '2027-01-05 10:00';

    /**
     * Подготовка: события записи перехватываются, webhook в этих тестах не нужен.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        Event::fake([BookingCreated::class, BookingCancelled::class]);
    }

    /**
     * Публичная страница показывает расписание администратора.
     *
     * @return void
     */
    public function test_public_calendar_shows_slots(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();

        $this->get(route('calendar.show', $schedule))
            ->assertOk()
            ->assertSee($schedule->owner->full_name)
            ->assertSee('2027-01-05 10:00');
    }

    /**
     * Гость записывается с именем, телефоном и кодом: создаётся клиент, он входит.
     *
     * @return void
     */
    public function test_guest_books_and_becomes_client(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();

        $this->post(route('calendar.book', $schedule), [
            'starts_at' => self::SLOT,
            'first_name' => 'Иван',
            'last_name' => 'Петров',
            'phone' => '+7 701 000 00 01',
            'code' => '0000',
        ])->assertRedirect(route('bookings.index'));

        $client = User::firstWhere('phone', '77010000001');
        $this->assertAuthenticatedAs($client);
        $this->assertDatabaseHas('bookings', [
            'schedule_id' => $schedule->id,
            'user_id' => $client->id,
            'starts_at' => self::SLOT.':00',
        ]);
        Event::assertDispatched(BookingCreated::class);
    }

    /**
     * Гость с неверным кодом не записывается.
     *
     * @return void
     */
    public function test_guest_needs_valid_code(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();

        $this->post(route('calendar.book', $schedule), [
            'starts_at' => self::SLOT, 'first_name' => 'Иван', 'last_name' => 'Петров',
            'phone' => '77010000001', 'code' => '9999',
        ])->assertSessionHasErrors('code');

        $this->assertDatabaseCount('bookings', 0);
    }

    /**
     * Индивидуальный формат: второй клиент на то же время не попадает.
     *
     * @return void
     */
    public function test_individual_slot_takes_one_client(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();

        $this->actingAs(User::factory()->create())
            ->post(route('calendar.book', $schedule), ['starts_at' => self::SLOT])
            ->assertSessionHasNoErrors();

        $this->actingAs(User::factory()->create())
            ->post(route('calendar.book', $schedule), ['starts_at' => self::SLOT])
            ->assertSessionHasErrors('starts_at');

        $this->assertSame(1, $schedule->bookings()->count());
    }

    /**
     * Групповой формат: ровно capacity участников, дальше — отказ.
     *
     * @return void
     */
    public function test_group_slot_never_exceeds_capacity(): void
    {
        $schedule = Schedule::factory()->group(3)->everyDay()->create();
        $bookings = app(BookingManager::class);
        $startsAt = CarbonImmutable::parse(self::SLOT);

        foreach (range(1, 3) as $i) {
            $bookings->book($schedule, User::factory()->create(), $startsAt);
        }

        $this->expectException(ValidationException::class);

        try {
            $bookings->book($schedule, User::factory()->create(), $startsAt);
        } finally {
            $this->assertSame(3, $schedule->bookings()->active()->count());
        }
    }

    /**
     * Один клиент не может занять два места в одном слоте.
     *
     * @return void
     */
    public function test_client_cannot_book_same_slot_twice(): void
    {
        $schedule = Schedule::factory()->group(5)->everyDay()->create();
        $client = User::factory()->create();

        $this->actingAs($client)->post(route('calendar.book', $schedule), ['starts_at' => self::SLOT]);
        $this->actingAs($client)->post(route('calendar.book', $schedule), ['starts_at' => self::SLOT])
            ->assertSessionHasErrors('starts_at');

        $this->assertSame(1, $schedule->bookings()->count());
    }

    /**
     * Время вне расписания или в прошлом отклоняется.
     *
     * @return void
     */
    public function test_cannot_book_time_outside_schedule(): void
    {
        $schedule = Schedule::factory()->everyDay('09:00', '18:00')->create();
        $client = User::factory()->create();

        foreach (['2027-01-05 10:30', '2027-01-05 20:00', '2027-01-03 10:00'] as $time) {
            $this->actingAs($client)->post(route('calendar.book', $schedule), ['starts_at' => $time])
                ->assertSessionHasErrors('starts_at');
        }

        $this->assertDatabaseCount('bookings', 0);
    }

    /**
     * Кабинет клиента показывает записи к разным администраторам.
     *
     * @return void
     */
    public function test_client_sees_bookings_to_different_admins(): void
    {
        $client = User::factory()->create();
        $yoga = Schedule::factory()->everyDay()->for(User::factory()->create(['business_name' => 'Йога']), 'owner')->create();
        $barber = Schedule::factory()->everyDay()->for(User::factory()->create(['business_name' => 'Барбер']), 'owner')->create();

        $bookings = app(BookingManager::class);
        $bookings->book($yoga, $client, CarbonImmutable::parse(self::SLOT));
        $bookings->book($barber, $client, CarbonImmutable::parse('2027-01-06 15:00'));

        $this->actingAs($client)->get('/bookings')
            ->assertOk()
            ->assertSee('Йога')
            ->assertSee('Барбер');
    }

    /**
     * Отмена освобождает место: в индивидуальный слот снова можно записаться.
     *
     * @return void
     */
    public function test_cancel_frees_the_seat(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();
        $first = User::factory()->create();
        $booking = app(BookingManager::class)->book($schedule, $first, CarbonImmutable::parse(self::SLOT));

        $this->actingAs($first)->delete(route('bookings.destroy', $booking))->assertSessionHasNoErrors();

        $this->assertNotNull($booking->fresh()->cancelled_at);
        Event::assertDispatched(BookingCancelled::class);

        $this->actingAs(User::factory()->create())
            ->post(route('calendar.book', $schedule), ['starts_at' => self::SLOT])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, $schedule->bookings()->active()->count());
    }

    /**
     * Чужую запись отменить нельзя.
     *
     * @return void
     */
    public function test_cannot_cancel_someone_elses_booking(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();
        $booking = app(BookingManager::class)
            ->book($schedule, User::factory()->create(), CarbonImmutable::parse(self::SLOT));

        $this->actingAs(User::factory()->create())
            ->delete(route('bookings.destroy', $booking))
            ->assertForbidden();

        $this->assertNull($booking->fresh()->cancelled_at);
    }

    /**
     * Администратор видит, кто к нему записан.
     *
     * @return void
     */
    public function test_admin_sees_clients_of_his_schedule(): void
    {
        $schedule = Schedule::factory()->group(5)->everyDay()->create();
        $client = User::factory()->create(['first_name' => 'Ольга', 'last_name' => 'Смирнова']);
        app(BookingManager::class)->book($schedule, $client, CarbonImmutable::parse(self::SLOT));

        $this->actingAs($schedule->owner)->get('/schedule')
            ->assertOk()
            ->assertSee('Ольга Смирнова')
            ->assertSee('1 из 5');
    }

    /**
     * Один клиент не может занять всё расписание: не больше 3 будущих записей к администратору.
     *
     * @return void
     */
    public function test_client_active_bookings_are_limited(): void
    {
        $schedule = Schedule::factory()->everyDay()->create();
        $client = User::factory()->create();
        $bookings = app(BookingManager::class);

        foreach (['10:00', '11:00', '12:00'] as $time) {
            $bookings->book($schedule, $client, CarbonImmutable::parse("2027-01-05 $time"));
        }

        $this->actingAs($client)
            ->post(route('calendar.book', $schedule), ['starts_at' => '2027-01-05 13:00'])
            ->assertSessionHasErrors('starts_at');

        $this->assertSame(3, $schedule->bookings()->count());
    }
}
