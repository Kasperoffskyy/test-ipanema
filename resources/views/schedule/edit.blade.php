@php
    use App\Enums\BookingFormat;
    use App\Models\WorkingDay;
@endphp
<x-layouts.app title="Моё расписание">
    <h1>Моё расписание</h1>

    @if ($schedule)
        <p><strong>Ссылка для клиентов:</strong></p>
        <x-vue name="CopyLink" :props="['url' => route('calendar.show', $schedule)]" />
    @else
        <p class="muted">Отметьте рабочие дни и часы — после сохранения появится ссылка для клиентов.</p>
    @endif

    <form method="post" action="{{ route('schedule.update') }}">
        @csrf
        @method('put')
        <x-vue name="ScheduleFields" :props="[
            'weekdays' => WorkingDay::WEEKDAYS,
            'days' => old('days')
                ? collect(old('days'))->mapWithKeys(fn ($weekday) => [$weekday => old("hours.$weekday")])
                : $schedule?->workingDays->mapWithKeys(fn (WorkingDay $day) => [$day->weekday => [
                'starts_at' => substr($day->starts_at, 0, 5),
                'ends_at' => substr($day->ends_at, 0, 5),
            ]]) ?? (object) [],
            'formats' => collect(BookingFormat::cases())->map(fn (BookingFormat $f) => ['value' => $f->value, 'label' => $f->label()]),
            'format' => old('format', $schedule?->format->value ?? BookingFormat::Individual->value),
            'capacity' => (int) old('capacity', $schedule?->capacity > 1 ? $schedule->capacity : 5),
        ]" />
        <button>Сохранить</button>
    </form>

    @if ($schedule)
        <h2>Ближайшие записи</h2>
        @forelse ($bookings as $slotBookings)
            <article>
                <strong>{{ $slotBookings->first()->starts_at->translatedFormat('d F, D, H:i') }}</strong>
                <span class="muted">— {{ $slotBookings->count() }} из {{ $schedule->seats() }}</span>
                <ul>
                    @foreach ($slotBookings as $booking)
                        <li>{{ $booking->client->full_name }}, +{{ $booking->client->phone }}</li>
                    @endforeach
                </ul>
            </article>
        @empty
            <p class="muted">Пока никто не записался.</p>
        @endforelse
    @endif
</x-layouts.app>
