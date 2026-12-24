<?php

namespace App\Services;

use App\Contracts\BookingManager;
use App\Contracts\SlotProvider;
use App\Events\BookingCancelled;
use App\Events\BookingCreated;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Запись клиентов с защитой от превышения мест и отмена записей. */
final class BookingService implements BookingManager
{
    /**
     * Слоты берутся через интерфейс SlotProvider.
     *
     * @param  SlotProvider  $slots  источник слотов
     */
    public function __construct(private readonly SlotProvider $slots) {}

    /**
     * Записывает клиента на слот; не даёт превысить число мест.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  User  $client  клиент
     * @param  CarbonImmutable  $startsAt  время начала слота
     * @return Booking
     */
    public function book(Schedule $schedule, User $client, CarbonImmutable $startsAt): Booking
    {
        return DB::transaction(function () use ($schedule, $client, $startsAt) {
            // Блокируем строку расписания: параллельные записи к одному администратору
            // идут по очереди, и подсчёт свободных мест не устареет до вставки.
            $schedule = Schedule::query()
                ->with('workingDays')
                ->lockForUpdate()
                ->findOrFail($schedule->getKey());

            $slot = $this->slots->find($schedule, $startsAt);

            if (! $slot?->isAvailable()) {
                throw ValidationException::withMessages(['starts_at' => 'Это время уже занято или недоступно.']);
            }

            $alreadyBooked = $schedule->bookings()->active()
                ->where('starts_at', $startsAt)
                ->whereBelongsTo($client, 'client')
                ->exists();

            if ($alreadyBooked) {
                throw ValidationException::withMessages(['starts_at' => 'Вы уже записаны на это время.']);
            }

            // Один клиент не может занять всё расписание.
            $limit = (int) config('booking.max_active_per_client');
            $active = $schedule->bookings()->active()->upcoming()->whereBelongsTo($client, 'client')->count();

            if ($active >= $limit) {
                throw ValidationException::withMessages(['starts_at' => "У вас уже {$active} записи к этому администратору — это максимум."]);
            }

            $booking = $schedule->bookings()->create([
                'user_id' => $client->getKey(),
                'starts_at' => $startsAt,
            ]);

            BookingCreated::dispatch($booking);

            return $booking;
        });
    }

    /**
     * После отмены запись перестаёт считаться в слоте — место освобождается.
     *
     * @param  Booking  $booking  запись
     * @return void
     */
    public function cancel(Booking $booking): void
    {
        // Условное обновление: две параллельные отмены не отправят событие дважды.
        $cancelled = $booking->isCancellable() && Booking::query()
            ->whereKey($booking->getKey())
            ->whereNull('cancelled_at')
            ->update(['cancelled_at' => now()]) === 1;

        if (! $cancelled) {
            throw ValidationException::withMessages(['booking' => 'Эту запись уже нельзя отменить.']);
        }

        BookingCancelled::dispatch($booking->refresh());
    }
}
