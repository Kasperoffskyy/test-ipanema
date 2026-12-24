<?php

namespace App\Http\Controllers;

use App\Contracts\BookingManager;
use App\Contracts\SlotProvider;
use App\Data\Slot;
use App\Http\Requests\BookingRequest;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Публичный календарь администратора по уникальной ссылке. */
class CalendarController extends Controller
{
    /**
     * Свободные слоты администратора по публичной ссылке.
     *
     * @param  Schedule  $schedule  расписание администратора
     * @param  SlotProvider  $slots  источник слотов
     * @return View
     */
    public function show(Schedule $schedule, SlotProvider $slots): View
    {
        $schedule->load(['owner', 'workingDays']);

        // Данные для Vue-компонента SlotPicker: дни со слотами.
        $days = $slots->upcoming($schedule)
            ->groupBy(fn (Slot $slot) => $slot->startsAt->toDateString())
            ->map(fn ($daySlots, string $date) => [
                'date' => $date,
                'weekday' => Str::ucfirst($daySlots->first()->startsAt->isoFormat('dd')),
                'day' => $daySlots->first()->startsAt->isoFormat('D MMM'),
                'label' => $daySlots->first()->startsAt->isoFormat('dd, D MMM'),
                'slots' => $daySlots->map->toArray()->values(),
            ])
            ->values()
            ->all();

        return view('calendar.show', compact('schedule', 'days'));
    }

    /**
     * Запись на выбранный слот; гость сначала становится клиентом.
     *
     * @param  BookingRequest  $request  HTTP-запрос
     * @param  Schedule  $schedule  расписание администратора
     * @param  BookingManager  $bookings  сервис записей
     * @return RedirectResponse
     */
    public function book(BookingRequest $request, Schedule $schedule, BookingManager $bookings): RedirectResponse
    {
        $client = $request->user() ?? $this->guestClient($request);

        $bookings->book($schedule, $client, $request->startsAt());

        return redirect()->route('bookings.index')->with('status', 'Вы записаны!');
    }

    /**
     * Гость подтвердил телефон кодом: находим или создаём клиента и сразу входим.
     *
     * @param  BookingRequest  $request  HTTP-запрос
     * @return User
     */
    private function guestClient(BookingRequest $request): User
    {
        $client = User::firstOrCreate(
            ['phone' => $request->validated('phone')],
            $request->safe()->only(['first_name', 'last_name']),
        );

        Auth::login($client, remember: true);
        $request->session()->regenerate();

        return $client;
    }
}
