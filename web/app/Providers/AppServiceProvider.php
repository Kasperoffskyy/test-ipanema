<?php

namespace App\Providers;

use App\Contracts\BookingManager;
use App\Contracts\BookingWebhook;
use App\Contracts\PhoneVerifier;
use App\Contracts\ScheduleManager;
use App\Contracts\SlotProvider;
use App\Services\BookingService;
use App\Services\FixedCodePhoneVerifier;
use App\Services\HttpBookingWebhook;
use App\Services\ScheduleService;
use App\Services\WeeklySlotProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

/** Регистрация сервисов приложения в контейнере. */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Контракт → реализация. Код приложения зависит только от интерфейсов:
     * заменить тестовый код на SMS-шлюз или webhook на очередь брокера — одна строка здесь.
     */
    public array $singletons = [
        PhoneVerifier::class => FixedCodePhoneVerifier::class,
        SlotProvider::class => WeeklySlotProvider::class,
        BookingWebhook::class => HttpBookingWebhook::class,
        BookingManager::class => BookingService::class,
        ScheduleManager::class => ScheduleService::class,
    ];

    /**
     * Настройки Eloquent.
     *
     * @return void
     */
    public function boot(): void
    {
        // N+1 ловим сразу: вне продакшена ленивая загрузка связей в цикле бросает исключение.
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
