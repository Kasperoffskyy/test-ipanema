<x-layouts.app>
    <section class="hero">
        <div>
            <h1>Онлайн-запись<br>за минуту</h1>
            <p class="muted">Простая запись для вашего бизнеса: студии, барбера, репетитора и других услуг.</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('schedule.edit') }}" class="btn btn-primary">Моё расписание</a>
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Мои записи</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">Создать расписание</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">Войти</a>
                @endauth
            </div>
        </div>

        {{-- Иллюстрация: календарь с часами --}}
        <svg class="hero-art" viewBox="0 0 280 230" aria-hidden="true">
            <ellipse cx="140" cy="140" rx="135" ry="80" fill="#FCE7F0"/>
            <rect x="40" y="40" width="170" height="150" rx="22" fill="#fff" stroke="#F9A8D4" stroke-width="3"/>
            <rect x="40" y="40" width="170" height="40" rx="22" fill="#DB2777"/>
            <rect x="40" y="62" width="170" height="18" fill="#DB2777"/>
            <rect x="75" y="28" width="10" height="26" rx="5" fill="#BE185D"/>
            <rect x="165" y="28" width="10" height="26" rx="5" fill="#BE185D"/>
            @foreach ([0, 1, 2] as $row)
                @foreach ([0, 1, 2, 3] as $col)
                    <rect x="{{ 58 + $col * 36 }}" y="{{ 94 + $row * 30 }}" width="26" height="20" rx="6"
                          fill="{{ $row === 1 && $col === 2 ? '#DB2777' : '#FCE7F0' }}"/>
                @endforeach
            @endforeach
            <circle cx="208" cy="168" r="44" fill="#fff" stroke="#DB2777" stroke-width="8"/>
            <path d="M208 142v28l16 10" stroke="#DB2777" stroke-width="8" stroke-linecap="round" fill="none"/>
        </svg>
    </section>

    <section class="features">
        <div><x-icon name="zap" /><br>Быстрый старт</div>
        <div><x-icon name="users" /><br>Удобно клиентам</div>
        <div><x-icon name="chart" /><br>Больше записей</div>
    </section>
</x-layouts.app>
