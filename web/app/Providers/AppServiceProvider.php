<?php

namespace App\Providers;

use App\Contracts\BookingManager;
use App\Contracts\BookingWebhook;
use App\Contracts\PhoneVerifier;
use App\Contracts\ScheduleManager;
use App\Contracts\SlotProvider;
use App\Models\User;
use App\Services\BookingService;
use App\Services\FixedCodePhoneVerifier;
use App\Services\HttpBookingWebhook;
use App\Services\ScheduleService;
use App\Services\WeeklySlotProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Формы с кодом подтверждения: не больше 30 попыток в минуту с IP и 5 — на один номер (или аккаунт).
        RateLimiter::for('phone-code', fn (Request $request) => [
            Limit::perMinute(30)->by('ip:'.$request->ip()),
            Limit::perMinute(5)->by($request->user()
                ? 'user:'.$request->user()->getKey()
                : 'phone:'.User::normalizePhone($request->input('phone'))),
        ]);
        RateLimiter::for('webhook-sink', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));

        // N+1 ловим сразу: вне продакшена ленивая загрузка связей в цикле бросает исключение.
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
