<x-layouts.app :title="$schedule->owner->display_name">
    <hgroup>
        <h1>{{ $schedule->owner->display_name }}</h1>
        <p>{{ $schedule->format->label() }} формат · 60 минут
            @if ($schedule->seats() > 1) · до {{ $schedule->seats() }} участников @endif
        </p>
    </hgroup>

    @if (empty($days))
        <p>Свободного времени на ближайшие дни нет.</p>
    @else
        <form method="post" action="{{ route('calendar.book', $schedule) }}">
            @csrf
            <x-vue name="SlotPicker" :props="['days' => $days, 'selected' => old('starts_at', '')]" />

            @guest
                <h3>Ваши данные</h3>
                <x-name-fields />
                <x-phone-fields />
            @else
                <p class="muted">Вы записываетесь как {{ auth()->user()->full_name }}.</p>
            @endguest

            <button>Записаться</button>
        </form>
    @endif
</x-layouts.app>
