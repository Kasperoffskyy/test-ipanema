<?php

namespace App\Http\Requests;

/** Вход по телефону и коду: номер должен быть зарегистрирован. */
class LoginRequest extends PhoneCodeRequest
{
    /** Правила валидации. */
    public function rules(): array
    {
        return [
            ...$this->phoneRules(),
            'phone' => ['required', 'regex:/^\d{10,15}$/', 'exists:users,phone'],
        ];
    }

    /** Сообщения об ошибках. */
    public function messages(): array
    {
        return ['phone.exists' => 'Номер не найден — зарегистрируйтесь или запишитесь по ссылке администратора.'];
    }
}
