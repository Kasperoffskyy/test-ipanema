<x-layouts.app title="Вход">
    <h1>Вход</h1>
    <form method="post" action="{{ route('login') }}">
        @csrf
        <x-phone-fields />
        <button>Войти</button>
    </form>
    <p class="muted">Нет аккаунта? <a href="{{ route('register') }}">Регистрация администратора</a></p>
</x-layouts.app>
