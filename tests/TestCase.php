<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * База для тестов: чистая БД, без сборки Vite, фиксированное «сейчас».
 */
abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /** Понедельник, 08:00 по времени приложения: все слоты дня ещё в будущем. */
    protected const NOW = '2027-01-04 08:00:00';

    /**
     * Общая подготовка каждого теста.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->travelTo(self::NOW);
    }
}
