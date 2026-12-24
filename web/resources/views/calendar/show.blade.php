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
                    <div class="row" style="margin-bottom: var(--space-md)">
                        <h2 style="margin: 0">Ваши данные</h2>
                        <span class="spacer"></span>
                        <a href="{{ route('login') }}" data-auth="login" class="link">Уже записывались? Войти</a>
                    </div>
                    <x-name-fields />
                    <x-phone-code />
                @else
                    <div class="row"><x-icon name="user" /><span>Вы записываетесь как <strong>{{ auth()->user()->full_name }}</strong></span></div>
                @endguest
            </div>

            <div id="booking-submit"></div>
        </form>
    @endif
</x-layouts.app>
