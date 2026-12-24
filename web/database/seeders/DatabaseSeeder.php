<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Точка входа сидов: демо-данные для показа прототипа.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Запускает сиды.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
