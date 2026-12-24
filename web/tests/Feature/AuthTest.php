<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

/**
 * Регистрация администратора и вход по номеру телефона с тестовым кодом.
 */
class AuthTest extends TestCase
{
    /**
     * Регистрация с кодом 0000 создаёт пользователя, входит и ведёт на настройку расписания.
     *
     * @return void
     */
    public function test_admin_registers_with_test_code(): void
    {
        $this->post('/register', [
            'first_name' => 'Анна',
            'last_name' => 'Иванова',
            'phone' => '+7 (700) 123-45-67',
            'business_name' => 'Студия',
            'code' => '0000',
        ])->assertRedirect(route('schedule.edit'));

        $user = User::firstWhere('phone', '77001234567');
        $this->assertNotNull($user, 'телефон сохраняется только цифрами');
        $this->assertSame('Студия', $user->business_name);
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Название бизнеса необязательно.
     *
     * @return void
     */
    public function test_business_name_is_optional(): void
    {
        $this->post('/register', [
            'first_name' => 'Анна', 'last_name' => 'Иванова', 'phone' => '77001234567', 'code' => '0000',
        ])->assertRedirect(route('schedule.edit'));

        $this->assertAuthenticated();
    }

    /**
     * Неверный код — ни пользователя, ни входа.
     *
     * @return void
     */
    public function test_wrong_code_is_rejected(): void
    {
        $this->post('/register', [
            'first_name' => 'Анна', 'last_name' => 'Иванова', 'phone' => '77001234567', 'code' => '1234',
        ])->assertSessionHasErrors('code');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    /**
     * Повторная регистрация того же номера запрещена.
     *
     * @return void
     */
    public function test_phone_must_be_unique(): void
    {
        User::factory()->create(['phone' => '77001234567']);

        $this->post('/register', [
            'first_name' => 'Анна', 'last_name' => 'Иванова', 'phone' => '7 700 123 45 67', 'code' => '0000',
        ])->assertSessionHasErrors('phone');
    }

    /**
     * Вход существующего пользователя по телефону и коду.
     *
     * @return void
     */
    public function test_user_logs_in_by_phone(): void
    {
        $user = User::factory()->create(['phone' => '77001234567']);

        $this->post('/login', ['phone' => '+7 700 123-45-67', 'code' => '0000'])
            ->assertRedirect(route('bookings.index'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Незнакомый номер войти не может.
     *
     * @return void
     */
    public function test_unknown_phone_cannot_log_in(): void
    {
        $this->post('/login', ['phone' => '77001234567', 'code' => '0000'])
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    /**
     * Кабинеты закрыты для гостей.
     *
     * @return void
     */
    public function test_cabinet_requires_login(): void
    {
        $this->get('/schedule')->assertRedirect(route('login'));
        $this->get('/bookings')->assertRedirect(route('login'));
    }

    /**
     * /login и /register открывают главную с окном на нужной вкладке.
     *
     * @return void
     */
    public function test_auth_pages_open_modal_on_home(): void
    {
        $this->get('/login')->assertOk()->assertSee('&quot;open&quot;:&quot;login&quot;', false);
        $this->get('/register')->assertOk()->assertSee('&quot;open&quot;:&quot;register&quot;', false);
    }

    /**
     * После входа из окна на странице календаря клиент возвращается туда же.
     *
     * @return void
     */
    public function test_login_returns_back_to_page(): void
    {
        User::factory()->create(['phone' => '77001234567']);

        $this->post('/login', ['phone' => '77001234567', 'code' => '0000', 'back' => '/c/demo'])
            ->assertRedirect('/c/demo');
    }

    /**
     * Адрес возврата только внутри сайта: внешний игнорируется.
     *
     * @return void
     */
    public function test_login_ignores_external_back_url(): void
    {
        User::factory()->create(['phone' => '77001234567']);

        $this->post('/login', ['phone' => '77001234567', 'code' => '0000', 'back' => '//evil.example'])
            ->assertRedirect(route('bookings.index'));
    }

    /**
     * Подменённый X-Forwarded-Host не попадает в ссылки и редиректы.
     *
     * @return void
     */
    public function test_forwarded_host_header_is_ignored(): void
    {
        $response = $this->get('/bookings', ['X-Forwarded-Host' => 'evil.example']);

        $response->assertRedirect(route('login'));
        $this->assertStringNotContainsString('evil.example', $response->headers->get('Location'));
    }

    /**
     * Перебор кода: после 5 попыток на один номер — понятная ошибка на форме, а не страница 429.
     *
     * @return void
     */
    public function test_code_attempts_are_limited_per_phone(): void
    {
        User::factory()->create(['phone' => '77001234567']);

        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['phone' => '77001234567', 'code' => '1111', '_auth' => 'login']);
        }

        $this->from('/')->post('/login', ['phone' => '77001234567', 'code' => '0000', '_auth' => 'login'])
            ->assertRedirect('/')
            ->assertSessionHasErrors('code');

        $this->assertStringStartsWith('Слишком много попыток', session('errors')->first('code'));

        $this->assertGuest();
    }
}
