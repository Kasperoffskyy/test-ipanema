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
    /** Форма входа. */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /** Вход по телефону: код уже проверен в LoginRequest. */
    public function login(LoginRequest $request): RedirectResponse
    {
        $user = User::where('phone', $request->validated('phone'))->firstOrFail();

        return $this->signIn($request, $user, route('bookings.index'));
    }

    /** Форма регистрации администратора. */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /** Регистрация администратора — сразу на настройку расписания. */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->safe()->except('code'));

        return $this->signIn($request, $user, route('schedule.edit'));
    }

    /** Выход и сброс сессии. */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /** Авторизует пользователя, обновляет сессию и ведёт на запрошенную ранее страницу. */
    private function signIn(Request $request, User $user, string $default): RedirectResponse
    {
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended($default);
    }
}
