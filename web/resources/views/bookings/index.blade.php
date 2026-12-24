@php
    // Предстоящие — активные и ещё не начавшиеся; остальное — в «Прошедшие».
    [$upcoming, $past] = $bookings->partition(fn ($booking) => $booking->isCancellable());
    $upcoming = $upcoming->sortBy('starts_at');
@endphp
<x-layouts.app title="Мои записи">
    <h1>Мои записи</h1>

    <div class="tabs">
        <div class="segmented" style="max-width: 360px">
            <input type="radio" name="tab" id="tab-1" checked><label for="tab-1">Предстоящие</label>
            <input type="radio" name="tab" id="tab-2"><label for="tab-2">Прошедшие</label>
        </div>

        @foreach ([1 => $upcoming, 2 => $past] as $tab => $list)
            <div class="tab-panel" data-tab="{{ $tab }}">
                <div class="bookings-grid">
                    @forelse ($list as $booking)
                        @php($owner = $booking->schedule->owner)
                        <div class="card">
                            <div class="booking-card">
                                <div class="avatar">{{ mb_substr($owner->display_name, 0, 1) }}</div>
                                <div>
                                    <h3>{{ $owner->display_name }}</h3>
                                    <div class="meta"><x-icon name="calendar" /> {{ $booking->starts_at->isoFormat('dd, D MMM, HH:mm') }}</div>
                                    <div class="meta"><x-icon name="users" /> {{ $booking->schedule->format->label() }} · 60 минут</div>
                                    @if ($booking->cancelled_at)
                                        <span class="badge badge-error" style="margin-top: 6px">Отменена</span>
                                    @elseif ($tab === 2)
                                        <span class="badge" style="margin-top: 6px">Прошла</span>
                                    @endif
                                </div>
                            </div>
                            <div class="card-actions">
                                @if ($booking->isCancellable())
                                    <x-vue name="CancelBooking" :props="[
                                        'action' => route('bookings.destroy', $booking),
                                        'csrf' => csrf_token(),
                                        'when' => $booking->starts_at->isoFormat('dd, D MMM, HH:mm'),
                                    ]" />
                                @endif
                                <a href="{{ route('calendar.show', $booking->schedule) }}" class="btn btn-light btn-sm">
                                    {{ $tab === 1 ? 'Открыть' : 'Записаться снова' }}
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="card empty">
                            <x-icon name="calendar" />
                            <div>{{ $tab === 1 ? 'Записей пока нет. Запишитесь по ссылке, которую дал администратор.' : 'Здесь появятся прошедшие и отменённые записи.' }}</div>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.app>
