<x-layouts.app :title="$schedule->owner->display_name">
    <div class="cover">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="back" aria-label="Назад"><x-icon name="back" /></a>
        <h1>{{ $schedule->owner->display_name }}</h1>
        <div class="muted">
            {{ $schedule->format->label() }} формат · 60 минут
            @if ($schedule->seats() > 1) · до {{ $schedule->seats() }} участников @endif
        </div>
    </div>

    @if (empty($days))
        <div class="card empty">
            <x-icon name="calendar" />
            <div>Свободного времени на ближайшие дни нет.</div>
        </div>
    @else
        <form method="post" action="{{ route('calendar.book', $schedule) }}" class="booking-form">
            @csrf
            <div class="card">
                <x-vue name="SlotPicker" :props="['days' => $days, 'selected' => old('starts_at', '')]" />
            </div>

            <div class="card">
                @guest
                    <h2>Ваши данные</h2>
                    <x-name-fields />
                    <x-phone-code />
                @else
                    <div class="row"><x-icon name="user" /> Вы записываетесь как <strong>{{ auth()->user()->full_name }}</strong></div>
                @endguest
            </div>
        </form>
    @endif
</x-layouts.app>
