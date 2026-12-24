<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

/** Регистрация администратора: имя, фамилия, телефон, бизнес (необязательно) и код. */
class RegisterRequest extends PhoneCodeRequest
{
    /**
     * Правила валидации.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            ...$this->phoneRules(),
            ...ClientRules::name(),
            'phone' => ['required', 'regex:/^\d{10,15}$/', Rule::unique('users', 'phone')],
            'business_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Сообщения об ошибках.
     *
     * @return array
     */
    public function messages(): array
    {
        return ['phone.unique' => 'Этот номер уже зарегистрирован — войдите.'];
    }
}
