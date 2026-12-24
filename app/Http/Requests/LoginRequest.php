<?php

namespace App\Http\Requests;

class LoginRequest extends PhoneCodeRequest
{
    public function rules(): array
    {
        return [
            ...$this->phoneRules(),
            'phone' => ['required', 'regex:/^\d{10,15}$/', 'exists:users,phone'],
        ];
    }

    public function messages(): array
    {
        return ['phone.exists' => 'Номер не найден — зарегистрируйтесь или запишитесь по ссылке администратора.'];
    }
}
