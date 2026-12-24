<x-layouts.app title="Вход">
    <div class="card card-narrow">
        <div class="page-head">
            <a href="{{ route('home') }}" class="back" aria-label="Назад"><x-icon name="back" /></a>
            <h1>Вход</h1>
        </div>

        <form method="post" action="{{ route('login') }}">
            @csrf
            <x-phone-code submit="Войти" />
        </form>

        <p class="small muted" style="margin-top: var(--space-lg)">
            Нет аккаунта? Зарегистрируйтесь или запишитесь по ссылке администратора.<br>
            <a href="{{ route('register') }}">Зарегистрироваться</a>
        </p>
    </div>
</x-layouts.app>
