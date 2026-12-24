<x-layouts.app title="Регистрация">
    <h1>Регистрация администратора</h1>
    <form method="post" action="{{ route('register') }}">
        @csrf
        <x-name-fields />
        <label>Название бизнеса <span class="muted">(необязательно)</span>
            <input name="business_name" value="{{ old('business_name') }}">
        </label>
        <x-phone-fields />
        <button>Зарегистрироваться</button>
    </form>
</x-layouts.app>
