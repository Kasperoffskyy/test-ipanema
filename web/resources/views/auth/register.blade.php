<x-layouts.app title="Регистрация">
    <div class="card card-narrow">
        <div class="page-head">
            <a href="{{ route('home') }}" class="back" aria-label="Назад"><x-icon name="back" /></a>
            <h1>Регистрация</h1>
        </div>

        <form method="post" action="{{ route('register') }}">
            @csrf
            <x-name-fields />
            <x-input name="business_name" label="Название бизнеса" hint="Необязательно" maxlength="255" />
            <x-phone-code submit="Зарегистрироваться" />
        </form>
    </div>
</x-layouts.app>
