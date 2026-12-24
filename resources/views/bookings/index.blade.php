<x-layouts.app title="Мои записи">
    <h1>Мои записи</h1>
    @forelse ($bookings as $booking)
        <article>
            <strong>{{ $booking->starts_at->translatedFormat('d F Y, D, H:i') }}</strong>
            — <a href="{{ route('calendar.show', $booking->schedule) }}">{{ $booking->schedule->owner->display_name }}</a>
            @if ($booking->cancelled_at)
                <span class="muted">· отменена</span>
            @elseif ($booking->isCancellable())
                <form method="post" action="{{ route('bookings.destroy', $booking) }}" class="inline-form">
                    @csrf
                    @method('delete')
                    <button class="secondary outline btn-small">Отменить</button>
                </form>
            @else
                <span class="muted">· прошла</span>
            @endif
        </article>
    @empty
        <p class="muted">Записей пока нет. Запишитесь по ссылке, которую дал администратор.</p>
    @endforelse
</x-layouts.app>
