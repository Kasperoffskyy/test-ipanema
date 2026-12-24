<x-layouts.app>
    <h1>Онлайн-запись за минуту</h1>
    <p>Зарегистрируйтесь, отметьте рабочие дни и часы — и получите ссылку, по которой клиенты сами запишутся.</p>
    @auth
        <a href="{{ route('schedule.edit') }}" role="button">Моё расписание</a>
        <a href="{{ route('bookings.index') }}" role="button" class="secondary">Мои записи</a>
    @else
        <a href="{{ route('register') }}" role="button">Создать расписание</a>
        <a href="{{ route('login') }}" role="button" class="secondary">Войти</a>
    @endauth
    <p class="muted" style="margin-top:2rem">Журнал webhook-ов (имитация внешней системы): <a href="{{ route('webhooks.index') }}">/webhooks</a></p>
</x-layouts.app>
