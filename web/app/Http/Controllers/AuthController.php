<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/** Регистрация администратора и вход по телефону с кодом подтверждения. */
class AuthController extends Controller
{
    /**
     * Главная с открытым окном входа (сюда же ведёт middleware auth).
     *
     * @return View
     */
    public function showLogin(): View
    {
        return view('home', ['authModal' => 'login']);
    }

    /**
     * Вход по телефону: код уже проверен в LoginRequest.
     *
     * @param  LoginRequest  $request  HTTP-запрос
     * @return RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $user = User::where('phone', $request->validated('phone'))->firstOrFail();

        return $this->signIn($request, $user, $this->backUrl($request) ?? route('bookings.index'));
    }

    /**
     * Главная с открытым окном регистрации.
     *
     * @return View
     */
    public function showRegister(): View
    {
        return view('home', ['authModal' => 'register']);
    }

    /**
     * Регистрация администратора — сразу на настройку расписания.
     *
     * @param  RegisterRequest  $request  HTTP-запрос
     * @return RedirectResponse
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->safe()->except('code'));

        return $this->signIn($request, $user, route('schedule.edit'));
    }

    /**
     * Выход и сброс сессии.
     *
     * @param  Request  $request  HTTP-запрос
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Авторизует пользователя, обновляет сессию и ведёт на запрошенную ранее страницу.
     *
     * @param  Request  $request  HTTP-запрос
     * @param  User  $user  пользователь
     * @param  string  $default  адрес по умолчанию
     * @return RedirectResponse
     */
    private function signIn(Request $request, User $user, string $default): RedirectResponse
    {
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended($default);
    }

    /**
     * Страница, с которой открыли окно входа: только путь внутри сайта (без open redirect).
     *
     * @param  Request  $request  HTTP-запрос
     * @return ?string
     */
    private function backUrl(Request $request): ?string
    {
        $back = $request->input('back');

        return is_string($back) && str_starts_with($back, '/') && ! str_starts_with($back, '//') ? $back : null;
    }
}
