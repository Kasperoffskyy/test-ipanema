<?php

namespace App\Http\Controllers;

use App\Contracts\BookingManager;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** Личный кабинет клиента: записи ко всем администраторам. */
class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()
            ->with('schedule.owner') // жадно: у каждой записи свой администратор
            ->latest('starts_at')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function destroy(Booking $booking, BookingManager $bookings): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        $bookings->cancel($booking);

        return back()->with('status', 'Запись отменена, место освободилось.');
    }
}
