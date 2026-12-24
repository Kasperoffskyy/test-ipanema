<?php

namespace Database\Seeders;

use App\Contracts\BookingManager;
use App\Contracts\ScheduleManager;
use App\Contracts\SlotProvider;
use App\Enums\BookingFormat;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Тестовые учётки и расписания (код подтверждения у всех 0000).
 *
 * Сид идемпотентный: его можно запускать при каждом старте контейнера.
 * Без фабрик и Faker — работает в продакшен-образе без dev-зависимостей.
 * Данные создаются теми же сервисами, что и в приложении.
 */
class DemoSeeder extends Seeder
{
    /**
     * Создаёт двух администраторов (групповой и индивидуальный формат) и клиента с записями к обоим.
     *
     * @param  ScheduleManager  $schedules  сервис расписаний
     * @param  SlotProvider  $slots  источник слотов
     * @param  BookingManager  $bookings  сервис записей
     * @return void
     */
    public function run(ScheduleManager $schedules, SlotProvider $slots, BookingManager $bookings): void
    {
        $yoga = $this->admin($schedules, '77000000001', 'Анна', 'Йогина', 'Студия йоги «Ипанема»',
            slug: 'demo-yoga', format: BookingFormat::Group, capacity: 5, weekdays: range(1, 6), from: '10:00', to: '20:00');

        $barber = $this->admin($schedules, '77000000002', 'Марат', 'Бритвин', 'Барбершоп «Бритва»',
            slug: 'demo-barber', format: BookingFormat::Individual, capacity: 1, weekdays: range(1, 5), from: '09:00', to: '18:00');

        $client = User::firstOrCreate(
            ['phone' => '77000000003'],
            ['first_name' => 'Иван', 'last_name' => 'Клиентов'],
        );

        if ($client->bookings()->active()->upcoming()->doesntExist()) {
            foreach ([$yoga, $barber] as $schedule) {
                $slot = $slots->upcoming($schedule->load('workingDays'))->firstWhere(fn ($slot) => $slot->isAvailable());

                if ($slot) {
                    $bookings->book($schedule, $client, $slot->startsAt);
                }
            }
        }
    }

    /**
     * Администратор с расписанием на постоянной ссылке /c/{slug}.
     *
     * @param  ScheduleManager  $schedules  сервис расписаний
     * @param  string  $phone  телефон (цифры)
     * @param  string  $firstName  имя
     * @param  string  $lastName  фамилия
     * @param  string  $business  название бизнеса
     * @param  string  $slug  постоянная ссылка
     * @param  BookingFormat  $format  формат записи
     * @param  int  $capacity  максимум участников
     * @param  list<int>  $weekdays  рабочие дни ISO (1 — понедельник)
     * @param  string  $from  начало периода
     * @param  string  $to  конец рабочего дня
     * @return Schedule
     */
    private function admin(
        ScheduleManager $schedules,
        string $phone,
        string $firstName,
        string $lastName,
        string $business,
        string $slug,
        BookingFormat $format,
        int $capacity,
        array $weekdays,
        string $from,
        string $to,
    ): Schedule {
        $admin = User::firstOrCreate(
            ['phone' => $phone],
            ['first_name' => $firstName, 'last_name' => $lastName, 'business_name' => $business],
        );

        if ($admin->schedule()->exists()) {
            return $admin->schedule; // не затираем то, что поменяли руками на стенде
        }

        $days = array_fill_keys($weekdays, ['starts_at' => $from, 'ends_at' => $to]);
        $schedule = $schedules->save($admin, $format, $capacity, $days);
        $schedule->forceFill(['slug' => $slug])->save();

        return $schedule;
    }
}
