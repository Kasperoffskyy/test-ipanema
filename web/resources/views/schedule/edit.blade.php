@php
    use App\Enums\BookingFormat;
    use App\Models\WorkingDay;

    // Данные для Vue-компонентов формы (после ошибки валидации — то, что ввёл пользователь).
    $formatProps = [
        'formats' => collect(BookingFormat::cases())->map(fn (BookingFormat $f) => [
            'value' => $f->value, 'label' => $f->label(), 'hint' => $f->hint(),
        ]),
        'format' => old('format', $schedule?->format->value ?? BookingFormat::Individual->value),
        'capacity' => (int) old('capacity', $schedule?->capacity > 1 ? $schedule->capacity : 5),
    ];

    $hoursProps = [
        'weekdays' => WorkingDay::WEEKDAYS_SHORT,
        'days' => old('days')
            ? collect(old('days'))->mapWithKeys(fn ($weekday) => [$weekday => old('hours.'.$weekday)])
            : ($schedule?->workingDays->mapWithKeys(fn (WorkingDay $day) => [$day->weekday => [
                'starts_at' => substr($day->starts_at, 0, 5),
                'ends_at' => substr($day->ends_at, 0, 5),
            ]]) ?? (object) []),
        'errors' => collect(range(1, 7))->mapWithKeys(fn ($weekday) => [$weekday => $errors->first('hours.'.$weekday)])->filter(),
    ];
@endphp
<x-layouts.app title="Моё расписание">
    <h1>Моё расписание</h1>

    <div class="tabs desktop-all">
        <div class="segmented">
            <input type="radio" name="tab" id="tab-1" checked><label for="tab-1">Расписание</label>
            <input type="radio" name="tab" id="tab-2"><label for="tab-2">Записи</label>
        </div>

        <form method="post" action="{{ route('schedule.update') }}" class="grid-3">
            @csrf
            @method('put')

            <div class="tab-panel" data-tab="1">
                <div class="card">
                    <h2>Ссылка для клиентов</h2>
                    @if ($schedule)
                        <x-vue name="CopyLink" :props="['url' => route('calendar.show', $schedule)]" />
                    @else
                        <p class="muted small">Отметьте рабочие дни и часы и сохраните — здесь появится ссылка для клиентов.</p>
                    @endif

                    <h2 class="section-title">Формат записи</h2>
                    <x-vue name="BookingFormat" :props="$formatProps" />
                    @error('capacity')<span class="field-error">{{ $message }}</span>@enderror
                    <p class="hint">Каждая запись длится 60 минут.</p>
                </div>
            </div>

            <div class="tab-panel" data-tab="1">
                <div class="card">
                    <h2>Рабочие дни и часы</h2>
                    <x-vue name="WorkingHours" :props="$hoursProps" />
                    @error('days')<span class="field-error">{{ $message }}</span>@enderror
                    <button class="btn btn-primary btn-block" style="margin-top: var(--space-lg)">Сохранить</button>
                </div>
            </div>

            <div class="tab-panel" data-tab="2">
                <div class="card">
                    <h2>Ближайшие записи</h2>
                    @forelse ($bookings as $slotBookings)
                        @php($count = $slotBookings->count())
                        <div class="slot-summary">
                            <strong>{{ $slotBookings->first()->starts_at->isoFormat('D MMMM, dd, HH:mm') }}</strong>
                            <div class="small muted">{{ $count }} из {{ $schedule->seats() }}</div>
                            <div class="progress"><span style="width: {{ min(100, round($count / $schedule->seats() * 100)) }}%"></span></div>
                            @foreach ($slotBookings as $booking)
                                <div class="small">{{ $booking->client->full_name }}, <span class="muted">+{{ $booking->client->phone }}</span></div>
                            @endforeach
                        </div>
                    @empty
                        <div class="empty">
                            <x-icon name="calendar" />
                            <div>Пока никто не записался</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
