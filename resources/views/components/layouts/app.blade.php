<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Онлайн-запись' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="container">
    <nav>
        <ul><li><a href="{{ route('home') }}"><strong>Онлайн-запись</strong></a></li></ul>
        <ul>
            @auth
                <li><a href="{{ route('schedule.edit') }}">Моё расписание</a></li>
                <li><a href="{{ route('bookings.index') }}">Мои записи</a></li>
                <li>
                    <form method="post" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button class="secondary outline btn-small">Выйти</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">Войти</a></li>
                <li><a href="{{ route('register') }}" role="button">Регистрация</a></li>
            @endauth
        </ul>
    </nav>
</header>
<main class="container">
    @if (session('status'))
        <article class="notice">{{ session('status') }}</article>
    @endif
    @if ($errors->any())
        <article class="notice error">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </article>
    @endif
    {{ $slot }}
</main>
</body>
</html>
