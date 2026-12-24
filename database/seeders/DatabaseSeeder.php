<?php

namespace Database\Seeders;

use App\Contracts\ScheduleManager;
use App\Enums\BookingFormat;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Демо-данные: групповое расписание, чтобы сразу было что показать.
 * Без фабрик — сидер работает и в продакшен-образе без dev-зависимостей.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Создаёт демо-администратора (телефон 77000000001, код 0000) с расписанием по ссылке /c/demo.
     */
    public function run(ScheduleManager $schedules): void
    {
        $admin = User::firstOrCreate(
            ['phone' => '77000000001'],
            ['first_name' => 'Анна', 'last_name' => 'Демо', 'business_name' => 'Студия йоги «Ипанема»'],
        );

        $days = array_fill_keys(range(1, 7), ['starts_at' => '10:00', 'ends_at' => '20:00']);

        $schedules->save($admin, BookingFormat::Group, 5, $days)
            ->forceFill(['slug' => 'demo'])
            ->save();
    }
}
