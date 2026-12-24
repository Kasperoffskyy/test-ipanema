{{-- Главная: о продукте, как работает, форматы, демо. $authModal — открыть окно входа/регистрации сразу. --}}
<x-layouts.app :auth-modal="$authModal ?? null">
    <section class="hero hero-band">
        <div>
            <span class="badge badge-primary">Бесплатно · без установки</span>
            <h1>Онлайн-запись<br>за минуту</h1>
            <p class="lead">Простая запись для вашего бизнеса: студии, барбера, репетитора и других услуг. Отметьте рабочие часы — и отправьте клиентам ссылку.</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ route('schedule.edit') }}" class="btn btn-primary">Моё расписание</a>
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Мои записи</a>
                @else
                    <a href="{{ route('register') }}" data-auth="register" class="btn btn-primary">Создать расписание</a>
                    <a href="{{ route('login') }}" data-auth="login" class="btn btn-secondary">Войти</a>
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

    <section class="home-section">
        <h2 class="home-title">Как это работает</h2>
        <div class="cards-3">
            @foreach ([
                ['1', 'Зарегистрируйтесь', 'Имя и номер телефона — подтверждение кодом, без паролей.'],
                ['2', 'Отметьте рабочие часы', 'Дни недели, время и формат: один клиент или группа.'],
                ['3', 'Отправьте ссылку', 'Клиенты сами выбирают свободное время — вы видите записи.'],
            ] as [$step, $title, $text])
                <div class="card step">
                    <span class="step-num">{{ $step }}</span>
                    <h3>{{ $title }}</h3>
                    <p class="muted small">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-title">Два формата записи</h2>
        <div class="cards-2">
            <div class="card">
                <x-icon name="user" class="icon feature-icon" />
                <h3>Индивидуальный</h3>
                <p class="muted small">Один клиент на время: барбер, массаж, консультация, репетитор. Занятый час сразу пропадает из выбора.</p>
            </div>
            <div class="card">
                <x-icon name="users" class="icon feature-icon" />
                <h3>Групповой</h3>
                <p class="muted small">Несколько клиентов на время: йога, тренировки, мастер-классы. Задаёте лимит мест — больше не запишется никто.</p>
            </div>
        </div>
    </section>

    <section class="home-section">
        <h2 class="home-title">Попробуйте как клиент</h2>
        <div class="cards-2">
            <a href="{{ route('calendar.show', 'demo-yoga') }}" class="card demo-card">
                <div class="avatar">С</div>
                <div>
                    <h3>Студия йоги «Ипанема»</h3>
                    <div class="meta"><x-icon name="users" /> Групповой · до 5 участников</div>
                    <div class="meta"><x-icon name="clock" /> пн–сб, 10:00–20:00</div>
                </div>
            </a>
            <a href="{{ route('calendar.show', 'demo-barber') }}" class="card demo-card">
                <div class="avatar">Б</div>
                <div>
                    <h3>Барбершоп «Бритва»</h3>
                    <div class="meta"><x-icon name="user" /> Индивидуальный</div>
                    <div class="meta"><x-icon name="clock" /> пн–пт, 09:00–18:00</div>
                </div>
            </a>
        </div>
        <p class="muted small demo-accounts">
            Тестовые номера (код <strong>0000</strong>): администраторы — 7 700 000 00 01 (йога), 7 700 000 00 02 (барбер), клиент — 7 700 000 00 03.
        </p>
    </section>

    <section class="home-section">
        <div class="cards-3">
            <div class="feature">
                <x-icon name="zap" class="icon feature-icon" />
                <h3>Быстрый старт</h3>
                <p class="muted small">Расписание за минуту, ссылка появляется сразу после сохранения.</p>
            </div>
            <div class="feature">
                <x-icon name="calendar" class="icon feature-icon" />
                <h3>Удобно клиентам</h3>
                <p class="muted small">Запись с телефона в три нажатия, все записи к разным мастерам — в одном кабинете.</p>
            </div>
            <div class="feature">
                <x-icon name="webhook" class="icon feature-icon" />
                <h3>Интеграции</h3>
                <p class="muted small">Каждая запись и отмена уходит во внешнюю систему по <a href="{{ route('webhooks.index') }}">webhook</a>.</p>
            </div>
        </div>
    </section>

    @guest
        <section class="cta-band">
            <h2>Готовы принимать записи?</h2>
            <p>Создайте расписание — это займёт минуту.</p>
            <a href="{{ route('register') }}" data-auth="register" class="btn btn-secondary">Создать расписание</a>
        </section>
    @endguest
</x-layouts.app>
