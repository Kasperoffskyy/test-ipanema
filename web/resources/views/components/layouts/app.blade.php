<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FFFFFF">
    <title>{{ $title ?? 'Онлайн-запись' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="logo"><x-icon name="calendar" /> Онлайн-запись</a>

        <nav class="nav">
            @auth
                <a href="{{ route('schedule.edit') }}" @class(['active' => request()->routeIs('schedule.*')])>Моё расписание</a>
                <a href="{{ route('bookings.index') }}" @class(['active' => request()->routeIs('bookings.*')])>Мои записи</a>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-button">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" data-auth="login" class="btn btn-secondary btn-sm">Войти</a>
                <a href="{{ route('register') }}" data-auth="register" class="btn btn-primary btn-sm">Регистрация</a>
            @endauth
        </nav>

        <details class="burger">
            <summary aria-label="Меню"><x-icon name="menu" /></summary>
            <div class="burger-menu">
                @auth
                    <a href="{{ route('schedule.edit') }}">Моё расписание</a>
                    <a href="{{ route('bookings.index') }}">Мои записи</a>
                    <a href="{{ route('webhooks.index') }}">Webhook</a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button>Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" data-auth="login">Войти</a>
                    <a href="{{ route('register') }}" data-auth="register">Регистрация</a>
                    <a href="{{ route('webhooks.index') }}">Webhook</a>
                @endauth
            </div>
        </details>
    </div>
</header>

<x-toasts />

<main class="container">
    {{ $slot }}
</main>

@guest
    {{-- Окно входа/регистрации: открыто сразу, если пришли на /login, /register или форма вернулась с ошибками. --}}
    <x-vue name="AuthModal" :props="[
        'open' => $authModal ?? ($errors->any() ? old('_auth', '') : ''),
        'csrf' => csrf_token(),
        'urls' => ['login' => route('login'), 'register' => route('register')],
        'back' => request()->routeIs('home', 'login', 'register') ? '' : '/'.request()->path(),
        'old' => collect(['phone', 'first_name', 'last_name', 'business_name'])->mapWithKeys(fn ($key) => [$key => old($key)])->filter(),
        'errors' => collect($errors->getMessages())->map(fn ($messages) => $messages[0]),
    ]" />
@endguest

@auth
    <nav class="tabbar">
        <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])><x-icon name="home" />Главная</a>
        <a href="{{ route('schedule.edit') }}" @class(['active' => request()->routeIs('schedule.*')])><x-icon name="calendar" />Расписание</a>
        <a href="{{ route('bookings.index') }}" @class(['active' => request()->routeIs('bookings.*')])><x-icon name="user" />Мои записи</a>
    </nav>
@endauth
</body>
</html>
