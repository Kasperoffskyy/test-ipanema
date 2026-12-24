<?php

namespace App\Http\Controllers;

use App\Contracts\ScheduleManager;
use App\Http\Requests\ScheduleRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Кабинет администратора: настройка расписания и записи к нему. */
class ScheduleController extends Controller
{
    /**
     * Форма расписания, ссылка для клиентов и ближайшие записи по слотам.
     *
     * @param  Request  $request  HTTP-запрос
     * @return View
     */
    public function edit(Request $request): View
    {
        $schedule = $request->user()->schedule()->with('workingDays')->first();

        // Ближайшие записи к администратору с клиентами — одним жадным запросом, без N+1.
        $bookings = $schedule?->bookings()
            ->active()
            ->upcoming()
            ->with('client')
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn (Booking $booking) => $booking->starts_at->format('Y-m-d H:i'))
            ?? collect();

        return view('schedule.edit', compact('schedule', 'bookings'));
    }

    /**
     * Сохраняет формат, вместимость и рабочие дни.
     *
     * @param  ScheduleRequest  $request  HTTP-запрос
     * @param  ScheduleManager  $schedules  сервис расписаний
     * @return RedirectResponse
     */
    public function update(ScheduleRequest $request, ScheduleManager $schedules): RedirectResponse
    {
        $schedules->save($request->user(), $request->bookingFormat(), $request->capacity(), $request->workingDays());

        return redirect()->route('schedule.edit')->with('status', 'Расписание сохранено. Отправьте клиентам ссылку.');
    }
}
