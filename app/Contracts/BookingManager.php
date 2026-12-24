<?php

namespace App\Contracts;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonImmutable;

/** Создание и отмена записей клиентов. */
interface BookingManager
{
    /**
     * Записывает клиента на слот; не даёт превысить число мест.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  User  $client  клиент
     * @param  CarbonImmutable  $startsAt  время начала слота
     * @return Booking
     */
    public function book(Schedule $schedule, User $client, CarbonImmutable $startsAt): Booking;

    /**
     * Отменяет запись — место снова свободно.
     *
     * @param  Booking  $booking  запись
     * @return void
     */
    public function cancel(Booking $booking): void;
}
