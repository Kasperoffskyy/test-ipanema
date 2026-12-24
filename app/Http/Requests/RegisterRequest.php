<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class RegisterRequest extends PhoneCodeRequest
{
    public function rules(): array
    {
        return [
            ...$this->phoneRules(),
            ...ClientRules::name(),
            'phone' => ['required', 'regex:/^\d{10,15}$/', Rule::unique('users', 'phone')],
            'business_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return ['phone.unique' => 'Этот номер уже зарегистрирован — войдите.'];
    }
}
