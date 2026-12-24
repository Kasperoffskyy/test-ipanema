<?php

namespace App\Contracts;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonImmutable;

/** Создание и отмена записей клиентов. */
interface BookingManager
{
    /** Записывает клиента на слот; не даёт превысить число мест. */
    public function book(Schedule $schedule, User $client, CarbonImmutable $startsAt): Booking;

    /** Отменяет запись — место снова свободно. */
    public function cancel(Booking $booking): void;
}
